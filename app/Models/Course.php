<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Course extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'category_id',
        'teacher_id',
        'title',
        'slug',
        'description',
        'price',
        'level',
        'thumbnail',
        'status',
    ];

    /**
     * Get the teacher who manages this course.
     */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
        ];
    }

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Get the category that this course belongs to.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the chapters in this course.
     */
    public function chapters(): HasMany
    {
        return $this->hasMany(Chapter::class)->orderBy('order_number');
    }

    /**
     * Get enrollments for this course.
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * Get order items containing this course.
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Get all lessons belonging to this course through chapters.
     */
    public function lessons(): HasManyThrough
    {
        return $this->hasManyThrough(Lesson::class, Chapter::class);
    }

    /**
     * Get all reviews for this course through enrollments.
     */
    public function reviews(): HasManyThrough
    {
        return $this->hasManyThrough(Review::class, Enrollment::class);
    }

    /**
     * Scope a query to only include published courses.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    /**
     * Scope a query to search courses by title or description.
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (!empty($term)) {
            return $query->where(function (Builder $q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                  ->orWhere('description', 'like', "%{$term}%");
            });
        }

        return $query;
    }

    /**
     * Scope a query to filter by category ID.
     */
    public function scopeByCategory(Builder $query, $categoryId): Builder
    {
        if (!empty($categoryId)) {
            return $query->where('category_id', $categoryId);
        }

        return $query;
    }

    /**
     * Scope a query to filter by difficulty level.
     */
    public function scopeByLevel(Builder $query, $level): Builder
    {
        if (!empty($level)) {
            return $query->where('level', $level);
        }

        return $query;
    }

    /**
     * Get formatted price string in Indonesian Rupiah.
     */
    public function getFormattedPrice(): string
    {
        if ((float) $this->price === 0.0 || (float) $this->price === 0) {
            return 'Gratis';
        }

        return 'Rp ' . number_format((float) $this->price, 0, ',', '.');
    }

    /**
     * Accessor for formatted price.
     */
    protected function formattedPrice(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->getFormattedPrice(),
        );
    }

    /**
     * Get total number of lessons in this course.
     */
    public function getTotalLessons(): int
    {
        return $this->relationLoaded('lessons')
            ? $this->lessons->count()
            : $this->lessons()->count();
    }

    /**
     * Accessor for total lessons.
     */
    protected function totalLessons(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->getTotalLessons(),
        );
    }

    /**
     * Get average rating score for this course.
     */
    public function getAverageRating(): float
    {
        $avg = $this->reviews()->avg('rating');

        return round((float) ($avg ?? 0.0), 1);
    }

    /**
     * Accessor for average rating.
     */
    protected function averageRating(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->getAverageRating(),
        );
    }
}
