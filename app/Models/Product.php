<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'price',
        'stock',
        'description',
        'image',
        'expiry_date',
        'is_active',
        'stock_status_override',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'expiry_date' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * Relationship: Product belongs to Category
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relationship: Product has many Reviews
     */
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Get approved reviews only
     */
    public function approvedReviews()
    {
        return $this->reviews()->approved();
    }

    /**
     * Get average rating
     */
    public function getAverageRatingAttribute()
    {
        return $this->approvedReviews()->avg('rating') ?? 0;
    }

    /**
     * Get total reviews count
     */
    public function getReviewsCountAttribute()
    {
        return $this->approvedReviews()->count();
    }

    /**
     * Get star rating HTML
     */
    public function getStarsHtmlAttribute()
    {
        $avg = $this->average_rating;
        $fullStars = floor($avg);
        $halfStar = ($avg - $fullStars) >= 0.5;
        
        $html = '';
        for ($i = 1; $i <= 5; $i++) {
            if ($i <= $fullStars) {
                $html .= '⭐';
            } elseif ($i == $fullStars + 1 && $halfStar) {
                $html .= '⭐'; // Or use a half-star icon
            } else {
                $html .= '☆';
            }
        }
        return $html;
    }

    /**
     * Check if product is expiring soon (within 3 days)
     */
    public function isExpiringSoon()
    {
        if (!$this->expiry_date) {
            return false;
        }

        return $this->expiry_date->diffInDays(now()) <= 3 && $this->expiry_date->isFuture();
    }

    /**
     * Get days until expiry
     */
    public function getDaysUntilExpiryAttribute()
    {
        if (!$this->expiry_date) {
            return null;
        }

        return $this->expiry_date->diffInDays(now());
    }

    /**
     * Get stock status badge (color and text)
     * 
     * @return array ['color' => 'red|yellow|green', 'text' => 'Habis|Terbatas|Tersedia']
     */
    public function getStockBadgeAttribute()
    {
        // Check override first
        if ($this->stock_status_override === 'force_empty') {
            return ['color' => 'red', 'text' => 'Habis'];
        }

        if ($this->stock_status_override === 'force_full') {
            return ['color' => 'green', 'text' => 'Tersedia'];
        }

        // Auto calculation
        if ($this->stock == 0) {
            return ['color' => 'red', 'text' => 'Habis'];
        }

        if ($this->stock < 10) {
            return ['color' => 'yellow', 'text' => 'Terbatas'];
        }

        return ['color' => 'green', 'text' => 'Tersedia'];
    }

    /**
     * Check if product is available for purchase
     * 
     * @return bool
     */
    public function isAvailable()
    {
        if (!$this->is_active) {
            return false;
        }

        if ($this->stock_status_override === 'force_empty') {
            return false;
        }

        if ($this->stock_status_override === 'force_full') {
            return true;
        }

        return $this->stock > 0;
    }

    /**
     * Scope: Only active products
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: Only in-stock products
     */
    public function scopeInStock($query)
    {
        return $query->where(function ($q) {
            $q->where('stock', '>', 0)
              ->orWhere('stock_status_override', 'force_full');
        })->where('stock_status_override', '!=', 'force_empty');
    }

    /**
     * Scope: Low stock products (less than 10)
     */
    public function scopeLowStock($query)
    {
        return $query->where('stock', '<', 10)
                     ->where('stock', '>', 0)
                     ->where('stock_status_override', 'auto');
    }
}
