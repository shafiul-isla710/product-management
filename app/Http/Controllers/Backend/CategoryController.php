<?php

namespace App\Http\Controllers\Backend;

use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CategoryController extends Controller
{
    public function categories(Request $request)
    {
        return Inertia::render('Backend/category/list');
    }

    public function create(Request $request)
    {
        return Inertia::render('Backend/category/form');
    }
}
