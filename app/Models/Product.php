<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
  //

  protected $fillable = [
    'name',
    'sku',
    'barcode',
    'description',
    'image',
    'base_price',
    'discounted_price',
    'qty',
    'category',
    'status'
  ];

  // products belongs to user
  // public function user()
  // {
  //   return $this->belongsTo(User::class);
  // }
}
