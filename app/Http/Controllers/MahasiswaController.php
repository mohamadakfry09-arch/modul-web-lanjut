<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $semuaMahasiswa = Mahasiswa::all();
        return view('mahasiswa.index', compact('semuaMahasiswa'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('mahasiswa.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi data
        $request->validate([
            'nim' => 'required|unique:mahasiswas|max:10',
            'nama' => 'required|max:100',
            'kelas' => 'required|max:10',
        ]);

        // Simpan data
        Mahasiswa::create($request->all());

        return redirect()->route('mahasiswa.welcome')
                         ->with('success', 'Mahasiswa berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Mahasiswa $mahasiswa)
    {
        return view('mahasiswa.show', compact('mahasiswa'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Validasi data
        $request->validate([
            'nim' => 'required|max:10|unique:mahasiswas,nim,' . $id,
            'nama' => 'required|max:100',
            'kelas' => 'required|max:10',
        ]);

        // Update data
        $mahasiswa = Mahasiswa::findOrFail($id);
        $mahasiswa->update($request->all());

        return redirect()->route('mahasiswa.welcome')
                         ->with('success', 'Data mahasiswa berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $mahasiswa->delete();

        return redirect()->route('mahasiswa.welcome')
                         ->with('success', 'Mahasiswa berhasil dihapus!');
    }

    /**
     * Welcome/Dashboard page
     */
    public function welcome()
    {
        // Ambil data mahasiswa pertama (misal: untuk user yang login)
        $mahasiswa = Mahasiswa::first(); // atau sesuai dengan auth user
        
        // Ambil semua data mahasiswa untuk ditampilkan di list
        $semuaMahasiswa = Mahasiswa::all();
        
        // Data matakuliah (static atau dari database)
        $mataKuliah = ['Web Programming', 'Database', 'Algoritma', 'Struktur Data'];
        
        return view('mahasiswa.welcome_mahasiswa', [
            'mahasiswa' => $mahasiswa, // single object
            'semuaMahasiswa' => $semuaMahasiswa, // collection
            'mataKuliah' => $mataKuliah
        ]);
    }
}