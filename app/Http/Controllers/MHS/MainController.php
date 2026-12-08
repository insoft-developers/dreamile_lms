<?php

namespace App\Http\Controllers\MHS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MainController extends Controller
{
    public function index()
    {
        return view('lms.frontend.master');
    }
}
