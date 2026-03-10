<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class supplier extends Model
{

    protected $fillable = ['supplier_name','phone','address'];

    public function purchase(){

        return $this->hasMany(purchase_med::class,'supplier_id','id');

    }

}
