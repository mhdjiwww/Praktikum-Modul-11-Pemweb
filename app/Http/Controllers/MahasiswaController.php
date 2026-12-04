<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    // Menampilkan halaman pertama (form input)
    public function index()
    {
        return view('mahasiswa.form');
    }

    // Memvalidasi input dan menyimpannya ke dalam session
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'nim'  => 'required|string|max:20',
        ]);

        $mahasiswa = new Mahasiswa($validated['nama'], $validated['nim']);

        $request->session()->put('data_mahasiswa', [
            'nama' => $mahasiswa->nama,
            'nim'  => $mahasiswa->nim,
        ]);

        return redirect()->route('mahasiswa.hasil')
            ->with('sukses', 'Data berhasil disimpan ke dalam session!');
    }

    // Menampilkan halaman kedua (data dari session)
    public function show(Request $request)
    {
        if (!$request->session()->has('data_mahasiswa')) {
            return redirect()->route('mahasiswa.form')
                ->with('peringatan', 'Belum ada data di session. Silakan isi form terlebih dahulu.');
        }

        $data = $request->session()->get('data_mahasiswa');

        return view('mahasiswa.hasil', [
            'nama' => $data['nama'],
            'nim'  => $data['nim'],
        ]);
    }

    // Menghapus data session
    public function reset(Request $request)
    {
        $request->session()->forget('data_mahasiswa');

        return redirect()->route('mahasiswa.form')
            ->with('sukses', 'Data session berhasil dihapus.');
    }
}