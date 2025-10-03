<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Withdrawl extends Model
{
    //
    protected $table = 'withdrawals';

    protected $fillable = ['amount', 'method', 'account_name', 'account_number',  'user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
