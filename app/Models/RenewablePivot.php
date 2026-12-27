<?php

namespace App\Models;

use App\Casts\MoneyCast;
use Illuminate\Database\Eloquent\Relations\MorphPivot;

class RenewablePivot extends MorphPivot
{
    protected $casts = [
        'amount' => MoneyCast::class,
    ];
}
