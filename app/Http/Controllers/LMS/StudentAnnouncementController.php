<?php

namespace App\Http\Controllers\LMS;

use App\Http\Controllers\Controller;
use App\Models\DcAnnouncement;
use App\Models\DcAnnouncementRead;
use Illuminate\Support\Facades\Auth;

class StudentAnnouncementController extends Controller
{
    private function customer()
    {
        $account = Auth::guard('student')->user();

        abort_unless($account, 403);

        return $account->customer;
    }

    public function index()
    {
        $customer = $this->customer();

        $classIds = $customer->lmsClasses()
            ->where('status', 'active')
            ->pluck('class_id');

        $announcements = DcAnnouncement::with('teacher')
            ->where('status', 'published')
            ->where(function ($query) use ($classIds) {

                // Pengumuman untuk semua kelas yang diajar dosen
                $query->where(function ($q) use ($classIds) {
                    $q->where('target_type', 'all')
                        ->whereHas('teacher.classes', function ($classQuery) use ($classIds) {
                            $classQuery->whereIn('dc_classes.id', $classIds);
                        });
                })

                    // Pengumuman untuk kelas tertentu
                    ->orWhere(function ($q) use ($classIds) {
                        $q->where('target_type', 'selected')
                            ->whereHas('classes', function ($classQuery) use ($classIds) {
                                $classQuery->whereIn('dc_classes.id', $classIds);
                            });
                    });
            })
            ->withExists([
                'reads as is_read' => function ($query) use ($customer) {
                    $query->where('customer_id', $customer->id)
                        ->whereNotNull('read_at');
                }
            ])
            ->orderByDesc('published_at')
            ->paginate(10);

        return view('lms.frontend.pengumuman.index', compact(
            'announcements'
        ));
    }

    public function show($id)
    {
        $customer = $this->customer();

        $classIds = $customer->lmsClasses()
            ->where('status', 'active')
            ->pluck('class_id');

        $announcement = DcAnnouncement::with('teacher')
            ->where('status', 'published')
            ->where('id', $id)
            ->where(function ($query) use ($classIds) {

                $query->where(function ($q) use ($classIds) {
                    $q->where('target_type', 'all')
                        ->whereHas('teacher.classes', function ($classQuery) use ($classIds) {
                            $classQuery->whereIn('dc_classes.id', $classIds);
                        });
                })

                    ->orWhere(function ($q) use ($classIds) {
                        $q->where('target_type', 'selected')
                            ->whereHas('classes', function ($classQuery) use ($classIds) {
                                $classQuery->whereIn('dc_classes.id', $classIds);
                            });
                    });
            })
            ->firstOrFail();

        DcAnnouncementRead::updateOrCreate(
            [
                'announcement_id' => $announcement->id,
                'customer_id' => $customer->id,
            ],
            [
                'read_at' => now(),
            ]
        );

        return view('lms.frontend.pengumuman.show', compact(
            'announcement'
        ));
    }
}
