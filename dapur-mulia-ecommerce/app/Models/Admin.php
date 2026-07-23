<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'avatar',
        'role',
        'status',
        'last_login',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'last_login' => 'datetime',
    ];

    public function getAvatarUrlAttribute()
    {
        if ($this->avatar && $this->avatar != 'default-avatar.png') {
            return asset('uploads/avatars/' . $this->avatar);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=FF7A00&color=fff&size=200';
    }

    public function getRoleLabelAttribute()
    {
        $labels = [
            'superadmin' => '<span class="badge bg-danger">Super Admin</span>',
            'admin' => '<span class="badge bg-primary">Admin</span>',
        ];
        return $labels[$this->role] ?? '<span class="badge bg-secondary">Staff</span>';
    }

    public function getStatusLabelAttribute()
    {
        $labels = [
            'active' => '<span class="badge bg-success">Active</span>',
            'inactive' => '<span class="badge bg-warning">Inactive</span>',
        ];
        return $labels[$this->status] ?? '<span class="badge bg-secondary">Unknown</span>';
    }

    public function isSuperAdmin()
    {
        return $this->role === 'superadmin';
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}

