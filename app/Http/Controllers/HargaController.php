<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Harga;

class HargaController extends Controller
{
    // =========================
    // KELOLA HARGA
    // =========================
    public function index(Request $request)
    {
        $search = $request->search;

        $data = Harga::when($search, function ($query) use ($search) {
            $query->where('komoditas', 'like', '%' . $search . '%');
        })->latest()->get();

        return view('kelola-harga', compact('data'));
    }

    // =========================
    // TAMBAH DATA
    // =========================
    public function store(Request $request)
    {
        Harga::create([
            'komoditas' => $request->komoditas,
            'harga'     => str_replace('.', '', $request->harga),
            'status'    => $request->status,
        ]);

        return redirect('/kelola-harga');
    }

    // =========================
    // UPDATE DATA
    // =========================
    public function update(Request $request, $id)
    {
        $harga = Harga::findOrFail($id);

        $harga->update([
            'komoditas' => $request->komoditas,
            'harga'     => str_replace('.', '', $request->harga),
            'status'    => $request->status,
        ]);

        return redirect('/kelola-harga');
    }

    // =========================
    // HAPUS DATA
    // =========================
    public function destroy($id)
    {
        $harga = Harga::findOrFail($id);
        $harga->delete();

        return redirect('/kelola-harga');
    }

    // =========================
    // RIWAYAT HARGA
    // =========================
    public function riwayat(Request $request)
    {
        $search = $request->search;

        $data = Harga::when($search, function ($query) use ($search) {
            $query->where('komoditas', 'like', '%' . $search . '%');
        })->latest()->get();

        return view('riwayat-harga', compact('data'));
    }

    // =========================
    // DASHBOARD
    // =========================
    public function dashboard()
    {
        $totalKomoditas = Harga::count();

        $hargaNaik   = Harga::where('status', 'Naik')->count();
        $hargaTurun  = Harga::where('status', 'Turun')->count();
        $hargaStabil = Harga::where('status', 'Stabil')->count();

        $riwayat = Harga::latest()->take(5)->get();

        $grafik = Harga::orderBy('komoditas')->get();

        return view('dashboard', compact(
            'totalKomoditas',
            'hargaNaik',
            'hargaTurun',
            'hargaStabil',
            'riwayat',
            'grafik'
        ));
    }

    // =========================
    // WELCOME
    // =========================
    public function welcome()
    {
        $hargaTerbaru = Harga::latest()->first();

        $totalKomoditas = Harga::count();

        $dataHarga = Harga::latest()
            ->take(5)
            ->get();

        return view('welcome', compact(
            'hargaTerbaru',
            'totalKomoditas',
            'dataHarga'
        ));
    }
}
