<?php

namespace App\Http\Controllers\MHS;

use App\Http\Controllers\Controller;
use App\Models\CourseOrder;
use Illuminate\Http\Request;

class PurchaseHistoryController extends Controller
{
    public function index(Request $request)
    {
        $account = auth('student')->user();

        $orders = CourseOrder::with([
                'course',
                'payments' => function ($query) {
                    $query->latest();
                },
            ])
            ->where('student_account_id', $account->id)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('lms.frontend.purchase_history', compact('orders'));
    }
}
