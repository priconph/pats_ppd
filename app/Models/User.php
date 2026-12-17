<?php

namespace App\Models;

use App\Models\UserLevel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;


class User extends Authenticatable // Authenticatable this will allow the use of Auth::user()
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'firstname', 'lastname', 'username', 'email', 'employee_id',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
    ];


    protected $table = "users";
    protected $connection = "mysql";

    public function user_level(){
        return $this->hasOne(UserLevel::class, 'id', 'user_level_id');
    }
}
