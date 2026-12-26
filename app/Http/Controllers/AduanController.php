<?php

namespace App\Http\Controllers;

use App\Models\Aduan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AduanController extends Controller
{
    public function index()
    {
        return view('warga.index');
    }

    // Simpan aduan dari Chat-First Interface
    public function store(Request $request)
    {
        $request->validate([
            'nama_warga' => 'required|string|max:100',
            'no_hp'      => 'required|string|max:20',
            'kecamatan'  => 'required|string',
            'desa'       => 'required|string',
            'kategori'   => 'required|string',
            'uraian'     => 'required|string',
            'foto_bukti' => 'nullable|image|max:2048',
        ]);

        // Auto-Routing ke OPD Kabupaten Badung
        $opdMap = [
            'Infrastruktur' => 'Dinas PUPR Badung',
            'Kebersihan'    => 'DLHK Badung',
            'Kesehatan'     => 'Dinas Kesehatan Badung',
            'Bansos'        => 'Dinas Sosial Badung',
            'Dukcapil'      => 'Disdukcapil Badung',
        ];

        $fotoPath = $request->hasFile('foto_bukti')
            ? $request->file('foto_bukti')->store('bukti_aduan', 'public')
            : null;

        do {
            $kodeTiket = 'SUBA-2026-' . strtoupper(Str::random(4));
        } while (Aduan::where('kode_tiket', $kodeTiket)->exists());

        $aduan = Aduan::create([
            'kode_tiket'   => $kodeTiket,
            'nama_warga'   => $request->nama_warga,
            'no_hp'        => $request->no_hp,
            'kecamatan'    => $request->kecamatan,
            'desa'         => $request->desa,
            'kategori'     => $request->kategori,
            'opd_tujuan'   => $opdMap[$request->kategori] ?? 'Sekretariat Daerah',
            'uraian'       => $request->uraian,
            'foto_bukti'   => $fotoPath,
            'status'       => 'Diterima',
            'sla_deadline' => now()->addDays(3),
        ]);

        return redirect()
            ->route('aduan.lacak', ['kode' => $aduan->kode_tiket])
            ->with('success', 'Laporan terkirim! Kode tiket kamu: ' . $aduan->kode_tiket);
    }

    // Lacak Tiket berdasarkan kode
    public function lacak(Request $request)
    {
        $kode = strtoupper(trim((string) $request->query('kode', '')));
        $aduan = null;

        if ($kode !== '') {
            $aduan = Aduan::where('kode_tiket', $kode)->first();
        }

        $terbaru = Aduan::latest()->take(5)->get(['kode_tiket', 'kecamatan', 'status']);

        return view('warga.lacak', compact('aduan', 'kode', 'terbaru'));
    }

    // Dashboard Admin & OPD
    public function dashboard()
    {
        $aduans = Aduan::latest()->get();
        return view('admin.dashboard', compact('aduans'));
    }

    // Validasi Proof-of-Work sebelum status "Selesai"
    public function selesaikan(Request $request, $id)
    {
        $request->validate([
            'bukti_selesai' => 'required|image|max:2048',
            'catatan_opd'   => 'required|string',
        ]);

        $aduan = Aduan::findOrFail($id);
        $path = $request->file('bukti_selesai')->store('bukti_selesai', 'public');

        $aduan->update([
            'status'        => 'Selesai',
            'bukti_selesai' => $path,
            'catatan_opd'   => $request->catatan_opd,
        ]);

        return back()->with('success', 'Tiket ' . $aduan->kode_tiket . ' berhasil diselesaikan.');
    }
}