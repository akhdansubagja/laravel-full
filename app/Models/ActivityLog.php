<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'action',
        'entity_type',
        'entity_id',
        'entity_label',
        'details',
        'ip_address',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'entity_id' => 'integer',
            'created_at' => 'datetime',
        ];
    }

    public static function record(
        string $action,
        string $entityType,
        ?int $entityId,
        string $entityLabel,
        string $details = ''
    ): void {
        try {
            static::create([
                'action' => substr(strtoupper($action), 0, 30),
                'entity_type' => substr($entityType, 0, 40),
                'entity_id' => $entityId,
                'entity_label' => substr($entityLabel, 0, 160),
                'details' => substr($details, 0, 255),
                'ip_address' => substr((string) request()->ip(), 0, 45),
                'created_at' => now(),
            ]);
        } catch (\Throwable) {
            // Jangan gagalkan transaksi utama bila penulisan log gagal.
        }
    }
}
