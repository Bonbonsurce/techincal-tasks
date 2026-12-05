<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\OrganizationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Src\Application\Enums\ParseFailureReason;
use Src\Application\Enums\ParseStatus;

/**
 * @property int $id
 * @property int $user_id
 * @property string $source_url
 * @property string|null $yandex_org_id
 * @property string|null $name
 * @property string|null $rating
 * @property int $ratings_count
 * @property int $reviews_count
 * @property ParseStatus $parse_status
 * @property ParseFailureReason|null $parse_failure_reason
 * @property string|null $parse_error_message
 * @property int $parse_progress
 * @property CarbonImmutable|null $last_parsed_at
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 */
#[Fillable([
    'user_id',
    'source_url',
    'yandex_org_id',
    'name',
    'rating',
    'ratings_count',
    'reviews_count',
    'parse_status',
    'parse_failure_reason',
    'parse_error_message',
    'parse_progress',
    'last_parsed_at',
])]
class Organization extends Model
{
    /** @use HasFactory<OrganizationFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'parse_status' => ParseStatus::class,
            'parse_failure_reason' => ParseFailureReason::class,
            'ratings_count' => 'integer',
            'reviews_count' => 'integer',
            'parse_progress' => 'integer',
            'last_parsed_at' => 'immutable_datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<Review, $this>
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * @return HasMany<OrganizationSnapshot, $this>
     */
    public function snapshots(): HasMany
    {
        return $this->hasMany(OrganizationSnapshot::class);
    }
}
