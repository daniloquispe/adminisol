<?php

namespace Tests\Feature;

use App\Actions\GenerateRenewalsAction;
use App\Actions\SendRenewalNotification;
use App\Actions\SendRenewalNotifications;
use Illuminate\Console\Scheduling\Schedule;
use Mockery;
use ReflectionProperty;
use Tests\TestCase;

class ProcessRenewalsCommandTest extends TestCase
{
    public function test_command_generates_renewals_and_sends_pending_notifications(): void
    {
        $generateRenewals = Mockery::mock(GenerateRenewalsAction::class);
        $generateRenewals->shouldReceive('execute')->once();
        $sendRenewalNotifications = Mockery::mock(SendRenewalNotifications::class);
        $sendRenewalNotifications
            ->shouldReceive('execute')
            ->once()
            ->with(Mockery::type(SendRenewalNotification::class));

        $this->app->instance(GenerateRenewalsAction::class, $generateRenewals);
        $this->app->instance(SendRenewalNotifications::class, $sendRenewalNotifications);

        $this->artisan('renewals:process')->assertSuccessful();
    }

    public function test_scheduler_uses_the_configured_daily_time_and_timezone_without_a_default(): void
    {
        config([
            'renewals.schedule.time' => '08:15',
            'renewals.schedule.timezone' => 'America/Lima',
            'cache.default' => 'array',
        ]);

        $this->artisan('schedule:list --timezone=America/Lima -v')
            ->expectsOutputToContain('15 8 * * *')
            ->assertSuccessful();

        $event = collect(app(Schedule::class)->events())->first();

        $this->assertNotNull($event);
        $this->assertSame('15 8 * * *', $event->expression);
        $this->assertStringContainsString('renewals:process', $event->command);
        $timezone = (new ReflectionProperty($event, 'timezone'))->getValue($event);
        $this->assertSame('America/Lima', $timezone);
    }

    public function test_scheduler_is_not_registered_without_time_and_timezone_configuration(): void
    {
        config([
            'renewals.schedule.time' => null,
            'renewals.schedule.timezone' => null,
            'cache.default' => 'array',
        ]);

        $this->artisan('schedule:list')
            ->expectsOutputToContain('No scheduled tasks have been defined.')
            ->assertSuccessful();
    }
}
