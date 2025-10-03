<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ad extends Model
{
    //
    protected $fillable = [
        'title',
        'description',
        'image_url',
        'link_url',
        'is_active',
    ];

    public function views()
    {
        return $this->hasMany(ad_views::class);
    }
}
