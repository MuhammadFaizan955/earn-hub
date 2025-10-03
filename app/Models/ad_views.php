<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ad_views extends Model
{
    //
    protected $fillable = [
        'ad_id',
        'user_id',
        'viewed_at',
    ];

    public function ad()
    {
        return $this->belongsTo(Ad::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
