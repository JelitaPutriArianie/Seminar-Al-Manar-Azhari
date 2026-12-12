<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Seminar;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SeminarController extends Controller
{
    public function index()
    {
        $seminars = Seminar::withCount('registrations')->latest()->get();
        $myRegistrations = Registration::with('seminar')
            ->where('user_id', auth()->id())
            ->get()
            ->keyBy('seminar_id');

        return view('seminars.index', compact('seminars', 'myRegistrations'));
    }

    public function store(Request $request)
    {
        $this->authorizeStaff();

        $data = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string'],
            'pemateri' => ['required', 'string', 'max:120'],
            'tanggal' => ['required', 'date'],
            'jenis' => ['required', 'in:online,offline'],
            'harga' => ['nullable', 'integer', 'min:0'],
            'lokasi_atau_link' => ['required', 'string', 'max:255'],
            'kuota' => ['required', 'integer', 'min:1'],
        ]);

        $data['harga'] = $data['harga'] ?? 0;

        Seminar::create($data);

        return back()->with('success', 'Data seminar/webinar berhasil ditambahkan.');
    }

    public function edit(Seminar $seminar)
    {
        $this->authorizeStaff();

        return view('seminars.edit', compact('seminar'));
    }

    public function update(Request $request, Seminar $seminar)
    {
        $this->authorizeStaff();

        $data = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string'],
            'pemateri' => ['required', 'string', 'max:120'],
            'tanggal' => ['required', 'date'],
            'jenis' => ['required', 'in:online,offline'],
            'harga' => ['nullable', 'integer', 'min:0'],
            'lokasi_atau_link' => ['required', 'string', 'max:255'],
            'kuota' => ['required', 'integer', 'min:1'],
        ]);

        $data['harga'] = $data['harga'] ?? 0;

        $seminar->update($data);

        return redirect()->route('seminars.index')->with('success', 'Jadwal dan detail seminar berhasil diperbarui.');
    }

    public function destroy(Seminar $seminar)
    {
        $this->authorizeStaff();

        $seminar->delete();

        return redirect()->route('seminars.index')->with('success', 'Data seminar/webinar berhasil dihapus.');
    }

    public function register(Request $request, Seminar $seminar)
    {
        if (auth()->user()->role !== 'peserta') {
            return back()->with('error', 'Hanya akun peserta yang dapat mendaftar seminar.');
        }

        // Cek apakah tanggal seminar sudah lewat (sebelum hari ini)
        if ($seminar->tanggal && Carbon::parse($seminar->tanggal)->lt(now()->startOfDay())) {
            return back()->with('error', 'Pendaftaran ditutup karena tanggal seminar sudah lewat.');
        }

        $sudahDaftar = Registration::where('user_id', auth()->id())
            ->where('seminar_id', $seminar->id)
            ->exists();

        if ($sudahDaftar) {
            return back()->with('error', 'Kamu sudah terdaftar pada seminar ini.');
        }

        // Cek kuota agar tidak melebihi batas kuota
        $jumlahTerdaftar = Registration::where('seminar_id', $seminar->id)->count();
        if ($jumlahTerdaftar >= (int) $seminar->kuota) {
            return back()->with('error', 'Kuota seminar sudah penuh.');
        }

        $metode = null;
        $statusBayar = 'gratis';
        $kodeBayar = null;

        if ((int) $seminar->harga > 0) {
            $request->validate([
                'metode_pembayaran' => ['required', 'in:loket_kampus,kolektif,virtual_account'],
            ], [
                'metode_pembayaran.required' => 'Pilih metode pembayaran terlebih dahulu.',
                'metode_pembayaran.in' => 'Metode pembayaran tidak valid.',
            ]);

            $metode = $request->metode_pembayaran;
            $statusBayar = $metode === 'virtual_account' ? 'menunggu_pembayaran' : 'terkonfirmasi';
            $kodeBayar = match ($metode) {
                'loket_kampus' => 'LKT-' . $seminar->id . '-' . auth()->id() . '-' . strtoupper(substr(uniqid(), -4)),
                'kolektif' => 'KOL-' . $seminar->id . '-' . auth()->id() . '-' . strtoupper(substr(uniqid(), -4)),
                'virtual_account' => 'VA8808' . str_pad($seminar->id, 2, '0', STR_PAD_LEFT) . str_pad(auth()->id(), 4, '0', STR_PAD_LEFT) . rand(10, 99),
            };
        }

        Registration::create([
            'user_id' => auth()->id(),
            'seminar_id' => $seminar->id,
            'metode_pembayaran' => $metode,
            'status_pembayaran' => $statusBayar,
            'kode_pembayaran' => $kodeBayar,
            'status_kehadiran' => 'terdaftar',
        ]);

        return back()->with('success', 'Berhasil mendaftar seminar' . ($kodeBayar ? " (Kode Bayar/VA: {$kodeBayar})" : '.'));
    }

    public function peserta(Seminar $seminar)
    {
        $this->authorizeStaff();
        $registrations = $seminar->registrations()->with('user')->get();

        return view('seminars.peserta', compact('seminar', 'registrations'));
    }

    public function tandaiHadir(Registration $registration)
    {
        $this->authorizeStaff();

        $registration->update([
            'status_kehadiran' => 'hadir',
            'kode_sertifikat' => $registration->kode_sertifikat ?? 'CERT-' . strtoupper(Str::random(8)),
        ]);

        return back()->with('success', 'Presensi peserta ditandai HADIR & sertifikat siap dicetak.');
    }

    public function cetakSertifikat(Registration $registration)
    {
        if ($registration->user_id !== auth()->id() && !in_array(auth()->user()->role, ['admin', 'panitia'])) {
            abort(403);
        }

        if ($registration->status_kehadiran !== 'hadir') {
            return back()->with('error', 'Sertifikat hanya tersedia untuk peserta yang sudah hadir.');
        }

        $registration->load(['user', 'seminar']);
        $pdf = Pdf::loadView('seminars.sertifikat_pdf', compact('registration'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('e-sertifikat-' . $registration->kode_sertifikat . '.pdf');
    }

    private function authorizeStaff(): void
    {
        if (!in_array(auth()->user()->role, ['admin', 'panitia'])) {
            abort(403, 'Akses khusus admin dan panitia.');
        }
    }
}