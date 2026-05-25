<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'category_id',
        'title',
        'description',
        'date',
        'location',
        'price',
        'stock',
        'poster_path'
    ];

    protected $casts = [
        'date' => 'datetime',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function getPosterUrlAttribute()
    {
        if ($this->poster_path) {
            if (str_starts_with($this->poster_path, 'http')) {
                return $this->poster_path;
            }

            if (file_exists(public_path($this->poster_path))) {
                return asset($this->poster_path);
            }

            if (file_exists(storage_path('app/public/'.$this->poster_path))) {
                return asset('storage/'.$this->poster_path);
            }
        }

        return asset('assets/concert.png');
    }
}