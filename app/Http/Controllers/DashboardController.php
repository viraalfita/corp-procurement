<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $defaultFrom = now()->startOfMonth()->subMonths(5)->toDateString();
        $defaultTo   = now()->endOfMonth()->toDateString();

        return view('dashboard', [
            'default_from' => $defaultFrom,
            'default_to'   => $defaultTo,
        ]);
    }
}
