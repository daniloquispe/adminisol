<?php

namespace Tests\Feature;

use App\Actions\SendRenewalNotification;
use App\Enums\ContactStatus;
use App\Enums\DomainStatus;
use App\Mail\RenewalNotification;
use App\Models\Contact;
use App\Models\Currency;
use App\Models\Domain;
use App\Models\Organization;
use App\Models\Renewal;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Mail\PendingMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Mockery;
use RuntimeException;
use Tests\TestCase;

class SendRenewalNotificationTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_it_sends_to_active_billing_contacts_and_marks_all_deliveries_complete(): void
    {
        Carbon::setTestNow('2026-12-08 10:00:00');
        [$customer, $renewal, $domain] = $this->createDomainRenewal();
        $this->addBillingContact($customer, 'Ada', 'ada@example.test');
        $this->addBillingContact($customer, 'Grace', 'grace@example.test');
        Mail::fake();

        app(SendRenewalNotification::class)->execute($renewal, collect());

        Mail::assertSent(RenewalNotification::class, 2);
        Mail::assertSent(RenewalNotification::class, 'ada@example.test');
        Mail::assertSent(RenewalNotification::class, 'grace@example.test');
        $this->assertSame(Carbon::today()->toDateString(), $renewal->fresh()->notification_sent_at->toDateString());
        $this->assertDatabaseCount('renewal_notification_deliveries', 2);

        $mail = Mail::sent(RenewalNotification::class)->first();
        $this->assertSame('Aviso de renovación de servicios - example.test', $mail->envelope()->subject);
        $this->assertStringContainsString('Dominio '.$domain->name, $mail->render());
        $this->assertStringContainsString('65.00', $mail->render());
    }

    public function test_it_keeps_renewal_pending_and_logs_when_no_active_billing_contacts_exist(): void
    {
        [$customer, $renewal] = $this->createDomainRenewal();
        $this->addBillingContact($customer, 'Inactive', 'inactive@example.test', ContactStatus::Inactive);
        Mail::fake();
        Log::spy();

        app(SendRenewalNotification::class)->execute($renewal, collect());

        Mail::assertNothingSent();
        $this->assertNull($renewal->fresh()->notification_sent_at);
        Log::shouldHaveReceived('warning')->once();
    }

    public function test_it_retries_only_the_failed_recipient_after_a_partial_delivery(): void
    {
        [$customer, $renewal] = $this->createDomainRenewal();
        $this->addBillingContact($customer, 'Delivered', 'delivered@example.test');
        $this->addBillingContact($customer, 'Retry', 'retry@example.test');

        $deliveredMail = Mockery::mock(PendingMail::class);
        $deliveredMail
            ->shouldReceive('send')
            ->once()
            ->with(Mockery::type(RenewalNotification::class));

        $retryMail = Mockery::mock(PendingMail::class);
        $attempt = 0;
        $retryMail
            ->shouldReceive('send')
            ->twice()
            ->with(Mockery::type(RenewalNotification::class))
            ->andReturnUsing(function () use (&$attempt): void {
                if ($attempt++ === 0) {
                    throw new RuntimeException('SMTP unavailable');
                }
            });

        Mail::shouldReceive('to')
            ->with('delivered@example.test')
            ->once()
            ->andReturn($deliveredMail);
        Mail::shouldReceive('to')
            ->with('retry@example.test')
            ->twice()
            ->andReturn($retryMail);

        $action = app(SendRenewalNotification::class);
        $action->execute($renewal, collect());

        $this->assertNull($renewal->fresh()->notification_sent_at);
        $this->assertDatabaseHas('renewal_notification_deliveries', [
            'renewal_id' => $renewal->id,
            'email' => 'delivered@example.test',
            'attempts' => 1,
            'last_error' => null,
        ]);
        $this->assertDatabaseHas('renewal_notification_deliveries', [
            'renewal_id' => $renewal->id,
            'email' => 'retry@example.test',
            'attempts' => 1,
            'sent_at' => null,
            'last_error' => 'SMTP unavailable',
        ]);

        $action->execute($renewal, collect());

        $this->assertNotNull($renewal->fresh()->notification_sent_at);
        $this->assertDatabaseHas('renewal_notification_deliveries', [
            'renewal_id' => $renewal->id,
            'email' => 'retry@example.test',
            'attempts' => 2,
            'last_error' => null,
        ]);
    }

    private function createDomainRenewal(): array
    {
        $currency = Currency::query()->forceCreate(['code' => 'PEN', 'name' => 'Peruvian Sol']);
        $customer = Organization::factory()->create([
            'as_client_at' => '2020-01-01',
            'is_enabled' => true,
        ]);
        $domain = Domain::query()->forceCreate([
            'client_id' => $customer->id,
            'name' => 'example.test',
            'expiring_at' => '2026-12-18',
            'status' => DomainStatus::Active,
        ]);
        $renewal = Renewal::query()->create([
            'customer_id' => $customer->id,
            'currency_id' => $currency->id,
            'due_at' => '2026-12-18',
        ]);
        $renewal->domains()->attach($domain->id, ['amount' => 65.00]);

        return [$customer, $renewal, $domain];
    }

    private function addBillingContact(
        Organization $customer,
        string $firstName,
        ?string $email,
        ContactStatus $status = ContactStatus::Active,
    ): void {
        $contact = Contact::query()->forceCreate([
            'first_name' => $firstName,
            'last_name' => 'Contact',
            'status' => $status,
        ]);

        $customer->contacts()->attach($contact->id, [
            'email' => $email,
            'is_owner' => false,
            'is_billing' => true,
        ]);
    }
}
