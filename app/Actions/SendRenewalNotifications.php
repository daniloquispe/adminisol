<?php

namespace App\Actions;

use App\Models\BankAccount;
use App\Models\Renewal;
use Illuminate\Support\Collection;

class SendRenewalNotifications
{
	public function execute(SendRenewalNotification $action): void
	{
		$bankAccounts = $this->getBankAccounts();
		$renewals = Renewal::query()
			->whereNull('notification_sent_at')
			->get();

		foreach ($renewals as $renewal)
			$action->execute($renewal, $bankAccounts);
	}

	private function getBankAccounts(): Collection
	{
		return BankAccount::query()
			->where('is_active', true)
			->with('bank')
			->get();
	}
}
