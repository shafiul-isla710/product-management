<?php

namespace App\Http\Controllers\Backend;

use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ProductController extends Controller
{
    public function products(Request $request)
    {
        return Inertia::render('Backend/product/list');
    }

    public function create(Request $request)
    {
        return Inertia::render('Backend/product/form');
    }
}
