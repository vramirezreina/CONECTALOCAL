<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LocalService extends Model
{
    protected $fillable = [
        'provider_id',
        'category_id',
        'title',
        'description',
        'price_reference',
        'status',
    ];

    public function provider()
    {
        return $this->belongsTo(User::class, 'provider_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function requests()
    {
        return $this->hasMany(ServiceRequest::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function getAverageRatingAttribute(): ?float
    {
        $average = $this->reviews()->avg('rating');

        return $average ? round($average, 1) : null;
    }
}
