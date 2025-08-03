<?php

declare(strict_types=1);

namespace App\Models;

interface UserInterface
{
    public const TABLE = 'users';

    public const TELEGRAM_ID_ATTRIBUTE = 'telegram_id';
    public const NAME_ATTRIBUTE = 'name';
    public const SUBSCRIBED_ATTRIBUTE = 'subscribed';
}
