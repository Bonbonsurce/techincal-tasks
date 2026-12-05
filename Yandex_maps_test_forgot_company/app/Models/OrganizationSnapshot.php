<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $organization_id
 * @property string|null $rating
 * @property int $ratings_count
 * @property int $reviews_count
 * @property array<string, mixed>|null $payload
 * @property Carbon|null $created_at
 */
#[Fillable([
    'organization_id',
    'rating',
    'ratings_count',
    'reviews_count',
    'payload',
])]
class OrganizationSnapshot extends Model
{
    public $timestamps = false;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'ratings_count' => 'integer',
            'reviews_count' => 'integer',
            'payload' => 'array',
            'created_at' => 'immutable_datetime',
        ];
    }

    /**
     * @return BelongsTo<Organization, $this>
     */
    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }
}
