<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;

use App\Models\Antrian;
use App\Models\antrian as ModelsAntrian;
use App\Models\Dokter;
use App\Models\dokter as ModelsDokter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AntrianController extends Controller
{
    public function index()
    {
        $dokters = ModelsDokter::with('poli')->get();

        $antrians = ModelsAntrian::with('dokter.poli')->where('user_id', Auth::id())->orderByDesc('created_at')->get();

        return view('user.antrian.index', compact('dokters', 'antrians'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'dokter_id' => 'required|exists:dokters,id',
            'tanggal_kunjungan' => 'required|date',
            'keluhan' => 'required|min:10',
        ]);

        // Cek kuota 20
        $count = ModelsAntrian::where('dokter_id', $request->dokter_id)->whereDate('tanggal_kunjungan', $request->tanggal_kunjungan)->count();

        if ($count >= 20) {
            return redirect()->back()->with('error', 'Kuota antrian sudah penuh');
        }

        // Generate nomor antrian
        $lastNumber = ModelsAntrian::where('dokter_id', $request->dokter_id)->whereDate('tanggal_kunjungan', $request->tanggal_kunjungan)->max('nomor_antrian');

        $nomorAntrian = ($lastNumber ?? 0) + 1;

        ModelsAntrian::create([
            'user_id' => Auth::id(),
            'dokter_id' => $request->dokter_id,
            'tanggal_kunjungan' => $request->tanggal_kunjungan,
            'nomor_antrian' => $nomorAntrian,
            'keluhan' => $request->keluhan,
            'status' => 'WAITING',
        ]);

        return redirect()->back()->with('success', 'Pendaftaran antrian berhasil');
    }

    public function cancel(ModelsAntrian $antrian)
    {
        if ($antrian->user_id !== Auth::id()) {
            abort(403);
        }

        if ($antrian->status !== 'WAITING') {
            return redirect()->back()->with('error', 'Antrian tidak bisa dibatalkan');
        }

        $antrian->update(['status' => 'CANCELED']);

        return redirect()->back()->with('success', 'Antrian berhasil dibatalkan');
    }
}
