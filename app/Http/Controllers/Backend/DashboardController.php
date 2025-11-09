<?php

namespace App\Http\Controllers\Backend;

use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function dashboard(Request $request)
    {
        return Inertia::render('Backend/dashboard');
    }
    public function orders(Request $request)
    {
        return Inertia::render('Backend/order/list');
    }
}
