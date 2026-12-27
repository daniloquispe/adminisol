<?php

namespace App\Actions;

use App\Enums\DomainStatus;
use App\Enums\HostingAccountStatus;
use App\Models\Currency;
use App\Models\Customer;
use App\Models\Renewal;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\DB;

class GenerateRenewalsAction
{
    private int $daysBefore = 30;

    public function execute(): void
    {
        $timezone = config('renewals.schedule.timezone', config('app.timezone'));
        $limitDate = Carbon::today($timezone)->addDays($this->daysBefore);

        $customers = Customer::query()
            ->where('is_enabled', true)
            ->with([
                'hostingAccounts' => fn (Relation $query) => $query
                    ->where('status', HostingAccountStatus::Active)
                    ->whereNull('terminated_at')
                    ->where('expiring_at', '<=', $limitDate)
                    ->with('plan'),
                'domains' => fn (Relation $query) => $query
                    ->where('status', DomainStatus::Active)
                    ->whereNull('cancelled_at')
                    ->where('is_external', false)
                    ->where('expiring_at', '<=', $limitDate),
            ])
            ->get();

        foreach ($customers as $customer) {
            $hostingAccounts = $customer->hostingAccounts;
            $domains = $customer->domains;

            if ($hostingAccounts->isEmpty() && $domains->isEmpty()) {
                continue;
            }

            DB::transaction(function () use ($customer, $hostingAccounts, $domains): void {
                $lockedCustomer = Customer::query()
                    ->where('is_enabled', true)
                    ->whereKey($customer->id)
                    ->lockForUpdate()
                    ->first();

                if (! $lockedCustomer || Renewal::query()
                    ->where('customer_id', $customer->id)
                    ->whereNull('renewed_at')
                    ->exists()) {
                    return;
                }

                $currency = Currency::query()
                    ->where('code', 'PEN')
                    ->firstOrFail();

                $services = $hostingAccounts->concat($domains);
                $dueAt = $services
                    ->sortBy(fn ($service): int => $service->expiring_at->getTimestamp())
                    ->first()
                    ->expiring_at;

                $renewal = new Renewal([
                    'customer_id' => $customer->id,
                    'due_at' => $dueAt,
                    'currency_id' => $currency->id,
                ]);
                $renewal->save();

                foreach ($hostingAccounts as $hostingAccount) {
                    $renewal->hostingAccounts()->attach($hostingAccount->id, [
                        'amount' => $hostingAccount->plan->price_year,
                    ]);
                }

                foreach ($domains as $domain) {
                    $renewal->domains()->attach($domain->id, ['amount' => 65.00]);
                }
            });
        }
    }
}
