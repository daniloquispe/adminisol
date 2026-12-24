<?php

namespace App\Console\Commands;

use App\Actions\GenerateRenewalsAction;
use App\Actions\SendRenewalNotification;
use App\Actions\SendRenewalNotifications;
use Illuminate\Console\Command;

class ProcessRenewals extends Command
{
    protected $signature = 'renewals:process';

    protected $description = 'Generate renewal alerts and send pending notifications.';

    public function handle(
        GenerateRenewalsAction $generateRenewals,
        SendRenewalNotifications $sendRenewalNotifications,
        SendRenewalNotification $sendRenewalNotification,
    ): int {
        $generateRenewals->execute();
        $sendRenewalNotifications->execute($sendRenewalNotification);

        return self::SUCCESS;
    }
}
