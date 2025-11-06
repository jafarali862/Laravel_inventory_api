<?php
namespace App\Http\Requests;


use Illuminate\Foundation\Http\FormRequest;


class StoreStockRequest extends FormRequest
{
public function authorize()
{
return true; // authenticated via middleware
}


public function rules()
{
return [
'product_id' => 'required|exists:products,id',
'warehouse_id' => 'required|exists:warehouses,id',
'quantity' => 'required|integer|min:0',
'expires_at' => 'nullable|date',
];
}
}