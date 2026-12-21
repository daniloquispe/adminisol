<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RenewalNotificationDelivery extends Model
{
    protected $fillable = [
        'renewal_id',
        'email',
        'attempts',
        'sent_at',
        'last_error',
    ];

    protected function casts(): array
    {
        return [
            'sent_at' => 'datetime',
        ];
    }

    public function renewal(): BelongsTo
    {
        return $this->belongsTo(Renewal::class);
    }
}
