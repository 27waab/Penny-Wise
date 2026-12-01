<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'title',
    'amount',
    'type',
    'category',
    'description',
    'transaction_date'
])]
class Transactions extends Model
{
    public function user () :BelongsTo {
        return $this->belongsTo(User::class);
    }
}
