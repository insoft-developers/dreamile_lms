<?php

namespace App\Http\Controllers\LMS;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TeacherStudentController extends Controller
{
    public function index(Request $request)
    {
        $teacherId = Auth::guard('teacher')->id();

        // Ambil kelas yang diampu dosen
        $kelas = DB::table('dc_classes')
            ->where('teacher_id', $teacherId)
            ->orderBy('name')
            ->get();

        $classIds = $kelas->pluck('id');

        // Ambil mahasiswa dari seluruh kelas dosen
        $mahasiswa = Customer::query()
            ->select([
                'customers.id',
                'customers.fullname',
                'customers.email',
                'customers.phone_number',
                'customers.photo',
                'customers.gender',
                'customers.school_from',
                'customers.major',
            ])
            ->whereHas('lmsClasses', function ($query) use ($classIds) {
                $query->whereIn('class_id', $classIds)
                    ->where('status', 'active');
            })
            ->withCount([
                'lmsClasses as total_kelas' => function ($query) use ($classIds) {
                    $query->whereIn('class_id', $classIds)
                        ->where('status', 'active');
                }
            ])
            ->when($request->filled('class_id'), function ($query) use ($request, $classIds) {
                $classId = $request->class_id;

                if ($classIds->contains((int) $classId)) {
                    $query->whereHas('lmsClasses', function ($q) use ($classId) {
                        $q->where('class_id', $classId)
                            ->where('status', 'active');
                    });
                }
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('fullname', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone_number', 'like', "%{$search}%");
                });
            })
            ->orderBy('fullname')
            ->paginate(15)
            ->withQueryString();

        $totalMahasiswa = Customer::query()
            ->whereHas('lmsClasses', function ($query) use ($classIds) {
                $query->whereIn('class_id', $classIds)
                    ->where('status', 'active');
            })
            ->count();

        $view = 'dosen.mahasiswa';

