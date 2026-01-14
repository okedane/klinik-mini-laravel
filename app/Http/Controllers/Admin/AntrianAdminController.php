<?php

// app/Http/Controllers/Admin/AntrianAdminController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Antrian;
use App\Models\antrian as ModelsAntrian;
use App\Models\dokter;
use Illuminate\Http\Request;

class AntrianAdminController extends Controller
{
    public function index(Request $request)
    {
        $dokters = Dokter::with('poli')->get();

        $query = ModelsAntrian::with(['user', 'dokter']);

        // FILTER DOKTER
        if ($request->filled('dokter_id')) {
            $query->where('dokter_id', $request->dokter_id);
        }

        // FILTER TANGGAL
        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_kunjungan', $request->tanggal);
        } else {
            $query->whereDate('tanggal_kunjungan', now());
        }

        $antrians = $query->orderBy('nomor_antrian')->get();

        return view('admin.antrian.index', compact('dokters', 'antrians'));
    }

    public function callNext(Request $request)
    {
        $request->validate([
            'dokter_id' => 'required|exists:dokters,id',
            'tanggal' => 'required|date',
        ]);

        $next = ModelsAntrian::where('dokter_id', $request->dokter_id)->whereDate('tanggal_kunjungan', $request->tanggal)->where('status', 'WAITING')->orderBy('nomor_antrian')->first();

        if (!$next) {
            return redirect()->back()->with('error', 'Tidak ada antrian WAITING');
        }

        $next->update(['status' => 'CALLED']);

        return redirect()->back()->with('success', 'Antrian dipanggil');
    }

    public function updateStatus(Request $request, ModelsAntrian $antrian)
    {
        $request->validate([
            'status' => 'required|in:WAITING,CALLED,DONE,CANCELED',
        ]);

        $antrian->update([
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Status antrian diperbarui');
    }
}
