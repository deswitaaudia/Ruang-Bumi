<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class RuangBumiController extends Controller
{
    public function home(): View { return view('pages.home'); }
    public function guide(): View { return view('pages.guide'); }
    public function habits(): View { return view('pages.habits'); }
    public function quiz(): View { return view('pages.quiz'); }
}
