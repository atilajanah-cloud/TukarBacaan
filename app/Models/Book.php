<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'title',
    'author',
    'condition',
    'exchange_type',
    'status',
    'area',
    'cover_image',
])]
class Book extends Model
{
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(BookTransaction::class);
    }

    public function offeredInTransactions(): HasMany
    {
        return $this->hasMany(BookTransaction::class, 'offered_book_id');
    }
}
