<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditFinding extends Model
{
    const TYPE_DATA_REVIEW = 'data_review';
    const TYPE_LANGUAGE_EDITING = 'language_editing';
    const TYPE_PROCEDURAL = 'procedural';

    const FINDING_TYPES = [
        self::TYPE_DATA_REVIEW => 'مراجعة البيانات والمعلومات',
        self::TYPE_LANGUAGE_EDITING => 'تدقيق اللغة والتحرير',
        self::TYPE_PROCEDURAL => 'تدقيق الإجراءات',
    ];

    const CATEGORY_TEXT_FORMATTING = 'text_formatting';
    const CATEGORY_FONT_SIZE = 'font_size';
    const CATEGORY_SPELLING = 'spelling';
    const CATEGORY_COMMUNICATION = 'communication';
    const CATEGORY_ARCHIVING = 'archiving';

    const LANGUAGE_CATEGORIES = [
        self::CATEGORY_TEXT_FORMATTING => 'تنسيق النص',
        self::CATEGORY_FONT_SIZE => 'حجم الخط',
        self::CATEGORY_SPELLING => 'الأخطاء الإملائية',
    ];

    const PROCEDURAL_CATEGORIES = [
        self::CATEGORY_COMMUNICATION => 'تواصل الشركة',
        self::CATEGORY_ARCHIVING => 'أرشفة القضية / البلاغ',
    ];

    const STATUS_NOT_MENTIONED = 'not_mentioned';
    const STATUS_NOT_UPDATED = 'not_updated';
    const STATUS_NOT_ADDED = 'not_added';
    const STATUS_NOT_CLARIFIED = 'not_clarified';
    const STATUS_NOT_AVAILABLE = 'not_available';
    const STATUS_RECOMMENDATION = 'recommendation';
    const STATUS_APPROVED = 'approved';

    const STATUSES = [
        self::STATUS_NOT_MENTIONED => 'غير مذكور',
        self::STATUS_NOT_UPDATED => 'غير محدث',
        self::STATUS_NOT_ADDED => 'غير مضاف',
        self::STATUS_NOT_CLARIFIED => 'غير موضح',
        self::STATUS_NOT_AVAILABLE => 'غير متوفر',
        self::STATUS_RECOMMENDATION => 'توصية',
        self::STATUS_APPROVED => 'معتمد',
    ];

    protected $fillable = [
        'audit_id',
        'finding_type',
        'finding_category',
        'description',
        'status',
        'correction_suggestion',
    ];

    public function audit(): BelongsTo
    {
        return $this->belongsTo(Audit::class);
    }

    public function getFindingTypeNameAttribute(): string
    {
        return self::FINDING_TYPES[$this->finding_type] ?? $this->finding_type;
    }

    public function getStatusNameAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function getCategoryNameAttribute(): string
    {
        $allCategories = array_merge(self::LANGUAGE_CATEGORIES, self::PROCEDURAL_CATEGORIES);
        return $allCategories[$this->finding_category] ?? $this->finding_category;
    }

    public static function getFindingTypes(): array
    {
        return self::FINDING_TYPES;
    }

    public static function getStatuses(): array
    {
        return self::STATUSES;
    }

    public static function getLanguageCategories(): array
    {
        return self::LANGUAGE_CATEGORIES;
    }

    public static function getProceduralCategories(): array
    {
        return self::PROCEDURAL_CATEGORIES;
    }
}