        return view('lms.dosen.mahasiswa.index', compact(
            'view',
            'kelas',
            'mahasiswa',
            'totalMahasiswa'
        ));
    }


    public function show($customerId)
    {
        $teacherId = Auth::guard('teacher')->id();

        // Pastikan mahasiswa terdaftar di kelas dosen
        $mahasiswa = Customer::whereHas('lmsClasses', function ($query) use ($teacherId) {
            $query->where('status', 'active')
                ->whereHas('kelas', function ($kelasQuery) use ($teacherId) {
                    $kelasQuery->where('teacher_id', $teacherId);
                });
        })
            ->findOrFail($customerId);




        // Ambil seluruh kelas mahasiswa yang diampu dosen ini
        $kelasMahasiswa = DB::table('dc_class_students')
            ->join('dc_classes', 'dc_classes.id', '=', 'dc_class_students.class_id')
            ->where('dc_classes.teacher_id', $teacherId)
            ->where('dc_class_students.customer_id', $customerId)
            ->where('dc_class_students.status', 'active')
            ->select(
                'dc_classes.id',
                'dc_classes.code',
                'dc_classes.name',
                'dc_classes.semester',
                'dc_classes.academic_year',
                'dc_class_students.enrolled_at'
            )
            ->get();

        $riwayatTugas = DB::table('dc_assignment_attempts')
            ->join('dc_assignments', 'dc_assignments.id', '=', 'dc_assignment_attempts.assignment_id')
            ->join('dc_classes', 'dc_classes.id', '=', 'dc_assignments.class_id')
            ->where('dc_assignment_attempts.customer_id', $customerId)
            ->where('dc_assignments.teacher_id', $teacherId)
            ->select(
                'dc_assignment_attempts.id',
                'dc_assignment_attempts.attempt_number',
                'dc_assignment_attempts.status',
                'dc_assignment_attempts.started_at',
                'dc_assignment_attempts.submitted_at',
                'dc_assignment_attempts.is_late',
                'dc_assignment_attempts.total_score',
                'dc_assignment_attempts.teacher_feedback',
                'dc_assignment_attempts.graded_at',
                'dc_assignments.title',
                'dc_assignments.max_score',
                'dc_assignments.deadline_at',
                'dc_classes.name as class_name'
            )
            ->orderByDesc('dc_assignment_attempts.created_at')
            ->get();


        $riwayatUjian = DB::table('dc_exam_attempts')
            ->join('dc_exams', 'dc_exams.id', '=', 'dc_exam_attempts.exam_id')
            ->join('dc_classes', 'dc_classes.id', '=', 'dc_exams.class_id')
            ->where('dc_exam_attempts.customer_id', $customerId)
            ->where('dc_exams.teacher_id', $teacherId)
            ->select(
                'dc_exam_attempts.id',
                'dc_exam_attempts.attempt_number',
                'dc_exam_attempts.status',
                'dc_exam_attempts.started_at',
                'dc_exam_attempts.expires_at',
                'dc_exam_attempts.finished_at',
                'dc_exam_attempts.total_score',
                'dc_exams.title',
                'dc_exams.max_score',
                'dc_exams.passing_score',
                'dc_classes.name as class_name'
            )
            ->orderByDesc('dc_exam_attempts.created_at')
            ->get();



        // Ambil ID akun LMS milik mahasiswa
        $studentAccountIds = DB::table('dc_student_accounts')
            ->where('customer_id', $customerId)
            ->pluck('id');

        // RIWAYAT KURSUS
        $riwayatKursus = DB::table('course_enrollments')
            ->leftJoin('courses', 'courses.id', '=', 'course_enrollments.course_id')
            ->leftJoin(
                'dc_course_certificates',
                'dc_course_certificates.enrollment_id',
                '=',
                'course_enrollments.id'
            )
            ->where(function ($query) use ($customerId, $studentAccountIds) {
                $query->where('course_enrollments.customer_id', $customerId);

                if ($studentAccountIds->isNotEmpty()) {
                    $query->orWhereIn(
                        'course_enrollments.student_account_id',
                        $studentAccountIds
                    );
                }
            })
            ->select(
                'course_enrollments.id',
                'course_enrollments.course_id',
                'course_enrollments.amount',
                'course_enrollments.status',
                'course_enrollments.paid_at',
                'course_enrollments.expires_at',
                'course_enrollments.created_at',
                'courses.title as course_title',
                'dc_course_certificates.certificate_number',
                'dc_course_certificates.issued_at'
            )
            ->orderByDesc('course_enrollments.created_at')
            ->get();

        // RIWAYAT PEMBELIAN KURSUS
        $paymentSummary = DB::table('course_order_payments')
            ->select(
                'course_order_id',
                DB::raw('COUNT(*) as total_payment'),
                DB::raw("
            SUM(
                CASE WHEN status = 'approved'
                THEN amount ELSE 0 END
            ) as approved_amount
        "),
                DB::raw("
            SUM(
                CASE WHEN status = 'waiting_verification'
                THEN 1 ELSE 0 END
            ) as waiting_payment
        ")
            )
            ->groupBy('course_order_id');

        $riwayatPembelian = DB::table('course_orders')
            ->join(
                'courses',
                'courses.id',
                '=',
                'course_orders.course_id'
            )
            ->leftJoinSub(
                $paymentSummary,
                'payment_summary',
                function ($join) {
                    $join->on(
                        'payment_summary.course_order_id',
                        '=',
                        'course_orders.id'
                    );
                }
            )
            ->whereIn(
                'course_orders.student_account_id',
                $studentAccountIds
            )
            ->select(
                'course_orders.id',
                'course_orders.order_number',
                'course_orders.course_price',
                'course_orders.discount_amount',
                'course_orders.total_amount',
                'course_orders.status',
                'course_orders.paid_at',
                'course_orders.created_at',
                'courses.title as course_title',
                'payment_summary.total_payment',
                'payment_summary.approved_amount',
                'payment_summary.waiting_payment'
            )
            ->orderByDesc('course_orders.created_at')
            ->get();


        $view = 'dosen.mahasiswa';

        return view('lms.dosen.mahasiswa.detail', compact(
            'view',
            'mahasiswa',
            'kelasMahasiswa',
            'riwayatTugas',
            'riwayatUjian',
            'riwayatKursus',
            'riwayatPembelian'
        ));
    }


    public function detailUjian($attemptId)
    {
        $teacherId = Auth::guard('teacher')->id();

        // Ambil data percobaan ujian
        $attempt = DB::table('dc_exam_attempts')
            ->join('dc_exams', 'dc_exams.id', '=', 'dc_exam_attempts.exam_id')
            ->join('dc_classes', 'dc_classes.id', '=', 'dc_exams.class_id')
            ->join('customers', 'customers.id', '=', 'dc_exam_attempts.customer_id')
            ->where('dc_exam_attempts.id', $attemptId)
            ->where('dc_exams.teacher_id', $teacherId)
            ->where('dc_classes.teacher_id', $teacherId)
            ->select(
                'dc_exam_attempts.*',
                'dc_exams.title as exam_title',
                'dc_exams.max_score',
                'dc_exams.passing_score',
                'dc_classes.name as class_name',
                'customers.id as customer_id',
                'customers.fullname'
            )
            ->first();

        abort_if(!$attempt, 404);

        // Ambil urutan soal sesuai percobaan mahasiswa
        $questionOrder = json_decode($attempt->question_order, true) ?? [];

        // Ambil soal dan jawaban mahasiswa
        $soal = DB::table('dc_exam_questions')
            ->leftJoin('dc_exam_answers', function ($join) use ($attempt) {
                $join->on(
                    'dc_exam_answers.question_id',
                    '=',
                    'dc_exam_questions.id'
                )->where(
                    'dc_exam_answers.attempt_id',
                    '=',
                    $attempt->id
                );
            })
            ->where('dc_exam_questions.exam_id', $attempt->exam_id)
            ->whereIn('dc_exam_questions.id', $questionOrder)
            ->select(
                'dc_exam_questions.*',
                'dc_exam_answers.answer_text',
                'dc_exam_answers.answer_image',
                'dc_exam_answers.score',
                'dc_exam_answers.teacher_feedback',
                'dc_exam_answers.submitted_at as answer_submitted_at'
            )
            ->get()
            ->keyBy('id');

        // Susun kembali soal sesuai urutan saat ujian berlangsung
        $soalTerurut = collect();

        foreach ($questionOrder as $questionId) {
            if (isset($soal[$questionId])) {
                $item = $soal[$questionId];

                $item->options = $item->options
                    ? json_decode($item->options, true)
                    : [];

                $item->option_images = $item->option_images
                    ? json_decode($item->option_images, true)
                    : [];

                $soalTerurut->push($item);
            }
        }

        $soal = $soalTerurut;

        $view = 'dosen.mahasiswa';

        return view('lms.dosen.mahasiswa.detail-ujian', compact(
            'view',
            'attempt',
            'soal'
        ));
    }

    public function detailTugas($attemptId)
    {
        $teacherId = Auth::guard('teacher')->id();

        $attempt = DB::table('dc_assignment_attempts')
            ->join('dc_assignments', 'dc_assignments.id', '=', 'dc_assignment_attempts.assignment_id')
            ->join('dc_classes', 'dc_classes.id', '=', 'dc_assignments.class_id')
            ->join('customers', 'customers.id', '=', 'dc_assignment_attempts.customer_id')
            ->where('dc_assignment_attempts.id', $attemptId)
            ->where('dc_assignments.teacher_id', $teacherId)
            ->where('dc_classes.teacher_id', $teacherId)
            ->select(
                'dc_assignment_attempts.*',
                'dc_assignments.title as assignment_title',
                'dc_assignments.max_score',
                'dc_assignments.deadline_at',
                'dc_classes.name as class_name',
                'customers.id as customer_id',
                'customers.fullname'
            )
            ->first();

        abort_if(!$attempt, 404);

        $soal = DB::table('dc_assignment_questions')
            ->leftJoin('dc_assignment_answers', function ($join) use ($attempt) {
                $join->on(
                    'dc_assignment_answers.question_id',
                    '=',
                    'dc_assignment_questions.id'
                )->where(
                    'dc_assignment_answers.attempt_id',
                    '=',
                    $attempt->id
                );
            })
            ->where('dc_assignment_questions.assignment_id', $attempt->assignment_id)
            ->select(
                'dc_assignment_questions.*',
                'dc_assignment_answers.answer_text',
                'dc_assignment_answers.answer_image',
                'dc_assignment_answers.score',
                'dc_assignment_answers.teacher_feedback',
                'dc_assignment_answers.submitted_at as answer_submitted_at'
            )
            ->orderBy('dc_assignment_questions.sort_order')
            ->get();

        foreach ($soal as $item) {
            $item->options = $item->options
                ? json_decode($item->options, true)
                : [];

            $item->option_images = $item->option_images
                ? json_decode($item->option_images, true)
                : [];
        }

        $view = 'dosen.mahasiswa';

        return view('lms.dosen.mahasiswa.detail-tugas', compact(
            'view',
            'attempt',
            'soal'
        ));
    }


    public function raport($customerId)
    {
        $teacherId = Auth::guard('teacher')->id();

        // Ambil kelas yang diajar dosen
        $classIds = DB::table('dc_classes')
            ->where('teacher_id', $teacherId)
            ->pluck('id');

        // Pastikan mahasiswa terdaftar aktif di salah satu kelas dosen
        $mahasiswa = Customer::whereHas('lmsClasses', function ($query) use ($classIds) {
            $query->whereIn('class_id', $classIds)
                ->where('status', 'active');
        })->findOrFail($customerId);

        // Daftar kelas mahasiswa pada dosen ini
        $kelasMahasiswa = DB::table('dc_class_students')
            ->join('dc_classes', 'dc_classes.id', '=', 'dc_class_students.class_id')
            ->where('dc_classes.teacher_id', $teacherId)
            ->where('dc_class_students.customer_id', $customerId)
            ->where('dc_class_students.status', 'active')
            ->select(
                'dc_classes.code',
                'dc_classes.name',
                'dc_classes.semester',
                'dc_classes.academic_year',
                'dc_class_students.enrolled_at'
            )
            ->orderBy('dc_classes.name')
            ->get();

        // Riwayat tugas
        $riwayatTugas = DB::table('dc_assignment_attempts')
            ->join('dc_assignments', 'dc_assignments.id', '=', 'dc_assignment_attempts.assignment_id')
            ->join('dc_classes', 'dc_classes.id', '=', 'dc_assignments.class_id')
            ->where('dc_assignment_attempts.customer_id', $customerId)
            ->where('dc_assignments.teacher_id', $teacherId)
            ->whereIn('dc_assignments.class_id', $classIds)
            ->select(
                'dc_assignment_attempts.id',
                'dc_assignment_attempts.attempt_number',
                'dc_assignment_attempts.status',
                'dc_assignment_attempts.submitted_at',
                'dc_assignment_attempts.total_score',
                'dc_assignment_attempts.graded_at',
                'dc_assignments.title',
                'dc_assignments.max_score',
                'dc_classes.name as class_name'
            )
            ->orderBy('dc_classes.name')
            ->orderBy('dc_assignments.title')
            ->get();

        // Riwayat ujian
        $riwayatUjian = DB::table('dc_exam_attempts')
            ->join('dc_exams', 'dc_exams.id', '=', 'dc_exam_attempts.exam_id')
            ->join('dc_classes', 'dc_classes.id', '=', 'dc_exams.class_id')
            ->where('dc_exam_attempts.customer_id', $customerId)
            ->where('dc_exams.teacher_id', $teacherId)
            ->whereIn('dc_exams.class_id', $classIds)
            ->select(
                'dc_exam_attempts.id',
                'dc_exam_attempts.attempt_number',
                'dc_exam_attempts.status',
                'dc_exam_attempts.finished_at',
                'dc_exam_attempts.total_score',
                'dc_exams.title',
                'dc_exams.max_score',
                'dc_exams.passing_score',
                'dc_classes.name as class_name'
            )
            ->orderBy('dc_classes.name')
            ->orderBy('dc_exams.title')
            ->get();

        // Akun LMS mahasiswa
        $studentAccountIds = DB::table('dc_student_accounts')
            ->where('customer_id', $customerId)
            ->pluck('id');

        // Riwayat kursus dan sertifikat
        $riwayatKursus = DB::table('course_enrollments')
            ->leftJoin('courses', 'courses.id', '=', 'course_enrollments.course_id')
            ->leftJoin(
                'dc_course_certificates',
                'dc_course_certificates.enrollment_id',
                '=',
                'course_enrollments.id'
            )
            ->whereIn(
                'course_enrollments.student_account_id',
                $studentAccountIds
            )
            ->select(
                'course_enrollments.id',
                'course_enrollments.status',
                'course_enrollments.paid_at',
                'course_enrollments.expires_at',
                'courses.title as course_title',
                'dc_course_certificates.certificate_number',
                'dc_course_certificates.issued_at'
            )
            ->orderByDesc('course_enrollments.created_at')
            ->get();

        $view = 'dosen.mahasiswa';

        return view('lms.dosen.mahasiswa.raport', compact(
            'view',
            'mahasiswa',
            'kelasMahasiswa',
            'riwayatTugas',
            'riwayatUjian',
            'riwayatKursus'
        ));
    }
}
