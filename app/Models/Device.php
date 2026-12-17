<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    use HasFactory;
    protected $table = "devices";
    protected $connection = "mysql";

    public function material_process(){
        return $this->hasMany(MaterialProcess::class, 'device_id', 'id')->where('status', 0);
    }

    public function material_process_details(){
        return $this->hasMany(MaterialProcess::class, 'device_id', 'id')->whereIn('step', [1,3,4,6])->where('status', 0);
    }
}
