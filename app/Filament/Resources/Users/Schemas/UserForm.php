<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Spatie\Permission\Models\Permission;

class UserForm
{
    /**
     * @return array<string, array{label: string, prefixes: array<int, string>}>
     */
    protected static function permissionGroups(): array
    {
        return [
            'operations' => [
                'label' => 'Operations',
                'prefixes' => ['appointments', 'availability', 'patients', 'services'],
            ],
            'crm_content' => [
                'label' => 'CRM & Content',
                'prefixes' => ['messages', 'reviews', 'blog', 'before_after'],
            ],
            'finance' => [
                'label' => 'Finance',
                'prefixes' => ['finance'],
            ],
            'administration' => [
                'label' => 'Administration',
                'prefixes' => ['users', 'settings', 'analytics'],
            ],
        ];
    }

    protected static function permissionLabel(string $permissionName): string
    {
        $resourceLabels = [
            'appointments' => 'Appointments',
            'availability' => 'Availability',
            'patients' => 'Patients',
            'services' => 'Services',
            'messages' => 'Messages',
            'reviews' => 'Reviews',
            'blog' => 'Blog',
            'before_after' => 'Before & After',
            'finance' => 'Finance',
            'users' => 'Users & Roles',
            'settings' => 'Settings',
            'analytics' => 'Analytics',
        ];

        $actionLabels = [
            'view' => 'View',
            'create' => 'Create',
            'update' => 'Update',
            'delete' => 'Delete',
            'confirm' => 'Confirm',
            'manage' => 'Manage',
        ];

        [$resource, $action] = array_pad(explode('.', $permissionName, 2), 2, null);

        $resourceLabel = $resourceLabels[$resource] ?? str($resource)->replace('_', ' ')->title()->toString();
        $actionLabel = $actionLabels[$action] ?? str((string) $action)->replace('_', ' ')->title()->toString();

        return trim("{$resourceLabel} - {$actionLabel}");
    }

    public static function configure(Schema $schema): Schema
    {
        $permissionGroups = [];

        foreach (self::permissionGroups() as $groupKey => $group) {
            $permissionGroups[] = CheckboxList::make("permissions_{$groupKey}")
                ->label($group['label'])
                ->relationship(
                    'permissions',
                    'name',
                    function ($query) use ($group): void {
                        $query->where(function ($permissionQuery) use ($group): void {
                            foreach ($group['prefixes'] as $prefix) {
                                $permissionQuery
                                    ->orWhere('name', 'like', "{$prefix}.%")
                                    ->orWhere('name', "{$prefix}.manage");
                            }
                        });
                    }
                )
                ->getOptionLabelFromRecordUsing(
                    fn (Permission $record): string => self::permissionLabel($record->name)
                )
                ->columns(2)
                ->bulkToggleable()
                ->searchable()
                ->columnSpanFull();
        }

        return $schema
            ->components([
                Section::make('User Information')
                    ->schema([
                        TextInput::make('name')->required()->maxLength(120),
                        TextInput::make('email')->email()->required()->maxLength(150)->unique(ignoreRecord: true),
                        TextInput::make('password')
                            ->password()
                            ->minLength(8)
                            ->dehydrated(fn (?string $state): bool => filled($state))
                            ->required(fn (string $operation): bool => $operation === 'create'),
                        Select::make('roles')
                            ->relationship('roles', 'name')
                            ->multiple()
                            ->preload()
                            ->required(),
                    ]),
                Section::make('Access Control')
                    ->description('Grant permissions by module. Users will only see and access resources they are allowed to use.')
                    ->schema($permissionGroups),
            ]);
    }
}
