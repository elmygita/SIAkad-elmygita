<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    // Menampilkan halaman utama
    public function index()
    {
        $students = Student::all();

        // Grafik jumlah mahasiswa tiap prodi
        $prodiData = Student::select(
            'prodi',
            DB::raw('count(*) as total')
        )
        ->groupBy('prodi')
        ->get();

        // Ubah "Teknik Informatika" jadi "Informatika"
        $prodiData = $prodiData->map(function ($item) {
            if ($item->prodi == 'Teknik Informatika') {
                $item->prodi = 'Informatika';
            }
            return $item;
        });

        $labels = $prodiData->pluck('prodi');
        $data = $prodiData->pluck('total');

        // Grafik jumlah mahasiswa tiap angkatan
        $angkatanData = Student::select(
            'angkatan',
            DB::raw('count(*) as total')
        )
        ->groupBy('angkatan')
        ->orderBy('angkatan')
        ->get();

        $angkatanLabels = $angkatanData->pluck('angkatan');
        $angkatanTotals = $angkatanData->pluck('total');

        $lulusData = Student::select(
            'angkatan',
            DB::raw('count(*) as total')
        )
        ->where('status', 'Lulus')
        ->groupBy('angkatan')
        ->orderBy('angkatan')
        ->get();

        $lulusLabels = $lulusData->pluck('angkatan');
        $lulusTotals = $lulusData->pluck('total');

        $statusData = Student::select(
            'status',
            DB::raw('count(*) as total')
        )
        ->groupBy('status')
        ->get();

        $statusLabels = $statusData->pluck('status');
        $statusTotals = $statusData->pluck('total');

        return view('student.index', compact(
            'students',
            'labels',
            'data',
            'angkatanLabels',
            'angkatanTotals',
            'lulusLabels',
            'lulusTotals',
            'statusLabels',
            'statusTotals'
        ));
    }

    // Menyimpan data mahasiswa baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:students,email',
            'prodi' => 'required',
            'angkatan' => 'required|numeric',
            'status' => 'required',
            'no_hp' => 'required',
        ]);

        Student::create($request->all());

        return redirect('/student')->with('success', 'Data berhasil ditambahkan');
    }

    // Mengambil data untuk diedit (biasanya digunakan jika pakai halaman edit terpisah)
    public function edit($id)
    {
        $student = Student::findOrFail($id);
        return view('student.edit', compact('student'));
    }

    // Memperbarui data mahasiswa
    public function update(Request $request, $id)
    {
        // 1. Validasi SEMUA field yang dikirim dari form
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'prodi' => 'required',
            'angkatan' => 'required',
            'status' => 'required',
            'no_hp' => 'required',
        ]);

        // 2. Cari data mahasiswa berdasarkan ID
        $student = Student::findOrFail($id);

        // 3. Update dengan semua data dari request
        $student->update($request->all());

        // 4. Kembali ke halaman utama
        return redirect('/student')->with('success', 'Data berhasil diupdate');
    }

    // Menghapus data
    public function destroy($id)
    {
        Student::destroy($id);
        return redirect('/student')->with('success', 'Data berhasil dihapus');
    }
}