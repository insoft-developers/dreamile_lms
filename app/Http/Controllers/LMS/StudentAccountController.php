<?php

namespace App\Http\Controllers\LMS;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\StudentAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class StudentAccountController extends Controller
{
    private function authorizeLmsAdmin(): void
    {
        abort_unless(
            Auth::guard('web')->check()
                && (int) Auth::guard('web')->user()->is_lms_admin === 1,
            403,
            'Anda tidak memiliki akses Admin LMS.'
        );
    }

    public function index()
    {
        $view = 'student-acount';
        $this->authorizeLmsAdmin();

        $totalCustomers = Customer::where('status', 'deal')->count();

        $totalAccounts = StudentAccount::whereHas('customer', function ($query) {
            $query->where('status', 'deal');
        })->count();

        $activeAccounts = StudentAccount::where('is_active', true)
            ->whereHas('customer', function ($query) {
                $query->where('status', 'deal');
            })
            ->count();

        $students = Customer::query()
            ->leftJoin('dc_student_accounts as accounts', 'customers.id', '=', 'accounts.customer_id')
            ->where('customers.status', 'deal')
            ->select(
                'customers.id',
                'customers.fullname',
                'customers.email',
                'customers.phone_number',
                'customers.school_from',
                'customers.class',
                'customers.major',
                'accounts.id as account_id',
                'accounts.email as login_email',
                'accounts.is_active as account_active',
                'accounts.last_login_at'
            )
            ->orderBy('customers.fullname')
            ->paginate(20);

        return view('lms.mahasiswa.index', compact(
            'students',
            'totalCustomers',
            'totalAccounts',
            'activeAccounts',
            'view'
        ));
    }

    public function store(Request $request)
    {
        $this->authorizeLmsAdmin();

        $validated = $request->validate([
            'customer_id' => [
                'required',
                'integer',
                Rule::exists('customers', 'id')->where('status', 'deal'),
                Rule::unique('dc_student_accounts', 'customer_id'),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:dc_student_accounts,email',
            ],
            'password' => 'required|string|min:8|confirmed',
        ], [
            'customer_id.unique' => 'Mahasiswa ini sudah memiliki akun LMS.',
            'customer_id.exists' => 'Data mahasiswa tidak ditemukan atau statusnya bukan deal.',
            'email.unique' => 'Email login sudah digunakan.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        StudentAccount::create([
            'customer_id' => $validated['customer_id'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'is_active' => true,
        ]);

        return redirect()
            ->route('lms.admin.mahasiswa.index')
            ->with('success', 'Akun mahasiswa berhasil dibuat.');
    }

    public function updateEmail(Request $request, StudentAccount $account)
    {
        $this->authorizeLmsAdmin();

        $validated = $request->validate([
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('dc_student_accounts', 'email')
                    ->ignore($account->id),
            ],
        ]);

        $account->update([
            'email' => $validated['email'],
        ]);

        return back()->with('success', 'Email login berhasil diperbarui.');
    }

    public function toggle(StudentAccount $account)
    {
        $this->authorizeLmsAdmin();

        $account->update([
            'is_active' => !$account->is_active,
        ]);

        return back()->with(
            'success',
            $account->is_active
                ? 'Akun mahasiswa berhasil diaktifkan.'
                : 'Akun mahasiswa berhasil dinonaktifkan.'
        );
    }

    public function resetPassword(Request $request, StudentAccount $account)
    {
        $this->authorizeLmsAdmin();

        $validated = $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $account->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Password mahasiswa berhasil direset.');
    }
}
