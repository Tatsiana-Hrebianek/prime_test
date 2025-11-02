<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserLogin extends Model
{
    protected $fillable = ['user_id', 'logged_in_at', 'ip', 'user_agent'];
    public $timestamps = true;

    protected $dates = ['logged_in_at'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
