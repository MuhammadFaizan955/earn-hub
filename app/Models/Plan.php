<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    //
   protected $fillable = ['name', 'price', 'daily_earning', 'ads_per_day'];

    public function planRequests()
    {
        return $this->hasMany(PlanRequest::class);
    }

}
