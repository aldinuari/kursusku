<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function courses(Request $request)
    {
        // Mengambil data kursus, jumlah pendaftar, dan foto peserta
        $query = Course::with([
            'enrollments.participant'
        ])->withCount('enrollments');

        // Pencarian berdasarkan nama atau kode kursus
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan status kursus
        if (in_array($request->status, ['open', 'closed'], true)) {
            $query->where('status', $request->status);
        }

        // Mengambil data kursus dengan pagination
        $courses = $query->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        // Menghitung ringkasan laporan kursus
        $totalCourses = Course::count();

        $totalEnrollments = Enrollment::count();

        $totalCapacity = Course::sum('quota') ?? 0;

        $remainingQuota = max(0, $totalCapacity - $totalEnrollments);

        // Mengirim data kursus dan statistik ke halaman laporan
        return view('reports.courses', compact(
            'courses',
            'totalCourses',
            'totalEnrollments',
            'totalCapacity',
            'remainingQuota'
        ));
    }

    public function registrations(Request $request)
    {
        // Mengambil pendaftaran beserta peserta dan kursus
        $query = Enrollment::with([
            'participant',
            'course'
        ]);

        // Pencarian berdasarkan data peserta atau kursus
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->whereHas('participant', function ($participantQuery) use ($search) {
                    $participantQuery
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                })->orWhereHas('course', function ($courseQuery) use ($search) {
                    $courseQuery
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                });
            });
        }

        // Filter berdasarkan status pendaftaran
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Mengambil data pendaftaran dengan pagination
        $registrations = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Menghitung ringkasan laporan pendaftaran
        $totalRegistrations = Enrollment::count();

        $totalParticipants = Enrollment::distinct('participant_id')
            ->count('participant_id');

        $totalCourses = Course::count();

        // Mengirim data ke halaman laporan pendaftaran
        return view('reports.registrations', compact(
            'registrations',
            'totalRegistrations',
            'totalParticipants',
            'totalCourses'
        ));
    }
}
