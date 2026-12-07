<?php

namespace App\Models;

use App\Enums\BookStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Book extends Model
{
    // TODO 9: $fillable with: title, author, status, rating, notes
    //         (user_id stays OUT on purpose, see concept 4)
    protected $fillable = ["title", "author", "status", "rating", "notes"];

    protected function casts(): array
    {
        return [
            // TODO 10: 'status' => BookStatus::class
            'status' => BookStatus::class
        ];
    }

    public function user(): BelongsTo
    {
        // TODO 11: return $this->belongsTo(User::class);
        return $this->belongsTo(User::class);
    }
}
