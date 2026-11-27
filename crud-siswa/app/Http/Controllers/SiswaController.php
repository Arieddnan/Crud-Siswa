<?php

namespace App\Http\Controllers;

use App\Exports\SiswaExport;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class SiswaController extends Controller
{
    public function exportExcel()
    {
        return Excel::download(new SiswaExport, 'data_siswa.xlsx');
    }

    public function exportPdf()
    {
        $siswas = Siswa::all();
        $pdf = Pdf::loadView('siswa.pdf', compact('siswas'));

        return $pdf->download('data_siswa.pdf');
    }

    // 1. Menampilkan daftar seluruh data siswa di halaman utama
    public function index()
    {
        $dataSiswa = Siswa::latest()->paginate(10);
        return view('siswa.index', compact('dataSiswa'));
    }

    // 2. Menampilkan formulir untuk tambah data siswa baru
    public function create()
    {
        return view('siswa.create');
    }

    // 3. Menyimpan data siswa baru yang dikirim dari formulir ke database
    public function store(Request $request)
    {
        $request->validate([
            'nisn'          => 'required|unique:siswas,nisn',
            'nama'          => 'required',
            'jenis_kelamin' => 'required',
            'kelas'         => 'required',
            'alamat'        => 'required',
            'foto'          => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            $image = $request->file('foto');
            Storage::disk('public')->putFileAs('foto_siswa', $image, $image->hashName());
            $data['foto'] = $image->hashName();
        }

        Siswa::create($data);

        return redirect()->route('siswa.index')->with('success', 'Data siswa dan foto berhasil ditambahkan!');
    }

    // 4. Menampilkan detail informasi satu siswa (opsional)
    public function show(Siswa $siswa)
    {
        return view('siswa.show', compact('siswa'));
    }

    // 5. Menampilkan formulir edit untuk mengubah data siswa yang dipilih
    public function edit(Siswa $siswa)
    {
        return view('siswa.edit', compact('siswa'));
    }

    // 6. Memperbarui perubahan data siswa di database
    public function update(Request $request, Siswa $siswa)
    {
        $request->validate([
            'nisn'          => 'required|unique:siswas,nisn,' . $siswa->id,
            'nama'          => 'required',
            'jenis_kelamin' => 'required',
            'kelas'         => 'required',
            'alamat'        => 'required',
            'foto'          => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            $image = $request->file('foto');
            Storage::disk('public')->putFileAs('foto_siswa', $image, $image->hashName());

            if ($siswa->foto) {
                Storage::disk('public')->delete('foto_siswa/' . $siswa->foto);
            }

            $data['foto'] = $image->hashName();
        }

        $siswa->update($data);

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diperbarui!');
    }

    // 7. Menghapus data siswa dari database
    public function destroy(Siswa $siswa)
    {
        if ($siswa->foto) {
            Storage::disk('public')->delete('foto_siswa/' . $siswa->foto);
        }

        $siswa->delete();

        return redirect()->route('siswa.index')->with('success', 'Data siswa beserta fotonya berhasil dihapus!');
    }
}
