<?php

namespace App\Policies;

use App\Models\Book;
use App\Models\User;
// use Illuminate\Auth\Access\Response;

class BookPolicy
{
    public function update(User $user, Book $book): bool
    {
        // TODO 39: return true only if the book belongs to the user
        //          (see concept 35)
        return $book->user_id === $user->id;
    }
}
