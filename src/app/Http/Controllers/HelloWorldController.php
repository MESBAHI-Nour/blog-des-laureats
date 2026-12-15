<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class HelloWorldController extends Controller
{
    public function index(): View
    {
        return view('hello', [
            'phpVersion' => PHP_VERSION,
            'laravelVersion' => app()->version(),
        ]);
    }
}
