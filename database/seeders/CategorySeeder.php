<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('category_product')->insert([[
            'id_category'=>'1',
            'category_name'=>'Makanan US',
            'description'=>'Berisikan list makanan sedap khas Amerika',
            'created_at'=>now()
            ],[
                'id_category'=>'2',
                'category_name'=>'Makanan Korea',
                'description'=>'Berisikan list makanan sedap khas Korea',
                'created_at'=>now()
            ],[
                'id_category'=>'3',
                'category_name'=>'Makanan Jepang',
                'description'=>'Berisikan list makanan sedap khas Jepang',
                'created_at'=>now()
            ]
        ]);
    }
}

