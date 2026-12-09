<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HourPackage extends Model
{
    use HasFactory;

    public const TRANSMISSION_MANUAL = 'manual';

    public const TRANSMISSION_AUTOMATIC = 'automatic';

    public const TRANSMISSION_BOTH = 'both';

    protected $fillable = [
        'name',
        'hours',
        'price',
        'transmission_supported',
        'validity_days',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'hours' => 'decimal:2',
            'price' => 'decimal:2',
            'validity_days' => 'integer',
        ];
    }

    public function studentPackages(): HasMany
    {
        return $this->hasMany(StudentPackage::class);
    }
}
