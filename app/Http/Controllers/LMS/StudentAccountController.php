<?php

namespace App\Http\Controllers\LMS;

use App\Exports\MahasiswaExport;
use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\DcAssignmentAttempt;
use App\Models\DcExamAttempt;
use App\Models\StudentAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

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


    public function index(Request $request)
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
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim($request->search);

                $query->where(function ($q) use ($search) {
                    $q->where('customers.fullname', 'like', "%{$search}%")
                        ->orWhere('customers.email', 'like', "%{$search}%")
                        ->orWhere('customers.phone_number', 'like', "%{$search}%")
                        ->orWhere('customers.school_from', 'like', "%{$search}%")
                        ->orWhere('accounts.email', 'like', "%{$search}%");
                });
            })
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
            ->paginate(20)
            ->withQueryString();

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

    public function show(StudentAccount $account)
    {
        $view = 'admin-mahasiswa-detail';
        $this->authorizeLmsAdmin();

        $account->load([
            'customer',
            'publicProfile',
            'profileEducations',
            'profileExperiences',
            'profileSkills',
            'profileCertificates',
            'profileAchievements',
            'enrollments',
        ]);

        return view('lms.mahasiswa.detail-admin', compact('account', 'view'));
    }

    public function publicProfile(StudentAccount $account)
    {
        $this->authorizeLmsAdmin();

        $profile = $account->publicProfile;

        abort_unless(
            $profile && $profile->is_published,
            404,
            'Profil publik mahasiswa belum dipublikasikan.'
        );

        return redirect()->route('lms.public-profile', [
            'slug' => $profile->slug,
        ]);
    }

    public function downloadGrades(StudentAccount $account)
    {
        $this->authorizeLmsAdmin();

        $assignmentAttempts = DcAssignmentAttempt::query()
            ->with([
                'assignment.kelas:id,name,code',
                'assignment.teacher:id,name',
            ])
            ->where('customer_id', $account->customer_id)
            ->where('status', 'graded')
            ->whereNotNull('graded_at')
            ->orderByDesc('graded_at')
            ->get();

        $examAttempts = DcExamAttempt::query()
            ->with([
                'exam.kelas:id,name,code',
                'exam.teacher:id,name',
            ])
            ->where('customer_id', $account->customer_id)
            ->where('status', 'submitted')
            ->whereNotNull('finished_at')
            ->whereHas('exam', function ($query) {
                $query->where('show_result', 1)
                    ->where('is_published', 1);
            })
            ->orderByDesc('finished_at')
            ->get();

        $assignmentStats = [
            'count' => $assignmentAttempts->count(),
            'average' => $assignmentAttempts->avg('total_score'),
        ];

        $examStats = [
            'count' => $examAttempts->count(),
            'average' => $examAttempts->avg('total_score'),
        ];

        $pdf = Pdf::loadView('lms.mahasiswa.nilai-pdf', compact(
            'account',
            'assignmentAttempts',
            'examAttempts',
            'assignmentStats',
            'examStats'
        ));

        $pdf->setPaper('a4', 'portrait');

        return $pdf->stream(
            'Rekap-Nilai-' . str_replace(' ', '-', $account->display_name) . '.pdf'
        );
    }




    public function downloadDetailPdf(StudentAccount $account)
    {
        $this->authorizeLmsAdmin();

        $account->load([
            'customer',
            'publicProfile',
            'profileEducations',
            'profileExperiences',
            'profileSkills',
            'profileCertificates',
            'profileAchievements',
        ]);

        $pdf = Pdf::loadView(
            'lms.mahasiswa.detail-pdf',
            compact('account')
        );

        $pdf->setPaper('a4', 'portrait');

        // Render dokumen terlebih dahulu
        $pdf->render();

        // Tambahkan nomor halaman menggunakan canvas DomPDF
        $canvas = $pdf->getCanvas();
        $fontMetrics = $pdf->getFontMetrics();

        $font = $fontMetrics->getFont('Helvetica', 'normal');

        $canvas->page_text(
            480,
            820,
            "Halaman {PAGE_NUM} dari {PAGE_COUNT}",
            $font,
            8,
            [0.45, 0.49, 0.56]
        );

        $filename = 'Profil-Mahasiswa-' .
            str_replace(' ', '-', $account->display_name) . '.pdf';

        return $pdf->stream($filename);
    }



    public function exportExcel(Request $request)
    {
        $this->authorizeLmsAdmin();

        $search = $request->query('search');

        return Excel::download(
            new MahasiswaExport($search),
            'daftar-mahasiswa-' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    public function exportPdf(Request $request)
    {
        $this->authorizeLmsAdmin();

        $search = trim($request->query('search', ''));

        $students = Customer::query()
            ->leftJoin(
                'dc_student_accounts as accounts',
                'customers.id',
                '=',
                'accounts.customer_id'
            )
            ->where('customers.status', 'deal')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('customers.fullname', 'like', "%{$search}%")
                        ->orWhere('customers.email', 'like', "%{$search}%")
                        ->orWhere('customers.phone_number', 'like', "%{$search}%")
                        ->orWhere('customers.school_from', 'like', "%{$search}%")
                        ->orWhere('accounts.email', 'like', "%{$search}%");
                });
            })
            ->select(
                'customers.fullname',
                'customers.email',
                'customers.phone_number',
                'customers.school_from',
                'customers.class',
                'customers.major',
                'accounts.email as login_email',
                'accounts.is_active as account_active'
            )
            ->orderBy('customers.fullname')
            ->get();

        $pdf = Pdf::loadView('lms.mahasiswa.export-pdf', compact(
            'students',
            'search'
        ))->setPaper('a4', 'landscape');

        return $pdf->stream(
            'daftar-mahasiswa-' . now()->format('Y-m-d') . '.pdf'
        );
    }
}
