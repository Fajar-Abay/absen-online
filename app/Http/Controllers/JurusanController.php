<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Jurusan;
use Illuminate\Support\Facades\Validator;

class JurusanController extends Controller
{
    public function index()
    {
        $jurusans = Jurusan::withCount('siswas')->paginate(10);
        return view('admin.jurusan.index', compact('jurusans'));
    }

    public function store(Request $request)
    {

        $request->validate([
            "nama" => "required"
        ]);

        Jurusan::create([
            "nama_jurusan" => $request->nama
        ]);

        return redirect()->route('admin.jurusan.index')
            ->with('success', 'Data jurusan berhasil ditambahkan!');
    }


    public function update(Request $request, string $id)
    {
        $jurusan = Jurusan::findOrFail($id);

        $request->validate([
            "nama" => "required"
        ]);

        $jurusan->update([
            "nama_jurusan" => $request->nama
        ]);

        return redirect()->route('admin.jurusan.index')
            ->with('success', 'Data jurusan berhasil diupdate!');
    }

    public function destroy(string $id)
    {
        $jurusan = Jurusan::findOrFail($id);

        if ($jurusan->siswas()->count() > 0) {
            return redirect()->back()
                ->with('error', 'Tidak dapat menghapus jurusan karena masih memiliki siswa');
        }

        $jurusan->delete();

        return redirect()->route('admin.jurusan.index')
            ->with('success', 'Data jurusan berhasil dihapus!');
    }
}
