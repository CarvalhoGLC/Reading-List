<?php

namespace App\Enums;

enum BookStatus: string
{
    case WantToRead = 'want_to_read';

    // TODO 7: add the other two cases: Reading = 'reading' and Finished = 'finished'
    case Reading = 'reading';

    case Finished = 'finished';

    public function label(): string
    {
        // TODO 8: return a readable text for each case using match ($this):
        //         'Want to read', 'Reading', 'Finished'
        //         hint: self::WantToRead => '...',
        return match ($this) {
            self::WantToRead => 'Want to read',
            self::Reading => 'Reading',
            self::Finished => 'Finished',
        };
    }
}