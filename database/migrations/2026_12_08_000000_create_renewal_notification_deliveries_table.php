<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('renewal_notification_deliveries', function (Blueprint $table): void {
            $table->id();
            $table->foreignIdFor(\App\Models\Renewal::class)->constrained()->cascadeOnDelete();
            $table->string('email');
            $table->unsignedInteger('attempts')->default(0);
            $table->timestamp('sent_at')->nullable();
            $table->text('last_error')->nullable();
            $table->timestamps();

            $table->unique(['renewal_id', 'email']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('renewal_notification_deliveries');
    }
};
