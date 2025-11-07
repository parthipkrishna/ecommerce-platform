<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    //

    // app/Models/Product.php

protected $fillable = [
    'name',
    'description',
    'price',
    'stock_quantity',
];

}
