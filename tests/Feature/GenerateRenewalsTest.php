<?php

namespace Tests\Feature;

use App\Actions\GenerateRenewalsAction;
use App\Enums\DomainStatus;
use App\Enums\HostingAccountStatus;
use App\Models\Currency;
use App\Models\Domain;
use App\Models\HostingAccount;
use App\Models\HostingPlan;
use App\Models\HostingPlanType;
use App\Models\Organization;
use App\Models\Renewal;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class GenerateRenewalsTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_it_groups_eligible_services_by_customer_and_saves_the_nearest_due_date_and_pen_cents(): void
    {
        Carbon::setTestNow('2026-12-08 10:00:00');

        $usd = Currency::query()->forceCreate(['code' => 'USD', 'name' => 'US Dollar']);
        $pen = Currency::query()->forceCreate(['code' => 'PEN', 'name' => 'Peruvian Sol']);
        $customer = Organization::factory()->create([
            'as_client_at' => '2020-01-01',
            'is_enabled' => true,
        ]);

        $planType = HostingPlanType::query()->forceCreate([
            'order' => 1,
            'name' => 'Shared',
            'description' => 'Shared hosting',
            'color' => '#000000',
        ]);
        $plan = HostingPlan::query()->forceCreate([
            'type_id' => $planType->id,
            'name' => 'Basic',
            'capacity' => 1,
            'capacity_unit' => 'GB',
            'transfer' => 10,
            'transfer_unit' => 'GB',
            'price_year' => 125.00,
            'price_month' => 15.00,
        ]);

        $domain = $this->createDomain($customer->id, 'example.test', Carbon::today()->addDays(10));
        $mainDomain = $this->createDomain($customer->id, 'hosting.test', Carbon::today()->addDays(20));
        $hostingAccount = HostingAccount::query()->forceCreate([
            'client_id' => $customer->id,
            'main_domain_id' => $mainDomain->id,
            'plan_id' => $plan->id,
            'registered_at' => Carbon::today()->subYear(),
            'expiring_at' => Carbon::today()->addDays(20),
            'status' => HostingAccountStatus::Active,
        ]);

        $this->createDomain($customer->id, 'outside-horizon.test', Carbon::today()->addDays(31));
        $this->createDomain($customer->id, 'external.test', Carbon::today()->addDays(2), isExternal: true);
        $this->createDomain($customer->id, 'inactive.test', Carbon::today()->addDays(2), status: DomainStatus::Expired);
        HostingAccount::query()->forceCreate([
            'client_id' => $customer->id,
            'main_domain_id' => $mainDomain->id,
            'plan_id' => $plan->id,
            'expiring_at' => Carbon::today()->addDays(2),
            'status' => HostingAccountStatus::Suspended,
        ]);

        app(GenerateRenewalsAction::class)->execute();

        $renewal = Renewal::query()->sole();
        $this->assertSame($customer->id, $renewal->customer_id);
        $this->assertSame(Carbon::today()->addDays(10)->toDateString(), $renewal->due_at->toDateString());
        $this->assertSame($pen->id, $renewal->currency_id);
        $this->assertNotSame($usd->id, $renewal->currency_id);
        $this->assertDatabaseHas('renewables', [
            'renewal_id' => $renewal->id,
            'renewable_id' => $domain->id,
            'renewable_type' => Domain::class,
            'amount' => 6500,
        ]);
        $this->assertDatabaseHas('renewables', [
            'renewal_id' => $renewal->id,
            'renewable_id' => $hostingAccount->id,
            'renewable_type' => HostingAccount::class,
            'amount' => 12500,
        ]);
        $this->assertSame(65.0, $renewal->domains()->firstOrFail()->pivot->amount);
        $this->assertSame(125.0, $renewal->hostingAccounts()->firstOrFail()->pivot->amount);
        $this->assertDatabaseHas('renewables', [
            'renewal_id' => $renewal->id,
            'renewable_id' => $mainDomain->id,
            'renewable_type' => Domain::class,
            'amount' => 6500,
        ]);
        $this->assertSame(3, DB::table('renewables')->where('renewal_id', $renewal->id)->count());
    }

    public function test_it_blocks_generation_for_a_customer_with_any_pending_renewal(): void
    {
        Carbon::setTestNow('2026-12-08 10:00:00');

        $pen = Currency::query()->forceCreate(['code' => 'PEN', 'name' => 'Peruvian Sol']);
        $customer = Organization::factory()->create([
            'as_client_at' => '2020-01-01',
            'is_enabled' => true,
        ]);
        $domain = $this->createDomain($customer->id, 'pending.test', Carbon::today()->addDays(5));
        Renewal::query()->create([
            'customer_id' => $customer->id,
            'currency_id' => $pen->id,
            'due_at' => Carbon::today()->addDays(1),
        ]);

        app(GenerateRenewalsAction::class)->execute();

        $this->assertSame(1, Renewal::query()->count());

        Renewal::query()->firstOrFail()->update(['renewed_at' => Carbon::today()]);
        app(GenerateRenewalsAction::class)->execute();

        $this->assertSame(2, Renewal::query()->count());
        $this->assertDatabaseHas('renewables', [
            'renewable_id' => $domain->id,
            'renewable_type' => Domain::class,
            'amount' => 6500,
        ]);

        app(GenerateRenewalsAction::class)->execute();
        $this->assertSame(2, Renewal::query()->count());
    }

    public function test_it_includes_the_thirtieth_day_and_excludes_disabled_customers(): void
    {
        Carbon::setTestNow('2026-12-08 10:00:00');

        Currency::query()->forceCreate(['code' => 'PEN', 'name' => 'Peruvian Sol']);
        $enabledCustomer = Organization::factory()->create([
            'as_client_at' => '2020-01-01',
            'is_enabled' => true,
        ]);
        $disabledCustomer = Organization::factory()->create([
            'as_client_at' => '2020-01-01',
            'is_enabled' => false,
        ]);
        $this->createDomain($enabledCustomer->id, 'last-day.test', Carbon::today()->addDays(30));
        $this->createDomain($disabledCustomer->id, 'disabled.test', Carbon::today()->addDays(2));

        app(GenerateRenewalsAction::class)->execute();

        $renewal = Renewal::query()->sole();
        $this->assertSame($enabledCustomer->id, $renewal->customer_id);
    }

    private function createDomain(
        int $customerId,
        string $name,
        Carbon $expiresAt,
        bool $isExternal = false,
        DomainStatus $status = DomainStatus::Active,
    ): Domain {
        return Domain::query()->forceCreate([
            'client_id' => $customerId,
            'name' => $name,
            'registered_at' => Carbon::parse($expiresAt)->subYear(),
            'expiring_at' => $expiresAt,
            'is_external' => $isExternal,
            'status' => $status,
        ]);
    }
}
