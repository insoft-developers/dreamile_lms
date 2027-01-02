<?php

use App\Http\Controllers\CRM\AdministrativeController;
use App\Http\Controllers\CRM\AgentPerformReportController;
use App\Http\Controllers\CRM\BranchController;
use App\Http\Controllers\CRM\BroadcastController;
use App\Http\Controllers\CRM\BroadcastDetailController;
use App\Http\Controllers\CRM\BroadcastReportController;
use App\Http\Controllers\CRM\ChatAccessController;
use App\Http\Controllers\CRM\ChatController;
use App\Http\Controllers\CRM\ChatHistoryDetailController;
use App\Http\Controllers\CRM\ChatReportController;
use App\Http\Controllers\CRM\CompanyController;
use App\Http\Controllers\CRM\ContactGroupController;
use App\Http\Controllers\CRM\CustomerController;
use App\Http\Controllers\CRM\DashboardController;
use App\Http\Controllers\CRM\EventController;
use App\Http\Controllers\CRM\FirstResponseTimeController;
use App\Http\Controllers\CRM\FollowupReportController;
use App\Http\Controllers\CRM\GroupManageController;
use App\Http\Controllers\CRM\LeadController;
use App\Http\Controllers\CRM\LeadSourceController;
use App\Http\Controllers\CRM\LevelController;
use App\Http\Controllers\CRM\PartnershipController;
use App\Http\Controllers\CRM\PartnerTypeController;
use App\Http\Controllers\CRM\PaymentController;
use App\Http\Controllers\CRM\PositionController;
use App\Http\Controllers\CRM\PresentationController;
use App\Http\Controllers\CRM\ProfileController;
use App\Http\Controllers\CRM\ReportController;
use App\Http\Controllers\CRM\TemplateController;
use App\Http\Controllers\CRM\TemplateDetailController;
use App\Http\Controllers\CRM\UserController;
use App\Http\Controllers\CRM\VisitReportController;
use App\Http\Controllers\LMS\AdminAcademicMonitoringController;
use App\Http\Controllers\LMS\ClassController;
use App\Http\Controllers\LMS\ClassMaterialController;
use App\Http\Controllers\LMS\ClassScheduleController;
use App\Http\Controllers\LMS\ClassStudentController;
use App\Http\Controllers\LMS\CourseCategoryController;
use App\Http\Controllers\LMS\CourseController;
use App\Http\Controllers\LMS\CourseExamController;
use App\Http\Controllers\LMS\CourseOrderController;
use App\Http\Controllers\LMS\GeneralAccountController;
use App\Http\Controllers\LMS\NewsController;
use App\Http\Controllers\LMS\StudentAccountController;
use App\Http\Controllers\LMS\StudentAnnouncementController;
use App\Http\Controllers\LMS\StudentAssignmentController;
use App\Http\Controllers\LMS\StudentAuthController;
use App\Http\Controllers\LMS\StudentDashboardController;
use App\Http\Controllers\LMS\StudentExamController;
use App\Http\Controllers\LMS\StudentGradeController;
use App\Http\Controllers\LMS\StudentLandingPageController;
use App\Http\Controllers\LMS\StudentMaterialController;
use App\Http\Controllers\LMS\StudentOnlineMeetingController;
use App\Http\Controllers\LMS\StudentPasswordController;
use App\Http\Controllers\LMS\StudentProfileController;
use App\Http\Controllers\LMS\StudentScheduleController;
use App\Http\Controllers\LMS\TeacherAnnouncementController;
use App\Http\Controllers\LMS\TeacherAssignmentController;
use App\Http\Controllers\LMS\TeacherAssignmentQuestionController;
use App\Http\Controllers\LMS\TeacherAssignmentSubmissionController;
use App\Http\Controllers\LMS\TeacherClassController;
use App\Http\Controllers\LMS\TeacherController;


