<?php
namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Stock extends Model
{
use SoftDeletes;


protected $table = 'stock';


protected $fillable = ['product_id','warehouse_id','quantity','expires_at'];


protected $dates = ['expires_at'];


public function product()
{
return $this->belongsTo(Product::class);
}


public function warehouse()
{
return $this->belongsTo(Warehouse::class);
}
}