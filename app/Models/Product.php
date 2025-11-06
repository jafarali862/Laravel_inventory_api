<?php
namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Product extends Model
{
use SoftDeletes;


protected $fillable = ['sku','name','description','base_price'];


public function stock()
{
return $this->hasMany(Stock::class);
}


public function warehouses()
{
return $this->belongsToMany(Warehouse::class, 'stock')
->withPivot(['quantity','expires_at','id','created_at','updated_at','deleted_at'])
->using(\App\Models\StockPivot::class);
}
}