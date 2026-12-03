<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use Illuminate\Http\Request;

class ParticipantController extends Controller
{
    // Menampilkan daftar seluruh peserta
    public function index()
    {
        $participants = Participant::latest()->get();

        return view('participants.index', compact('participants'));
    }

    // Menampilkan form pendaftaran peserta
    public function create()
    {
        return view('participants.create');
    }

    // Menyimpan data peserta
    public function store(Request $request)
    {
        // Validasi data peserta dan foto
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:120',
            'phone' => 'nullable|string|max:20',
            'photo' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'name.max' => 'Nama maksimal 100 karakter.',

            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 120 karakter.',

            'phone.max' => 'Nomor telepon maksimal 20 karakter.',

            'photo.required' => 'Foto peserta wajib diunggah.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        // Cari peserta berdasarkan email
        $participant = Participant::where('email', $data['email'])->first();

        if (!$participant) {
            // Peserta baru: simpan foto
            $photoPath = $request->file('photo')
                ->store('participants', 'public');

            $participant = Participant::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'photo' => $photoPath,
            ]);
        } else {
            // Peserta lama: gunakan data yang sudah ada.
            // Jika belum memiliki foto, simpan foto yang baru diunggah.
            if (!$participant->photo) {
                $photoPath = $request->file('photo')
                    ->store('participants', 'public');

                $participant->update([
                    'photo' => $photoPath,
                ]);
            }
        }

        return redirect()
            ->route('enrollments.create')
            ->with('success', 'Data peserta berhasil diproses. Silakan pilih kursus.');
    }

    // Menghapus data peserta (khusus Admin)
    public function destroy(Participant $participant)
    {
        $participant->delete();

        return redirect()
            ->route('participants.index')
            ->with('success', 'Data peserta berhasil dihapus.');
    }
}
