<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Audit extends Model
{
    const TYPE_LANGUAGE_AND_EDIT = 'language_and_edit';
    const TYPE_PROCEDURE = 'procedure';
    const TYPE_DATA_AND_INFORMATION = 'data_and_information';

    const AUDIT_TYPES = [
        self::TYPE_LANGUAGE_AND_EDIT => 'اللغة و التحرير',
        self::TYPE_PROCEDURE => 'تدقيق الاجراءات',
        self::TYPE_DATA_AND_INFORMATION => 'مراجعة بيانات ، معلومات',
    ];

    protected $fillable = [
        'audit_number',
        'department',
        'auditor_name',
        'audit_date',
        'audit_type',
        'findings',
        'recommendations',
        'status',
        'severity',
        'follow_up_date',
    ];

    protected $casts = [
        'audit_date' => 'date',
        'follow_up_date' => 'date',
    ];

    public function auditItems(): HasMany
    {
        return $this->hasMany(AuditItem::class);
    }

    public function auditFindings(): HasMany
    {
        return $this->hasMany(AuditFinding::class);
    }

    public function languageEntries(): HasMany
    {
        return $this->hasMany(LanguageAuditEntry::class);
    }

    public function procedureEntries(): HasMany
    {
        return $this->hasMany(ProcedureAuditEntry::class);
    }

    public static function getAuditTypes(): array
    {
        return self::AUDIT_TYPES;
    }

    public function getAuditTypeNameAttribute(): string
    {
        return self::AUDIT_TYPES[$this->audit_type] ?? $this->audit_type;
    }
}
