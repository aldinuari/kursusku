<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class EnrollmentController extends Controller
{
    // Menampilkan laporan enrollment
    public function index()
    {
        $enrollments = Enrollment::with([
            'participant',
            'course'
        ])
            ->latest()
            ->get();

        return view('enrollments.index', compact('enrollments'));
    }

    // Menampilkan form tambah enrollment
    public function create()
    {
        $participants = Participant::orderBy('name')->get();

        $courses = Course::where('status', 'open')
            ->orderBy('code')
            ->get();

        return view('enrollments.create', compact(
            'participants',
            'courses'
        ));
    }

    // Menyimpan enrollment
    public function store(Request $request)
    {
        $data = $request->validate(
            [
                'participant_id' => [
                    'required',
                    'exists:participants,id',
                ],

                'course_id' => [
                    'required',
                    'exists:courses,id',
                    Rule::unique('enrollments')->where(
                        fn ($query) => $query->where(
                            'participant_id',
                            $request->participant_id
                        )
                    ),
                ],
            ],
            [
                'participant_id.required' =>
                    'Participant wajib dipilih.',

                'participant_id.exists' =>
                    'Participant tidak ditemukan.',

                'course_id.required' =>
                    'Course wajib dipilih.',

                'course_id.exists' =>
                    'Course tidak ditemukan.',

                'course_id.unique' =>
                    'Participant ini sudah terdaftar pada course tersebut.',
            ]
        );

        try {
            DB::transaction(function () use ($data) {

                // Mengunci data kursus selama proses pendaftaran
                $course = Course::where('id', $data['course_id'])
                    ->lockForUpdate()
                    ->first();

                if (!$course || $course->status !== 'open') {
                    throw new \RuntimeException(
                        'Kursus tidak tersedia atau sudah ditutup.'
                    );
                }

                // Menghitung jumlah peserta yang sudah terdaftar
                $jumlahTerdaftar = Enrollment::where(
                    'course_id',
                    $course->id
                )->count();

                // Memeriksa kuota kursus
                if ($jumlahTerdaftar >= $course->quota) {
                    throw new \RuntimeException(
                        'Maaf, kuota kursus sudah penuh.'
                    );
                }

                // Menyimpan enrollment
                Enrollment::create([
                    'participant_id' => $data['participant_id'],
                    'course_id' => $data['course_id'],
                    'status' => 'registered',
                ]);
            });

        } catch (\RuntimeException $e) {
            return back()
                ->withInput()
                ->withErrors([
                    'course_id' => $e->getMessage(),
                ]);
        }

        return redirect()
            ->route('enrollments.index')
            ->with('success', 'Enrollment berhasil disimpan.');
    }
}
