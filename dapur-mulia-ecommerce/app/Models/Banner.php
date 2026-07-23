<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'subtitle',
        'description',
        'image',
        'link',
        'button_text',
        'sort_order',
        'status',
    ];

    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('uploads/banners/' . $this->image);
        }
        return asset('images/default-banner.jpg');
    }

    public function getStatusLabelAttribute()
    {
        return $this->status == 'active' 
            ? '<span class="badge bg-success">Active</span>' 
            : '<span class="badge bg-danger">Inactive</span>';
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active')->orderBy('sort_order');
    }
}

