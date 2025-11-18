<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    public function index()
    {
        $guru = Guru::orderBy('id', 'DESC')->get();

        return view('admin.guru.index', compact('guru'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nip' => 'nullable',
            'jabatan' => 'nullable',
        ]);

        Guru::create($request->all());

        return redirect()->back();
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
        ]);

        Guru::findOrFail($id)->update($request->all());

        return redirect()->back();
    }

    public function destroy($id)
    {
        Guru::findOrFail($id)->delete();

        return redirect()->back();
    }
}
