<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function product(Request $request)
    {
        return Inertia::render('Frontend/Products');
    }

    public function products(Request $request)
    {
        return Inertia::render('Backend/product/list');
    }
}
