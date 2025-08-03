<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model implements UserInterface
{
    protected $fillable = [
        self::NAME_ATTRIBUTE,
        self::TELEGRAM_ID_ATTRIBUTE,
        self::SUBSCRIBED_ATTRIBUTE
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            self::SUBSCRIBED_ATTRIBUTE => 'boolean'
        ];
    }
}
