<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use Illuminate\Http\Request;

class JurusanController extends Controller
{
    // Menampilkan seluruh data jurusan
    public function index()
    {
        $jurusans = Jurusan::all();

        return view('jurusan.index', compact('jurusans'));
    }

    // Menampilkan form tambah jurusan
    public function create()
    {
        return view('jurusan.create');
    }

    // Menyimpan data jurusan ke database
    public function store(Request $request)
    {
        // Melakukan validasi input
        $validated = $request->validate([
            'kode' => 'required|string|max:5|unique:jurusans,kode',
            'nama' => 'required|string|max:100',
            'jenjang' => 'required|in:S1,S2,S3',
            'akreditasi' => 'nullable|string|max:20',
            'status_aktif' => 'required|in:Aktif,Nonaktif',
            'keterangan' => 'nullable|string',
        ]);

        // Menyimpan data yang sudah divalidasi
        Jurusan::create($validated);

        // Kembali ke halaman daftar jurusan
        return redirect()->route('jurusan.index')
            ->with('success', 'Data jurusan berhasil ditambahkan.');
    }

    // Menampilkan detail jurusan
    public function show(int $id)
    {
        $jurusan = Jurusan::findOrFail($id);

        return view('jurusan.show', compact('jurusan'));
    }

    // Menampilkan form edit jurusan
    public function edit(int $id)
    {
        $jurusan = Jurusan::findOrFail($id);

        return view('jurusan.edit', compact('jurusan'));
    }

    // Memperbarui data jurusan
    public function update(Request $request, int $id)
    {
        // Mengambil data jurusan berdasarkan ID
        $jurusan = Jurusan::findOrFail($id);

        // Melakukan validasi input
        $validated = $request->validate([
            'kode' => 'required|string|max:5|unique:jurusans,kode,' . $id,
            'nama' => 'required|string|max:100',
            'jenjang' => 'required|in:S1,S2,S3',
            'akreditasi' => 'nullable|string|max:20',
            'status_aktif' => 'required|in:Aktif,Nonaktif',
            'keterangan' => 'nullable|string',
        ]);

        // Memperbarui data jurusan
        $jurusan->update($validated);

        // Kembali ke halaman daftar jurusan
        return redirect()->route('jurusan.index')
            ->with('success', 'Data jurusan berhasil diubah.');
    }
}
