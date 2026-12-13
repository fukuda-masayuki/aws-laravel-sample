<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Customer extends Model
{
    public const STATUSES = ['lead' => '見込み', 'negotiating' => '商談中', 'active' => '取引中', 'paused' => '休眠'];

    protected function casts(): array
    {
        return ['contacted_at' => 'date'];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
