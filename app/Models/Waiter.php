<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Waiter extends Model
{
    use HasFactory, SoftDeletes;

    // ⚠️ $connection MAT likho — default (tenant) use karega

    protected $fillable = [
        'name',
        'phone',
        'email',
        'status',
    ];

    protected $casts = [
        // status string hi rahega, cast ki zaroorat nahi
    ];


    public const STATUS_ACTIVE   = 'active';
    public const STATUS_INACTIVE = 'inactive';

    public static function statuses(): array
    {
        return [self::STATUS_ACTIVE, self::STATUS_INACTIVE];
    }

 
    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function scopeInactive($query)
    {
        return $query->where('status', self::STATUS_INACTIVE);
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function markActive(): self
    {
        $this->update(['status' => self::STATUS_ACTIVE]);
        return $this;
    }

    public function markInactive(): self
    {
        $this->update(['status' => self::STATUS_INACTIVE]);
        return $this;
    }
}