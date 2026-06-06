<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Message extends Model
{
    use HasFactory;

    public const STATUS_UNREAD = 'unread';
    public const STATUS_READ = 'read';
    public const STATUS_REPLIED = 'replied';
    public const LEGACY_STATUS_NEW = 'new';

    protected $fillable = [
        'name',
        'email',
        'subject',
        'phone',
        'message',
        'status',
        'read_at',
        'replied_at',
    ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
            'replied_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Message $message): void {
            if ($message->status === self::LEGACY_STATUS_NEW) {
                $message->status = self::STATUS_UNREAD;
            }

            if (in_array($message->status, [self::STATUS_READ, self::STATUS_REPLIED], true)) {
                $message->read_at ??= now();
            }

            if ($message->status === self::STATUS_UNREAD) {
                $message->read_at = null;
            }
        });
    }

    public function scopeUnread(Builder $query): Builder
    {
        return $query->whereIn('status', [self::STATUS_UNREAD, self::LEGACY_STATUS_NEW]);
    }

    public function isUnread(): bool
    {
        return in_array($this->status, [self::STATUS_UNREAD, self::LEGACY_STATUS_NEW], true);
    }

    public function statusLogs(): HasMany
    {
        return $this->hasMany(MessageStatusLog::class);
    }
}