use App\Http\Controllers\LMS\TeacherCourseController;
use App\Http\Controllers\LMS\TeacherCourseSectionController;
use App\Http\Controllers\LMS\TeacherCourseLessonController;
use App\Http\Controllers\LMS\TeacherDashboardController;
use App\Http\Controllers\LMS\TeacherExamController;
use App\Http\Controllers\LMS\TeacherExamQuestionController;
use App\Http\Controllers\LMS\TeacherGradeController;
use App\Http\Controllers\LMS\TeacherMaterialController;
use App\Http\Controllers\LMS\TeacherOnlineMeetingController;
use App\Http\Controllers\LMS\TeacherPasswordController;
use App\Http\Controllers\LMS\TeacherProfileController;
use App\Http\Controllers\LMS\TeacherScheduleController;
use App\Http\Controllers\LMS\TeacherStudentController;
use App\Http\Controllers\MHS\CourseCertificateController;
use App\Http\Controllers\MHS\CourseCheckoutController;
use App\Http\Controllers\MHS\CourseStudentExamController;
use App\Http\Controllers\MHS\MainController;
use App\Http\Controllers\MHS\MyCourseController;
use App\Http\Controllers\MHS\PurchaseHistoryController;
use App\Http\Controllers\TestController;
use App\Models\ContactGroup;
use App\Models\LeadSource;
use App\Models\Position;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;
use Svg\Tag\Group;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::get('/profil/{slug}', [
    StudentLandingPageController::class,
    'publicProfile'
])->name('lms.public-profile');



Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/', [DashboardController::class, 'index']);


    Route::get('/teacher_table', [TeacherController::class, 'table'])
        ->name('teacher.table');

    Route::post('/teacher_activate', [TeacherController::class, 'activate'])
        ->name('teacher.activate');

    Route::resource('teacher', TeacherController::class)->except(['show']);

    /*
    |--------------------------------------------------------------------------
    | LMS - Admin Mahasiswa
    |--------------------------------------------------------------------------
    */

    Route::prefix('lms/admin')
        ->name('lms.admin.')
        ->group(function () {

            // Daftar mahasiswa dan akun LMS
            Route::get('/mahasiswa', [StudentAccountController::class, 'index'])
                ->name('mahasiswa.index');

            // Membuat akun mahasiswa
            Route::post('/mahasiswa/account', [StudentAccountController::class, 'store'])
                ->name('mahasiswa.store');

            // Mengubah email akun mahasiswa
            Route::put('/mahasiswa/account/{account}/email', [StudentAccountController::class, 'updateEmail'])
                ->name('mahasiswa.email');

            // Mengaktifkan / menonaktifkan akun
            Route::patch('/mahasiswa/account/{account}/toggle', [StudentAccountController::class, 'toggle'])
                ->name('mahasiswa.toggle');

            // Reset password mahasiswa
            Route::put('/mahasiswa/account/{account}/password', [StudentAccountController::class, 'resetPassword'])
                ->name('mahasiswa.password');

            // Detail mahasiswa
            Route::get('/mahasiswa/{account}/detail', [StudentAccountController::class, 'show'])
                ->name('mahasiswa.show');

            // Download PDF nilai mahasiswa
            Route::get('/mahasiswa/{account}/nilai/pdf', [StudentAccountController::class, 'downloadGrades'])
                ->name('mahasiswa.nilai.pdf');

            // Public profile mahasiswa
            Route::get('/mahasiswa/{account}/public-profile', [StudentAccountController::class, 'publicProfile'])
                ->name('mahasiswa.public-profile');

            Route::get(
                '/mahasiswa/{account}/detail/pdf',
                [StudentAccountController::class, 'downloadDetailPdf']
            )->name('mahasiswa.detail.pdf');


            Route::get('/mahasiswa/export/excel', [
                StudentAccountController::class,
                'exportExcel'
            ])->name('mahasiswa.export.excel');

            Route::get('/mahasiswa/export/pdf', [
                StudentAccountController::class,
                'exportPdf'
            ])->name('mahasiswa.export.pdf');




            Route::get('/kelas', [ClassController::class, 'index'])
                ->name('kelas.index');

            Route::post('/kelas', [ClassController::class, 'store'])
                ->name('kelas.store');

            Route::put('/kelas/{kelas}', [ClassController::class, 'update'])
                ->name('kelas.update');

            Route::patch('/kelas/{kelas}/toggle', [ClassController::class, 'toggle'])
                ->name('kelas.toggle');

            Route::delete('/kelas/{kelas}', [ClassController::class, 'destroy'])
                ->name('kelas.destroy');


            Route::get(
                '/kelas/{kelas}/materi',
                [ClassMaterialController::class, 'index']
            )->name('materi.index');

            Route::post(
                '/kelas/{kelas}/materi',
                [ClassMaterialController::class, 'store']
            )->name('materi.store');

            Route::put(
                '/kelas/{kelas}/materi/{materi}',
                [ClassMaterialController::class, 'update']
            )->name('materi.update');

            Route::patch(
                '/kelas/{kelas}/materi/{materi}/toggle',
                [ClassMaterialController::class, 'toggle']
            )->name('materi.toggle');

            Route::delete(
                '/kelas/{kelas}/materi/{materi}',
                [ClassMaterialController::class, 'destroy']
            )->name('materi.destroy');

            Route::get(
                '/kelas/{kelas}/peserta',
                [ClassStudentController::class, 'index']
            )->name('peserta.index');

            Route::post(
                '/kelas/{kelas}/peserta',
                [ClassStudentController::class, 'store']
            )->name('peserta.store');

            Route::delete(
                '/kelas/{kelas}/peserta/{peserta}',
                [ClassStudentController::class, 'destroy']
            )->name('peserta.destroy');

            Route::get('/jadwal', [ClassScheduleController::class, 'index'])
                ->name('jadwal.index');

            Route::post('/jadwal', [ClassScheduleController::class, 'store'])
                ->name('jadwal.store');

            Route::put('/jadwal/{jadwal}', [ClassScheduleController::class, 'update'])
                ->name('jadwal.update');

            Route::patch('/jadwal/{jadwal}/toggle', [ClassScheduleController::class, 'toggle'])
                ->name('jadwal.toggle');

            Route::delete('/jadwal/{jadwal}', [ClassScheduleController::class, 'destroy'])
                ->name('jadwal.destroy');


            // =====================================
            // COURSE CATEGORIES
            // =====================================

            Route::get('/course-categories', [CourseCategoryController::class, 'index'])
                ->name('course-categories.index');

            Route::post('/course-categories', [CourseCategoryController::class, 'store'])
                ->name('course-categories.store');

            Route::put('/course-categories/{courseCategory}', [CourseCategoryController::class, 'update'])
                ->name('course-categories.update');

            Route::patch('/course-categories/{courseCategory}/toggle', [CourseCategoryController::class, 'toggle'])
                ->name('course-categories.toggle');

            Route::delete('/course-categories/{courseCategory}', [CourseCategoryController::class, 'destroy'])
                ->name('course-categories.destroy');



            // =====================================
            // COURSES
            // =====================================

            Route::get('/courses', [CourseController::class, 'index'])
                ->name('courses.index');

            Route::get('/courses/create', [CourseController::class, 'create'])
                ->name('courses.create');

            Route::post('/courses', [CourseController::class, 'store'])
                ->name('courses.store');

            Route::put('/courses/{course}', [CourseController::class, 'update'])
                ->name('courses.update');

            Route::delete('/courses/{course}', [CourseController::class, 'destroy'])
                ->name('courses.destroy');

            Route::get('/news', [NewsController::class, 'index'])
                ->name('news.index');



            Route::post('/news', [NewsController::class, 'store'])
                ->name('news.store');

            Route::put('/news/{news}', [NewsController::class, 'update'])
                ->name('news.update');

            Route::delete('/news/{news}', [NewsController::class, 'destroy'])
                ->name('news.destroy');

            Route::post('/news/upload-image', [NewsController::class, 'uploadImage'])
                ->name('news.upload-image');


            // =====================================
            // TRANSAKSI KURSUS
            // =====================================

            Route::get('/pembelian', [CourseOrderController::class, 'index'])
                ->name('pembelian.index');

            Route::get('/pembelian/{order}', [CourseOrderController::class, 'show'])
                ->name('pembelian.show');

            Route::get('/verifikasi-pembayaran', [CourseOrderController::class, 'verification'])
                ->name('pembayaran.verification');

            Route::post('/pembayaran/{payment}/approve', [CourseOrderController::class, 'approve'])
                ->name('pembayaran.approve');

            Route::post('/pembayaran/{payment}/reject', [CourseOrderController::class, 'reject'])
                ->name('pembayaran.reject');




            Route::get('/materi', [AdminAcademicMonitoringController::class, 'materi'])
                ->name('materi.monitoring');

            Route::get('/materi/{materi}', [AdminAcademicMonitoringController::class, 'detailMateri'])
                ->name('materi.detail');

            Route::get('/tugas', [
                AdminAcademicMonitoringController::class,
                'tugas'
            ])->name('tugas.monitoring');

            Route::get('/tugas/{tugas}/detail', [
                AdminAcademicMonitoringController::class,
                'detailTugas'
            ])->name('tugas.detail');

            Route::get('/ujian', [
                AdminAcademicMonitoringController::class,
                'ujian'
            ])->name('ujian.monitoring');

            Route::get('/ujian/{ujian}/detail', [
                AdminAcademicMonitoringController::class,
                'detailUjian'
            ])->name('ujian.detail');
        });



    Route::resource('/user', UserController::class)->middleware('super');
    Route::get('/user_table', [UserController::class, 'table'])->name('user.table');
    Route::post('/user_activate', [UserController::class, 'activate']);
    Route::post('/user_lms_activate', [UserController::class, 'lmsActivate']);

    // Route::resource('/position', PositionController::class);
    // Route::get('/position_table', [PositionController::class, 'table'])->name('position.table');
    Route::resource('/customer', CustomerController::class);
    Route::get('/customer_table', [CustomerController::class, 'table'])->name('customer.table');
    Route::get('/customer/export/excel', [CustomerController::class, 'exportExcel']);
    Route::get('/customer/export/pdf', [CustomerController::class, 'exportPDF']);
    Route::post('/downgrade', [CustomerController::class, 'downgrade']);
    Route::get('customer_detail/pdf/{id}', [CustomerController::class, 'exportDetailPdf']);



    Route::get('/api/province', [AdministrativeController::class, 'province']);
    Route::get('/api/regency/{provinceCode}', [AdministrativeController::class, 'regency']);
    Route::get('/api/district/{regencyCode}', [AdministrativeController::class, 'district']);
    Route::get('/api/village/{districtCode}', [AdministrativeController::class, 'village']);



    Route::post('/heartbeat', [DashboardController::class, 'hearbeat']);


    Route::get('/view_profile', [ProfileController::class, 'index']);
    Route::post('/user_profile_update', [ProfileController::class, 'update'])->name('user.profile.update');
});


