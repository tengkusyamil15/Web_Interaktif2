<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SapaController extends Controller
{
    public function index()
    {
        $name = 'Tengku';
        return view('pages.sapa', [
            'name' => $name
        ]);
    }
}
