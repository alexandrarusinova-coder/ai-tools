<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    protected $fillable = [
        'user_id',
        'action',
        'subject_type',
        'subject_id',
        'subject_name',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Записва действие в одит лога.
     */
    public static function log(string $action, ?int $subjectId, ?string $subjectName = null): void
    {
        self::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'subject_type' => 'tool',
            'subject_id' => $subjectId,
            'subject_name' => $subjectName,
        ]);
    }

    /** Етикети на действията за показ в интерфейса. */
    public static function actionLabels(): array
    {
        return [
            'created' => 'Добавяне',
            'updated' => 'Редактиране',
            'deleted' => 'Изтриване',
            'approved' => 'Одобрение',
            'rejected' => 'Отхвърляне',
        ];
    }

    public function getActionLabelAttribute(): string
    {
        return self::actionLabels()[$this->action] ?? $this->action;
    }
}
