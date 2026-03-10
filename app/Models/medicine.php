<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class medicine extends Model
{
    protected $fillable = ['medicine_name'];

    public function purchases(){

        return $this->hasMany(purchase_med::class,'medicine_id','id');

    }
    
}
