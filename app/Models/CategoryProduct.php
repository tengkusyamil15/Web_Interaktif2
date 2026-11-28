<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoryProduct extends Model
{
    //inisialisasi tabel catogory_products
    protected $table = 'category_products';

    protected $primaryKey = 'id_category';

    protected $guarded = ['id_category'];
}
