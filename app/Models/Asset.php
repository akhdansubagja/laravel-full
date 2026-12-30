<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Asset extends Model
{
    protected $fillable = [
        'category_id',
        'asset_code',
        'name',
        'brand',
        'serial_number',
        'location',
        'pic_name',
        'quantity',
        'unit_price',
        'purchase_date',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price' => 'decimal:2',
            'purchase_date' => 'date',
        ];
    }

    public const STATUSES = [
        'aktif' => 'Aktif',
        'maintenance' => 'Maintenance',
        'rusak' => 'Rusak',
        'nonaktif' => 'Nonaktif',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class, 'entity_id')
            ->where('entity_type', 'asset')
            ->latest('id');
    }

    public function getTotalValueAttribute(): float
    {
        return (float) $this->quantity * (float) $this->unit_price;
    }

    public function getFormattedUnitPriceAttribute(): string
    {
        return 'Rp ' . number_format((float) $this->unit_price, 0, ',', '.');
    }

    public function getFormattedTotalValueAttribute(): string
    {
        return 'Rp ' . number_format($this->total_value, 0, ',', '.');
    }

    public static function suggestCode(?string $categoryCode = 'AST'): string
    {
        $clean = strtoupper(preg_replace('/[^A-Z0-9]/i', '', (string) $categoryCode));
        $prefix = 'AST-' . ($clean !== '' ? $clean : 'AST') . '-';

        $codes = static::query()
            ->where('asset_code', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->limit(50)
            ->pluck('asset_code');

        $max = 0;
        foreach ($codes as $code) {
            if (preg_match('/(\d+)$/', (string) $code, $m)) {
                $max = max($max, (int) $m[1]);
            }
        }

        return $prefix . str_pad((string) ($max + 1), 3, '0', STR_PAD_LEFT);
    }

    public static function normalizePrice(mixed $raw): mixed
    {
        if ($raw === null || $raw === '') {
            return '0';
        }
        $normalized = str_replace(['Rp', 'rp', ' '], '', (string) $raw);
        if (str_contains($normalized, ',') && str_contains($normalized, '.')) {
            $normalized = str_replace('.', '', $normalized);
            $normalized = str_replace(',', '.', $normalized);
        } elseif (str_contains($normalized, '.') && preg_match('/^\d{1,3}(\.\d{3})+$/', $normalized)) {
            $normalized = str_replace('.', '', $normalized);
        } elseif (str_contains($normalized, ',')) {
            $normalized = str_replace(',', '.', $normalized);
        }

        return $normalized;
    }
}
