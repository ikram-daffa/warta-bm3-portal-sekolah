<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class SystemGuideController extends Controller
{
    public function __invoke(): View
    {
        return view('guide.index');
    }
}