// Dashboard Dosen
Route::middleware(['teacher.access'])
    ->prefix('teacher')
    ->group(function () {

        Route::get('/dashboard', [
            TeacherDashboardController::class,
            'index'
        ])->name('teacher.dashboard');

        Route::get('/materi', [TeacherMaterialController::class, 'classes'])
            ->name('materi.classes');

        Route::get('/kelas/{kelas}/materi', [TeacherMaterialController::class, 'index'])
            ->name('materi.index');

        Route::post('/kelas/{kelas}/materi', [TeacherMaterialController::class, 'store'])
            ->name('materi.store');

        Route::put('/kelas/{kelas}/materi/{materi}', [TeacherMaterialController::class, 'update'])
            ->name('materi.update');

        Route::patch('/kelas/{kelas}/materi/{materi}/toggle', [TeacherMaterialController::class, 'toggle'])
            ->name('materi.toggle');

        Route::delete('/kelas/{kelas}/materi/{materi}', [TeacherMaterialController::class, 'destroy'])
            ->name('materi.destroy');


        Route::post(
            '/kelas/{kelas}/materi/{materi}/bunny-upload',
            [TeacherMaterialController::class, 'createBunnyUpload']
        )->name('materi.bunny-upload');

        Route::post(
            '/kelas/{kelas}/materi/{materi}/bunny-complete',
            [TeacherMaterialController::class, 'completeBunnyUpload']
        )->name('materi.bunny-complete');

        Route::get(
            '/kelas/{kelas}/materi/{materi}/bunny-status',
            [TeacherMaterialController::class, 'checkBunnyStatus']
        )->name('materi.bunny-status');





        Route::get('/tugas', [TeacherAssignmentController::class, 'classes'])
            ->defaults('type', 'assignment')
            ->name('teacher.tugas');


        Route::get('/kelas/{kelas}/tugas', [TeacherAssignmentController::class, 'index'])
            ->defaults('type', 'assignment')
            ->name('teacher.tugas.index');



        // ===============================
        // CRUD TUGAS
        // ===============================

        Route::get('/kelas/{kelas}/tugas/create', [TeacherAssignmentController::class, 'create'])
            ->defaults('type', 'assignment')
            ->name('teacher.tugas.create');

        Route::post('/kelas/{kelas}/tugas', [TeacherAssignmentController::class, 'store'])
            ->defaults('type', 'assignment')
            ->name('teacher.tugas.store');

        Route::get('/kelas/{kelas}/tugas/{assignment}/edit', [TeacherAssignmentController::class, 'edit'])
            ->defaults('type', 'assignment')
            ->name('teacher.tugas.edit');

        Route::put('/kelas/{kelas}/tugas/{assignment}', [TeacherAssignmentController::class, 'update'])
            ->defaults('type', 'assignment')
            ->name('teacher.tugas.update');

        Route::patch(
            '/kelas/{kelas}/tugas/{assignment}/toggle',
            [TeacherAssignmentController::class, 'toggle']
        )->name('teacher.tugas.toggle');

        Route::delete(
            '/kelas/{kelas}/tugas/{assignment}',
            [TeacherAssignmentController::class, 'destroy']
        )->name('teacher.tugas.destroy');


        // ===============================
        // CRUD UJIAN
        // ===============================



        // PENGELOLAAN SOAL TUGAS DAN UJIAN

        Route::get('/ujian', [TeacherExamController::class, 'classes'])
            ->name('teacher.ujian');

        Route::get(
            '/kelas/{kelas}/assignment/{assignment}/questions',
            [TeacherAssignmentQuestionController::class, 'index']
        )->name('teacher.assignment.questions.index');

        Route::get(
            '/kelas/{kelas}/assignment/{assignment}/questions/create',
            [TeacherAssignmentQuestionController::class, 'create']
        )->name('teacher.assignment.questions.create');

        Route::post(
            '/kelas/{kelas}/assignment/{assignment}/questions',
            [TeacherAssignmentQuestionController::class, 'store']
        )->name('teacher.assignment.questions.store');

        Route::get(
            '/kelas/{kelas}/assignment/{assignment}/questions/{question}/edit',
            [TeacherAssignmentQuestionController::class, 'edit']
        )->name('teacher.assignment.questions.edit');

        Route::put(
            '/kelas/{kelas}/assignment/{assignment}/questions/{question}',
            [TeacherAssignmentQuestionController::class, 'update']
        )->name('teacher.assignment.questions.update');

        Route::delete(
            '/kelas/{kelas}/assignment/{assignment}/questions/{question}',
            [TeacherAssignmentQuestionController::class, 'destroy']
        )->name('teacher.assignment.questions.destroy');




        // UJIAN DOSEN - TERPISAH DARI TUGAS


        Route::get('/kelas/{kelas}/ujian', [TeacherExamController::class, 'index'])
            ->name('teacher.ujian.index');

        Route::get('/kelas/{kelas}/ujian/create', [TeacherExamController::class, 'create'])
            ->name('teacher.ujian.create');

        Route::post('/kelas/{kelas}/ujian', [TeacherExamController::class, 'store'])
            ->name('teacher.ujian.store');

        Route::get('/kelas/{kelas}/ujian/{exam}/edit', [TeacherExamController::class, 'edit'])
            ->name('teacher.ujian.edit');

        Route::put('/kelas/{kelas}/ujian/{exam}', [TeacherExamController::class, 'update'])
            ->name('teacher.ujian.update');

        Route::delete('/kelas/{kelas}/ujian/{exam}', [TeacherExamController::class, 'destroy'])
            ->name('teacher.ujian.destroy');

        Route::patch('/kelas/{kelas}/ujian/{exam}/toggle', [TeacherExamController::class, 'toggle'])
            ->name('teacher.ujian.toggle');


        Route::get(
            '/kelas/{kelas}/ujian/{exam}/hasil',
            [TeacherExamController::class, 'results']
        )->name('teacher.ujian.results');

        Route::get(
            '/kelas/{kelas}/ujian/{exam}/hasil/{attempt}/koreksi',
            [TeacherExamController::class, 'grade']
        )->name('teacher.ujian.grade');

        Route::post(
            '/kelas/{kelas}/ujian/{exam}/hasil/{attempt}/koreksi',
            [TeacherExamController::class, 'saveGrade']
        )->name('teacher.ujian.grade.save');

        Route::get(
            '/teacher/kelas/{kelas}/ujian/{exam}/hasil/{attempt}/detail',
            [TeacherExamController::class, 'detail']
        )->name('teacher.ujian.detail');



        // KELOLA SOAL UJIAN

        Route::get(
            '/kelas/{kelas}/ujian/{exam}/questions',
            [TeacherExamQuestionController::class, 'index']
        )->name('teacher.ujian.questions.index');

        Route::get(
            '/kelas/{kelas}/ujian/{exam}/questions/create',
            [TeacherExamQuestionController::class, 'create']
        )->name('teacher.ujian.questions.create');

        Route::post(
            '/kelas/{kelas}/ujian/{exam}/questions',
            [TeacherExamQuestionController::class, 'store']
        )->name('teacher.ujian.questions.store');

        Route::get(
            '/kelas/{kelas}/ujian/{exam}/questions/{question}/edit',
            [TeacherExamQuestionController::class, 'edit']
        )->name('teacher.ujian.questions.edit');

        Route::put(
            '/kelas/{kelas}/ujian/{exam}/questions/{question}',
            [TeacherExamQuestionController::class, 'update']
        )->name('teacher.ujian.questions.update');

        Route::delete(
            '/kelas/{kelas}/ujian/{exam}/questions/{question}',
            [TeacherExamQuestionController::class, 'destroy']
        )->name('teacher.ujian.questions.destroy');


        // Kelas Saya
        Route::get('/kelas-saya', [TeacherClassController::class, 'index'])
            ->name('teacher.kelas');

        Route::get('/kelas-saya/{kelas}', [TeacherClassController::class, 'show'])
            ->name('teacher.kelas.show');

        Route::get('/jadwal-mengajar', [TeacherScheduleController::class, 'index'])
            ->name('teacher.jadwal');



        // =====================================
        // KURSUS DOSEN
        // =====================================

        Route::get('/kursus-saya', [TeacherCourseController::class, 'index'])
            ->name('teacher.courses.index');

        Route::get('/kursus-saya/{course}', [TeacherCourseController::class, 'show'])
            ->name('teacher.courses.show');


        // =====================================
        // KELOLA BAB / MODUL KURSUS
        // =====================================

        Route::post(
            '/kursus-saya/{course}/sections',
            [TeacherCourseSectionController::class, 'store']
        )->name('teacher.courses.sections.store');

        Route::put(
            '/kursus-saya/{course}/sections/{section}',
            [TeacherCourseSectionController::class, 'update']
        )->name('teacher.courses.sections.update');

        Route::delete(
            '/kursus-saya/{course}/sections/{section}',
            [TeacherCourseSectionController::class, 'destroy']
        )->name('teacher.courses.sections.destroy');


        // =====================================
        // KELOLA MATERI / LESSON
        // =====================================

        Route::post(
            '/kursus-saya/{course}/sections/{section}/lessons',
            [TeacherCourseLessonController::class, 'store']
        )->name('teacher.courses.lessons.store');

        Route::put(
            '/kursus-saya/{course}/sections/{section}/lessons/{lesson}',
            [TeacherCourseLessonController::class, 'update']
        )->name('teacher.courses.lessons.update');

        Route::delete(
            '/kursus-saya/{course}/sections/{section}/lessons/{lesson}',
            [TeacherCourseLessonController::class, 'destroy']
        )->name('teacher.courses.lessons.destroy');

        Route::get(
            '/kursus/{course}/section/{section}/lesson/{lesson}/preview',
            [TeacherCourseLessonController::class, 'preview']
        )->name('teacher.courses.lesson.preview');

        Route::get(
            '/kelas/{kelas}/tugas/{assignment}/pengumpulan',
            [TeacherAssignmentSubmissionController::class, 'index']
        )->name('teacher.tugas.submissions.index');

        Route::get(
            '/kelas/{kelas}/tugas/{assignment}/pengumpulan/{attempt}',
            [TeacherAssignmentSubmissionController::class, 'show']
        )->name('teacher.tugas.submissions.show');

        Route::post(
            '/kelas/{kelas}/tugas/{assignment}/pengumpulan/{attempt}/nilai',
            [TeacherAssignmentSubmissionController::class, 'grade']
        )->name('teacher.tugas.submissions.grade');

        Route::post(
            '/kelas/{kelas}/tugas/{assignment}/pengumpulan/{attempt}/periksa-semua',
            [TeacherAssignmentSubmissionController::class, 'checkAllAnswers']
        )->name('teacher.tugas.submissions.checkAll');

        // ===============================
        // REKAP NILAI DOSEN
        // ===============================

        Route::get('/nilai', [TeacherGradeController::class, 'classes'])
            ->name('teacher.nilai');

        Route::get('/kelas/{kelas}/nilai', [TeacherGradeController::class, 'index'])
            ->name('teacher.nilai.index');


        Route::get('/pertemuan-online', [TeacherOnlineMeetingController::class, 'classes'])
            ->name('online-meetings.classes');

        Route::prefix('kelas/{kelas}/pertemuan-online')
            ->name('online-meetings.')
            ->group(function () {
                Route::get('/', [TeacherOnlineMeetingController::class, 'index'])
                    ->name('index');

                Route::get('/create', [TeacherOnlineMeetingController::class, 'create'])
                    ->name('create');

                Route::post('/', [TeacherOnlineMeetingController::class, 'store'])
                    ->name('store');

                Route::get('/{meeting}/edit', [TeacherOnlineMeetingController::class, 'edit'])
                    ->name('edit');

                Route::put('/{meeting}', [TeacherOnlineMeetingController::class, 'update'])
                    ->name('update');

                Route::patch('/{meeting}/start', [TeacherOnlineMeetingController::class, 'start'])
                    ->name('start');

                Route::patch('/{meeting}/finish', [TeacherOnlineMeetingController::class, 'finish'])
                    ->name('finish');

                Route::patch('/{meeting}/cancel', [TeacherOnlineMeetingController::class, 'cancel'])
                    ->name('cancel');
            });


        Route::get(
            '/kursus-saya/{course}/ujian',
            [CourseExamController::class, 'teacherIndex']
        )->name('teacher.courses.exams.index');

        Route::get(
            '/kursus-saya/{course}/ujian/tambah',
            [CourseExamController::class, 'teacherCreate']
        )->name('teacher.courses.exams.create');

        Route::post(
            '/kursus-saya/{course}/ujian',
            [CourseExamController::class, 'teacherStore']
        )->name('teacher.courses.exams.store');

        // Kelola soal ujian
        Route::get(
            '/kursus-saya/{course}/ujian/{exam}',
            [CourseExamController::class, 'teacherQuestions']
        )->name('teacher.courses.exams.questions');

        // Form tambah soal
        Route::get(
            '/kursus-saya/{course}/ujian/{exam}/soal/tambah',
            [CourseExamController::class, 'teacherCreateQuestion']
        )->name('teacher.courses.exams.questions.create');

        // Simpan soal
        Route::post(
            '/kursus-saya/{course}/ujian/{exam}/soal',
            [CourseExamController::class, 'teacherStoreQuestion']
        )->name('teacher.courses.exams.questions.store');

        // Edit ujian kursus
        Route::get(
            '/kursus-saya/{course}/ujian/{exam}/edit',
            [CourseExamController::class, 'teacherEdit']
        )->name('teacher.courses.exams.edit');

        // Update ujian kursus
        Route::put(
            '/kursus-saya/{course}/ujian/{exam}',
            [CourseExamController::class, 'teacherUpdate']
        )->name('teacher.courses.exams.update');

        // Hapus ujian kursus
        Route::delete(
            '/kursus-saya/{course}/ujian/{exam}',
            [CourseExamController::class, 'teacherDestroy']
        )->name('teacher.courses.exams.destroy');


        // Edit soal ujian kursus
        Route::get(
            '/kursus-saya/{course}/ujian/{exam}/soal/{question}/edit',
            [CourseExamController::class, 'teacherEditQuestion']
        )->name('teacher.courses.exams.questions.edit');

        // Update soal ujian kursus
        Route::put(
            '/kursus-saya/{course}/ujian/{exam}/soal/{question}',
            [CourseExamController::class, 'teacherUpdateQuestion']
        )->name('teacher.courses.exams.questions.update');

        // Hapus soal ujian kursus
        Route::delete(
            '/kursus-saya/{course}/ujian/{exam}/soal/{question}',
            [CourseExamController::class, 'teacherDestroyQuestion']
        )->name('teacher.courses.exams.questions.destroy');


        // =====================================
        // HASIL DAN PENILAIAN UJIAN KURSUS
        // =====================================

        Route::get(
            '/kursus-saya/{course}/ujian/{exam}/hasil',
            [CourseExamController::class, 'teacherAttempts']
        )->name('teacher.courses.exams.results');

        Route::get(
            '/kursus-saya/{course}/ujian/{exam}/hasil/{attempt}',
            [CourseExamController::class, 'teacherReviewAttempt']
        )->name('teacher.courses.exams.results.show');

        Route::post(
            '/kursus-saya/{course}/ujian/{exam}/hasil/{attempt}/nilai',
            [CourseExamController::class, 'teacherGradeAttempt']
        )->name('teacher.courses.exams.results.grade');


        Route::get('/profil-saya', [
            TeacherProfileController::class,
            'index'
        ])->name('teacher.profile');

        Route::post('/profil-saya', [
            TeacherProfileController::class,
            'update'
        ])->name('teacher.profile.update');


        Route::get('/ubah-password', [
            TeacherPasswordController::class,
            'index'
        ])->name('teacher.password');

        Route::post('/ubah-password', [
            TeacherPasswordController::class,
            'update'
        ])->name('teacher.password.update');


        Route::get('/mahasiswa', [
            TeacherStudentController::class,
            'index'
        ])->name('teacher.mahasiswa');

        Route::get('/mahasiswa/{customer}/detail', [
            TeacherStudentController::class,
            'show'
        ])->name('teacher.mahasiswa.show');

        Route::get('/mahasiswa/ujian/{attemptId}', [
            TeacherStudentController::class,
            'detailUjian'
        ])->name('teacher.mahasiswa.ujian');

        Route::get('/mahasiswa/tugas/{attemptId}', [
            TeacherStudentController::class,
            'detailTugas'
        ])->name('teacher.mahasiswa.tugas');

        Route::get('/mahasiswa/{customer}/raport', [
            TeacherStudentController::class,
            'raport'
        ])->name('teacher.mahasiswa.raport');


        // Pengumuman Dosen
        Route::get('/pengumuman', [
            TeacherAnnouncementController::class,
            'index'
        ])->name('teacher.pengumuman');

        Route::get('/pengumuman/create', [
            TeacherAnnouncementController::class,
            'create'
        ])->name('teacher.pengumuman.create');

        Route::post('/pengumuman', [
            TeacherAnnouncementController::class,
            'store'
        ])->name('teacher.pengumuman.store');

        Route::get('/pengumuman/{id}/edit', [
            TeacherAnnouncementController::class,
            'edit'
        ])->name('teacher.pengumuman.edit');

        Route::put('/pengumuman/{id}', [
            TeacherAnnouncementController::class,
            'update'
        ])->name('teacher.pengumuman.update');

        Route::delete('/pengumuman/{id}', [
            TeacherAnnouncementController::class,
            'destroy'
        ])->name('teacher.pengumuman.destroy');



        // Menu dan fitur dosen berikutnya
    });


