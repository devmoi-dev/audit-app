<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditItem extends Model
{
    const TYPE_CASE_NUMBER = 'case_number';
    const TYPE_EMAIL = 'email';
    const TYPE_PHONE = 'phone';
    const TYPE_URL = 'url';
    const TYPE_ESTABLISHMENT_NUMBER = 'establishment_number';
    const TYPE_ACCOUNT_NAME = 'account_name';

    const ITEM_TYPES = [
        self::TYPE_CASE_NUMBER => 'رقم القضية / البلاغ',
        self::TYPE_EMAIL => 'البريد الإلكتروني',
        self::TYPE_PHONE => 'رقم الهاتف',
        self::TYPE_URL => 'الرابط / URL',
        self::TYPE_ESTABLISHMENT_NUMBER => 'رقم المنشأة',
        self::TYPE_ACCOUNT_NAME => 'اسم الحساب',
    ];

    protected $fillable = [
        'audit_id',
        'item_type',
        'item_value',
        'is_correct',
        'auditor_notes',
        'correction_recommendation',
    ];

    protected $casts = [
        'is_correct' => 'boolean',
    ];

    public function audit(): BelongsTo
    {
        return $this->belongsTo(Audit::class);
    }

    public function getItemTypeNameAttribute(): string
    {
        return self::ITEM_TYPES[$this->item_type] ?? $this->item_type;
    }

    public static function getItemTypes(): array
    {
        return self::ITEM_TYPES;
    }
}
