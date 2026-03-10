<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class purchase_med extends Model
{
    protected $fillable = ['medicine_id','supplier_id','billdate','batch_no','expiry_date','type','quantity','price_per_unit','total_price','bill_path','month','year'];

    public function medicine(){

        return $this->belongsTo(medicine::class,'medicine_id');
    }

    public function supplier(){

        return $this->belongsTo(supplier::class,'supplier_id','id');

    }

     



    }
