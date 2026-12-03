<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'type',
        'image',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
    public const TYPE_VEG    = 'VEG';
    public const TYPE_NONVEG = 'NONVEG';

    public static function types(): array
    {
        return [self::TYPE_VEG, self::TYPE_NONVEG];
    }
    public function menus()
    {
        return $this->hasMany(Menu::class);
    }
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeVeg($query)
    {
        return $query->where('type', self::TYPE_VEG);
    }

    public function scopeNonVeg($query)
    {
        return $query->where('type', self::TYPE_NONVEG);
    }

    public function isVeg(): bool
    {
        return $this->type === self::TYPE_VEG;
    }

    public function isNonVeg(): bool
    {
        return $this->type === self::TYPE_NONVEG;
    }
}