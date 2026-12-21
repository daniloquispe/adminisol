<?php

namespace App\Actions;

use App\Mail\RenewalNotification;
use App\Models\Renewal;
use App\Models\RenewalNotificationDelivery;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendRenewalNotification
{
	public function execute(Renewal $renewal, Collection $bankAccounts): bool
	{
		$customer = $renewal->customer()->first();
		$billingContacts = $customer?->activeBillingContacts()->get() ?? collect();

		if ($billingContacts->isEmpty()) {
			Log::warning('Renewal notification has no active billing contacts.', [
				'renewal_id' => $renewal->id,
				'customer_id' => $renewal->customer_id,
			]);

			return false;
		}

		$recipients = [];
		$allDelivered = true;

		foreach ($billingContacts as $billingContact) {
			$email = strtolower(trim((string) $billingContact->pivot->email));

			if ($email === '') {
				$allDelivered = false;
				Log::warning('Active billing contact has no e-mail address.', [
					'renewal_id' => $renewal->id,
					'contact_id' => $billingContact->id,
				]);

				continue;
			}

			$recipients[$email] ??= $billingContact;
		}

		foreach ($recipients as $email => $billingContact) {
			$delivery = RenewalNotificationDelivery::query()->firstOrCreate([
				'renewal_id' => $renewal->id,
				'email' => $email,
			]);

			if ($delivery->sent_at) {
				continue;
			}

			$delivery->attempts++;
			$delivery->last_error = null;
			$delivery->save();

			try {
				Mail::to($email)->send(new RenewalNotification($billingContact->first_name, $renewal, $bankAccounts));
			} catch (Throwable $exception) {
				$delivery->last_error = $exception->getMessage();
				$delivery->save();

				Log::warning('Renewal e-mail delivery failed.', [
					'renewal_id' => $renewal->id,
					'email' => $email,
					'error' => $exception->getMessage(),
				]);

				$allDelivered = false;
				continue;
			}

			$delivery->sent_at = Carbon::now();
			$delivery->last_error = null;
			$delivery->save();
		}

		if ($allDelivered) {
			$timezone = config('renewals.schedule.timezone', config('app.timezone'));
			$renewal->update(['notification_sent_at' => Carbon::today($timezone)]);
		}

		return $allDelivered;
	}
}
