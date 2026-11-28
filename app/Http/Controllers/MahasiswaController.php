<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class MahasiswaController extends Controller
{
    public function index(): View
    {
        return view('pages.mahasiswa', [
            'mahasiswa' => [
                'Andi Pratama',
                'Budi Santoso',
                'Citra Lestari',
            ],
        ]);
    }
}