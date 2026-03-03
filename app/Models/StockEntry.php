<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class StockEntry extends Model
{
    protected $fillable = ['product_id', 'supplier_id', 'quantity', 'delivery_reference'];
}