Route::prefix('lms/mahasiswa')
    ->name('lms.mahasiswa.')
    ->group(function () {
        Route::get('/', [MainController::class, 'index']);
        Route::get('/about', [MainController::class, 'about']);
        Route::get('/contact', [MainController::class, 'contact']);
        Route::get('/berita', [MainController::class, 'berita']);
        Route::get('/berita/{slug}', [MainController::class, 'beritaDetail']);
        Route::get('/berita/kategori/{category}', [MainController::class, 'beritaKategori'])->name('news.category');

        Route::get('/courses', [MainController::class, 'courses'])->name('courses');
        Route::get('/courses/{slug}', [MainController::class, 'courseDetail'])->name('courses.show');

        Route::get('/demo-profil-profesional', function () {
            return view('lms.frontend.mahasiswa.landing-page.public');
        })->name('demo.profil-profesional');



        // Login mahasiswa
        Route::middleware('guest:student')->group(function () {
            Route::get('/login', [StudentAuthController::class, 'showLogin'])
                ->name('login');

            Route::post('/login', [StudentAuthController::class, 'login'])
                ->name('login.process');

            Route::get('/register', [StudentAuthController::class, 'showRegister'])
                ->name('register');

            Route::post('/register', [StudentAuthController::class, 'register'])
                ->name('register.process');
        });

        // Area mahasiswa
        // Area khusus mahasiswa
        Route::middleware(['auth:student', 'account.type:student'])->group(function () {

            Route::get('/dashboard', [StudentDashboardController::class, 'index'])
                ->name('dashboard');

            Route::get('/materi', [StudentMaterialController::class, 'index'])
                ->name('materi.index');

            Route::get('/materi/{id}', [StudentMaterialController::class, 'show'])
                ->name('materi.show');

            Route::get(
                '/materi/{id}/dokumen/{fileId}',
                [StudentMaterialController::class, 'openFile']
            )->name('materi.file.open');

            // Area Tugas Mahasiswa
            Route::get('/tugas', [StudentAssignmentController::class, 'index'])
                ->name('tugas.index');

            Route::get('/tugas/{id}', [StudentAssignmentController::class, 'show'])
                ->name('tugas.show');

            Route::post('/tugas/{id}/mulai', [StudentAssignmentController::class, 'start'])
                ->name('tugas.start');

            Route::post('/tugas/{id}/jawaban', [StudentAssignmentController::class, 'saveAnswer'])
                ->name('tugas.answer');

            Route::post('/tugas/{id}/kirim', [StudentAssignmentController::class, 'submit'])
                ->name('tugas.submit');

            Route::get('/tugas/{id}/riwayat', [StudentAssignmentController::class, 'history'])
                ->name('tugas.history');


            // Area Ujian Mahasiswa
            Route::get('/ujian', [StudentExamController::class, 'index'])
                ->name('ujian.index');

            Route::get('/ujian/{id}', [StudentExamController::class, 'show'])
                ->name('ujian.show');

            Route::post('/ujian/{id}/mulai', [StudentExamController::class, 'start'])
                ->name('ujian.start');

            Route::get('/ujian/attempt/{attemptId}', [StudentExamController::class, 'take'])
                ->name('ujian.take');

            Route::post('/ujian/attempt/{attemptId}/jawaban', [StudentExamController::class, 'saveAnswer'])
                ->name('ujian.answer');

            Route::post('/ujian/attempt/{attemptId}/pelanggaran', [StudentExamController::class, 'violation'])
                ->name('ujian.violation');

            Route::post('/ujian/attempt/{attemptId}/kirim', [StudentExamController::class, 'submit'])
                ->name('ujian.submit');

            Route::get('/ujian/attempt/{attemptId}/hasil', [StudentExamController::class, 'result'])
                ->name('ujian.result');


            // Jadwal Kuliah Mahasiswa
            Route::get('/jadwal', [StudentScheduleController::class, 'index'])
                ->name('jadwal.index');

            Route::get('/nilai', [StudentGradeController::class, 'index'])
                ->name('nilai.index');

            Route::get('/nilai/tugas/{attemptId}', [StudentGradeController::class, 'assignmentDetail'])
                ->name('nilai.tugas.detail');

            Route::get('/nilai/ujian/{attemptId}', [StudentGradeController::class, 'examDetail'])
                ->name('nilai.ujian.detail');

            Route::get('/pertemuan-online', [
                StudentOnlineMeetingController::class,
                'index'
            ])->name('pertemuan-online.index');


            Route::get(
                '/landing-page',
                [StudentLandingPageController::class, 'index']
            )->name('landing-page.index');

            Route::get(
                '/landing-page/biodata',
                [StudentLandingPageController::class, 'biodata']
            )->name('landing-page.biodata');

            Route::put(
                '/landing-page/biodata',
                [StudentLandingPageController::class, 'updateBiodata']
            )->name('landing-page.biodata.update');

            // Riwayat Pendidikan
            Route::get(
                '/landing-page/pendidikan',
                [StudentLandingPageController::class, 'education']
            )->name('landing-page.education');

            Route::post(
                '/landing-page/pendidikan',
                [StudentLandingPageController::class, 'storeEducation']
            )->name('landing-page.education.store');

            Route::put(
                '/landing-page/pendidikan/{id}',
                [StudentLandingPageController::class, 'updateEducation']
            )->name('landing-page.education.update');

            Route::delete(
                '/landing-page/pendidikan/{id}',
                [StudentLandingPageController::class, 'deleteEducation']
            )->name('landing-page.education.delete');

            // Pengalaman Kerja
            Route::get(
                '/landing-page/pengalaman-kerja',
                [StudentLandingPageController::class, 'experience']
            )->name('landing-page.experience');

            Route::post(
                '/landing-page/pengalaman-kerja',
                [StudentLandingPageController::class, 'storeExperience']
            )->name('landing-page.experience.store');

            Route::put(
                '/landing-page/pengalaman-kerja/{id}',
                [StudentLandingPageController::class, 'updateExperience']
            )->name('landing-page.experience.update');

            Route::delete(
                '/landing-page/pengalaman-kerja/{id}',
                [StudentLandingPageController::class, 'deleteExperience']
            )->name('landing-page.experience.delete');

            // Keahlian
            Route::get(
                '/landing-page/keahlian',
                [StudentLandingPageController::class, 'skill']
            )->name('landing-page.skill');

            Route::post(
                '/landing-page/keahlian',
                [StudentLandingPageController::class, 'storeSkill']
            )->name('landing-page.skill.store');

            Route::put(
                '/landing-page/keahlian/{id}',
                [StudentLandingPageController::class, 'updateSkill']
            )->name('landing-page.skill.update');

            Route::delete(
                '/landing-page/keahlian/{id}',
                [StudentLandingPageController::class, 'deleteSkill']
            )->name('landing-page.skill.delete');

            // Sertifikasi
            Route::get(
                '/landing-page/sertifikasi',
                [StudentLandingPageController::class, 'certificate']
            )->name('landing-page.certificate');

            Route::post(
                '/landing-page/sertifikasi',
                [StudentLandingPageController::class, 'storeCertificate']
            )->name('landing-page.certificate.store');

            Route::put(
                '/landing-page/sertifikasi/{id}',
                [StudentLandingPageController::class, 'updateCertificate']
            )->name('landing-page.certificate.update');

            Route::delete(
                '/landing-page/sertifikasi/{id}',
                [StudentLandingPageController::class, 'deleteCertificate']
            )->name('landing-page.certificate.delete');


            // Prestasi
            Route::get(
                '/landing-page/prestasi',
                [StudentLandingPageController::class, 'achievement']
            )->name('landing-page.achievement');

            Route::post(
                '/landing-page/prestasi',
                [StudentLandingPageController::class, 'storeAchievement']
            )->name('landing-page.achievement.store');

            Route::put(
                '/landing-page/prestasi/{id}',
                [StudentLandingPageController::class, 'updateAchievement']
            )->name('landing-page.achievement.update');

            Route::delete(
                '/landing-page/prestasi/{id}',
                [StudentLandingPageController::class, 'deleteAchievement']
            )->name('landing-page.achievement.delete');


            // Banner Profil
            Route::get(
                '/landing-page/banner',
                [StudentLandingPageController::class, 'banner']
            )->name('landing-page.banner');

            Route::put(
                '/landing-page/banner',
                [StudentLandingPageController::class, 'updateBanner']
            )->name('landing-page.banner.update');

            Route::delete(
                '/landing-page/banner',
                [StudentLandingPageController::class, 'deleteBanner']
            )->name('landing-page.banner.delete');

            Route::post(
                '/landing-page/publish',
                [StudentLandingPageController::class, 'publishProfile']
            )->name('landing-page.publish');

            Route::get('/pengumuman', [StudentAnnouncementController::class, 'index'])
                ->name('pengumuman.index');

            Route::get('/pengumuman/{id}', [StudentAnnouncementController::class, 'show'])
                ->name('pengumuman.show');
        });


        Route::middleware(['auth:student', 'account.type:general'])->group(function () {
            Route::get('/akun', [GeneralAccountController::class, 'index'])
                ->name('general.dashboard');
        });

        // PEMBELIAN KURSUS - SISWA DAN UMUM
        Route::middleware(['auth:student'])->group(function () {

            Route::get(
                '/courses/{slug}/checkout',
                [CourseCheckoutController::class, 'show']
            )->name('checkout.show');

            Route::post(
                '/courses/{slug}/checkout',
                [CourseCheckoutController::class, 'store']
            )->name('checkout.store');

            Route::get(
                '/invoice/{orderNumber}',
                [CourseCheckoutController::class, 'invoice']
            )->name('checkout.invoice');

            Route::post(
                '/invoice/{orderNumber}/upload-payment',
                [CourseCheckoutController::class, 'uploadPayment']
            )->name('checkout.upload-payment');

            Route::get(
                '/riwayat-pembelian',
                [PurchaseHistoryController::class, 'index']
            )->name('pembelian.index');



            // KURSUS SAYA
            Route::get(
                '/kursus-saya',
                [MyCourseController::class, 'index']
            )->name('my-courses.index');

            Route::get(
                '/kursus-saya/{slug}',
                [MyCourseController::class, 'show']
            )->name('my-courses.show');

            Route::get(
                '/my-courses/{slug}/lesson/{lesson}/file',
                [MyCourseController::class, 'lessonFile']
            )->name('my-courses.lesson.file');


            Route::post(
                '/kursus-saya/{slug}/lesson/{lesson}/complete',
                [MyCourseController::class, 'completeLesson']
            )->name('my-courses.lesson.complete');

            Route::get(
                '/kursus-saya/{slug}/ujian/{exam}',
                [CourseStudentExamController::class, 'show']
            )->name('my-courses.exams.show');

            Route::post(
                '/kursus-saya/{slug}/ujian/{exam}/mulai',
                [CourseStudentExamController::class, 'start']
            )->name('my-courses.exams.start');

            Route::get(
                '/kursus-saya/{slug}/ujian/attempt/{attempt}',
                [CourseStudentExamController::class, 'take']
            )->name('my-courses.exams.take');

            Route::post(
                '/kursus-saya/{slug}/ujian/attempt/{attempt}/jawaban',
                [CourseStudentExamController::class, 'saveAnswer']
            )->name('my-courses.exams.answer');

            Route::post(
                '/kursus-saya/{slug}/ujian/attempt/{attempt}/kirim',
                [CourseStudentExamController::class, 'submit']
            )->name('my-courses.exams.submit');

            Route::get(
                '/kursus-saya/{slug}/ujian/attempt/{attempt}/hasil',
                [CourseStudentExamController::class, 'result']
            )->name('my-courses.exams.result');



            // SERTIFIKAT KURSUS

            Route::get(
                '/sertifikat',
                [CourseCertificateController::class, 'index']
            )->name('certificates.index');

            Route::post(
                '/kursus-saya/{slug}/sertifikat/terbitkan',
                [CourseCertificateController::class, 'issue']
            )->name('my-courses.certificates.issue');

            Route::get(
                '/sertifikat/{certificate}/download',
                [CourseCertificateController::class, 'download']
            )->name('certificates.download');




            Route::get('/ubah-password', [StudentPasswordController::class, 'edit'])
                ->name('password.edit');

            Route::put('/ubah-password', [StudentPasswordController::class, 'update'])
                ->name('password.update');


            Route::get('/profil', [StudentProfileController::class, 'index'])
                ->name('profile');

            Route::put('/profil', [StudentProfileController::class, 'update'])
                ->name('profile.update');
        });



        Route::get(
            '/courses/{slug}/preview/{lesson}',
            [MainController::class, 'previewLesson']
        )->name('courses.preview');

        Route::get(
            '/courses/{slug}/preview/{lesson}/file',
            [MainController::class, 'previewLessonFile']
        )->name('courses.preview.file');

        // Logout untuk semua akun LMS
        Route::post('/logout', [StudentAuthController::class, 'logout'])
            ->middleware('auth:student')
            ->name('logout');
    });





require __DIR__ . '/auth.php';
