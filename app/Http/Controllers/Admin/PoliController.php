<?php

// app/Http/Controllers/Admin/PoliController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Poli;
use Illuminate\Http\Request;

class PoliController extends Controller
{
     public function index()
    {
        $polis = Poli::all();
        return view('admin.poli.index', compact('polis'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:100'
            ]);

            Poli::create($request->only('name'));

        return redirect()->back()
            ->with('success', 'Poli berhasil ditambahkan');

        } catch (\Exception $e) {
           return redirect()->back()
            ->with('error', 'error'.$e);

        }
    }

    public function update(Request $request, Poli $poli)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:100'
            ]);

              $poli->update($request->only('name'));

        return redirect()->back()
            ->with('success', 'Poli berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()->back()
            ->with('error', 'error'.$e);
        }
    }

    public function destroy(Poli $poli)
    {
        try {
            $poli->delete();

            return redirect()->back()
                ->with('success', 'Poli berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error: ' . $e->getMessage());
        }
    }
}
