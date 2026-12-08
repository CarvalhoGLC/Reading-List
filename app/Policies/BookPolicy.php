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

    public function delete(User $user, Book $book): bool
    {
        // TODO 51: same ownership rule as update(); return the comparison
        //          directly, always returning a bool (see concept 35)
        return $book->user_id === $user->id;
    }
}
