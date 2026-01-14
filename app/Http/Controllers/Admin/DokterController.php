<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\dokter;
use App\Models\Poli;
use Illuminate\Http\Request;

class DokterController extends Controller
{
    public function index()
    {
        $dokters = Dokter::with('poli')->get();
        $polis = Poli::all();

        return view('admin.dokter.index', compact('dokters', 'polis'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:100',
                'poli_id' => 'required|exists:polis,id',
                'schedule_day' => 'required|in:MON,TUE,WED,THU,FRI,SAT,SUN',
                'start_time' => 'required|date_format:H:i',
                'end_time' => 'required|date_format:H:i',
            ]);

            if ($request->end_time <= $request->start_time) {
                return redirect()
                    ->back()
                    ->withErrors(['end_time' => 'Jam selesai harus setelah jam mulai'])
                    ->withInput();
            }

            Dokter::create($request->all());

            return redirect()->back()->with('success', 'Dokter berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'error' . $e);
        }
    }

    public function update(Request $request, Dokter $dokter)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:100',
                'poli_id' => 'required|exists:polis,id',
                'schedule_day' => 'required|in:MON,TUE,WED,THU,FRI,SAT,SUN',
                'start_time' => 'required',
                'end_time' => 'required|after:start_time',
            ]);

            $dokter->update($request->all());

            return redirect()->back()->with('success', 'Dokter berhasil diperbarui');
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function destroy(Dokter $dokter)
    {
        $dokter->delete();

        return redirect()->back()->with('success', 'Dokter berhasil dihapus');
    }
}
