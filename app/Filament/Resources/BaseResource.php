<?php

namespace App\Filament\Resources;

use Filament\Resources\Resource;

abstract class BaseResource extends Resource
{
    protected static ?string $permissionPrefix = null;

    public static function shouldRegisterNavigation(): bool
    {
        return static::canAccess();
    }

    public static function canAccess(): bool
    {
        return static::canViewAny();
    }

    public static function canViewAny(): bool
    {
        return static::canPermission('view');
    }

    public static function canCreate(): bool
    {
        return static::canPermission('create');
    }

    public static function canEdit(mixed $record): bool
    {
        return static::canPermission('update');
    }

    public static function canDelete(mixed $record): bool
    {
        return static::canPermission('delete');
    }

    protected static function canPermission(string $action): bool
    {
        $user = auth()->user();

        if (! $user) {
            return false;
        }

        $prefix = static::getPermissionPrefix();

        return $user->canAny([
            "{$prefix}.{$action}",
            "{$prefix}.manage",
        ]);
    }

    protected static function getPermissionPrefix(): string
    {
        if (filled(static::$permissionPrefix)) {
            return (string) static::$permissionPrefix;
        }

        return (string) str(class_basename(static::class))
            ->beforeLast('Resource')
            ->snake();
    }
}
