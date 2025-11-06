<?php
namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Warehouse extends Model
{
use SoftDeletes;


protected $fillable = ['name','latitude','longitude','address'];


public function stock()
{
return $this->hasMany(Stock::class);
}


public function products()
{
return $this->belongsToMany(Product::class, 'stock')
->withPivot(['quantity','expires_at','id','created_at','updated_at','deleted_at'])
->using(\App\Models\StockPivot::class);
}
}