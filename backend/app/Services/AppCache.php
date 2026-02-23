<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

class AppCache
{
    public const KEY_CATEGORIES = 'app.categories';
    public const KEY_CATEGORIES_WITH_COUNT = 'app.categories_with_tools_count';
    public const KEY_TOOLS_APPROVED_COUNT = 'app.tools_approved_count';
    public const KEY_ROLES = 'app.roles';
    public const KEY_USERS_COUNT = 'app.users_count';
    public const KEY_HOME_TOOLS_VERSION = 'app.home_tools_version';

    /** Изтрива кеша на инструментите в Dashboard при ново ревю (рейтингът се преизчислява). */
    public static function clearForCommentsChange(): void
    {
        Cache::increment(self::KEY_HOME_TOOLS_VERSION);
    }

    /** Изчиства кеша за категории и брой одобрени инструменти. */
    public static function clearForToolsChange(): void
    {
        Cache::forget(self::KEY_CATEGORIES);
        Cache::forget(self::KEY_CATEGORIES_WITH_COUNT);
        Cache::forget(self::KEY_TOOLS_APPROVED_COUNT);
    }

    /** Изчиства кеша за брой потребители (при регистрация). */
    public static function clearForUsersChange(): void
    {
        Cache::forget(self::KEY_USERS_COUNT);
    }
}
