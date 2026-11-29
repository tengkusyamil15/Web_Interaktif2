<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoryProduct extends Model
{
    use HasFactory;

    // Inisialisasi nama tabel pada database
    protected $table = 'category_product';

    // Inisialisasi primary key tabel
    protected $primaryKey = 'id_category';

    // Kolom yang tidak boleh diisi secara massal (mass assignment)
    protected $fillable = [
        'category_name',
        'description',
    ];
}
