<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $storeName = 'أشرف ستور';
        return view('pages.home', compact('storeName'));
    }

    public function about()
    {
        return view('pages.about', [
            'storeName' => 'أشرف ستور',
            'foundedYear' => 2026,
        ]);
    }

    public function contact()
    {
        $email = 'arabbo@smail.ucas.edu.ps';
        $phone = '0595423552';
        return view('pages.contact', compact('email', 'phone'));
    }
}
