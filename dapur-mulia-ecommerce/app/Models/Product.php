<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'short_description',
        'price',
        'discount_price',
        'discount_percent',
        'stock',
        'weight',
        'unit',
        'image',
        'images',
        'rating',
        'total_reviews',
        'total_sold',
        'is_featured',
        'is_popular',
        'is_new',
        'has_discount',
        'status',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];

    protected $casts = [
        'images' => 'array',
        'is_featured' => 'boolean',
        'is_popular' => 'boolean',
        'is_new' => 'boolean',
        'has_discount' => 'boolean',
        'price' => 'decimal:2',
        'discount_price' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name) . '-' . uniqid();
            }
        });
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function approvedReviews()
    {
        return $this->hasMany(Review::class)->where('status', 'approved');
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class);
    }

    public function wishlistUsers()
    {
        return $this->belongsToMany(User::class, 'wishlist');
    }

    public function getImageUrlAttribute()
    {
        if ($this->image && $this->image != 'default-product.png') {
            return asset('uploads/products/' . $this->image);
        }
        return asset('images/default-product.png');
    }

    public function getImagesArrayAttribute()
    {
        $images = is_array($this->images) ? $this->images : [];
        if (!empty($this->image)) {
            array_unshift($images, $this->image);
        }
        return array_unique($images);
    }

    public function getDisplayPriceAttribute()
    {
        if ($this->has_discount && $this->discount_price > 0) {
            return 'Rp ' . number_format($this->discount_price, 0, ',', '.');
        }
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function getOriginalPriceAttribute()
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function getDiscountPriceFormattedAttribute()
    {
        return $this->discount_price ? 'Rp ' . number_format($this->discount_price, 0, ',', '.') : null;
    }

    public function getDiscountBadgeAttribute()
    {
        if ($this->has_discount && $this->discount_percent > 0) {
            return '<span class="badge-discount">-' . $this->discount_percent . '%</span>';
        }
        return '';
    }

    public function getIsNewBadgeAttribute()
    {
        if ($this->is_new) {
            return '<span class="badge-new">Baru</span>';
        }
        return '';
    }

    public function getRatingStarsAttribute()
    {
        $stars = '';
        $rating = round($this->rating);
        for ($i = 1; $i <= 5; $i++) {
            if ($i <= $rating) {
                $stars .= '<i class="fas fa-star text-warning"></i>';
            } elseif ($i - 0.5 <= $rating) {
                $stars .= '<i class="fas fa-star-half-alt text-warning"></i>';
            } else {
                $stars .= '<i class="far fa-star text-warning"></i>';
            }
        }
        return $stars;
    }

    public function getStatusLabelAttribute()
    {
        $labels = [
            'active' => '<span class="badge bg-success">Active</span>',
            'inactive' => '<span class="badge bg-warning">Inactive</span>',
            'draft' => '<span class="badge bg-secondary">Draft</span>',
        ];
        return $labels[$this->status] ?? '<span class="badge bg-secondary">Unknown</span>';
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopePopular($query)
    {
        return $query->where('is_popular', true);
    }

    public function scopeNewProducts($query)
    {
        return $query->where('is_new', true);
    }

    public function scopeDiscounted($query)
    {
        return $query->where('has_discount', true);
    }

    public function scopeInStock($query)
    {
        return $query->where('stock', '>', 0);
    }

    public function scopeSearch($query, $term)
    {
        return $query->where(function($q) use ($term) {
            $q->where('name', 'LIKE', "%{$term}%")
              ->orWhere('description', 'LIKE', "%{$term}%")
              ->orWhere('short_description', 'LIKE', "%{$term}%")
              ->orWhereHas('category', function($cq) use ($term) {
                  $cq->where('name', 'LIKE', "%{$term}%");
              });
        });
    }

    public function scopeFilterByPriceRange($query, $min, $max)
    {
        return $query->where(function($q) use ($min, $max) {
            $q->whereBetween('price', [$min, $max])
              ->orWhere(function($q2) use ($min, $max) {
                  $q2->where('has_discount', true)
                     ->whereBetween('discount_price', [$min, $max]);
              });
        });
    }

    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }
}

