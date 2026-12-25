<?php

namespace App\Http\Controllers\LMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class GeneralAccountController extends Controller
{
    public function index(Request $request)
    {
        $student = $request->user('student');

        abort_unless($student && $student->account_type === 'general', 403);

        return view('lms.frontend.account.dashboard', compact('student'));
    }
}
