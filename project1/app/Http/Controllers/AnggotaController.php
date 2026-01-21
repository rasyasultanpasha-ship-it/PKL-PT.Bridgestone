<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anggota;

class AnggotaController extends Controller
{
    public function index()
    {
        $data = Anggota::all();
        return view('anggota.index', compact('data'));
    }

    public function create()
    {
        return view('anggota.create');
    }

    public function store(Request $request)
    {
        // --- kode lama (TIDAK DIUBAH) ---
        $data = [
            'nama'    => $request->nama,
            'jabatan' => $request->jabatan,
            'email'   => $request->email,
            'divisi'  => $request->divisi
        ];

        // --- upload foto ke PUBLIC/uploads/foto ---
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $namaFoto = time() . '-' . $file->getClientOriginalName();
            $file->move(public_path('uploads/foto'), $namaFoto);
            $data['foto'] = $namaFoto;
        }

        // --- upload file ke PUBLIC/uploads/files ---
        if ($request->hasFile('file')) {
            $fileLampiran = $request->file('file');
            $namaFile = time() . '-' . $fileLampiran->getClientOriginalName();
            $fileLampiran->move(public_path('uploads/files'), $namaFile);
            $data['file'] = $namaFile;
        }

        Anggota::create($data);

        return redirect('/anggota');
    }


    public function edit($id)
    {
        $data = Anggota::find($id);
        return view('anggota.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $dataUpdate = [
            'nama'    => $request->nama,
            'jabatan' => $request->jabatan,
            'email'   => $request->email,
            'divisi'  => $request->divisi
        ];

        // --- update foto ---
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $namaFoto = time() . '-' . $file->getClientOriginalName();
            $file->move(public_path('uploads/foto'), $namaFoto);
            $dataUpdate['foto'] = $namaFoto;
        }

        // --- update file ---
        if ($request->hasFile('file')) {
            $fileLampiran = $request->file('file');
            $namaFile = time() . '-' . $fileLampiran->getClientOriginalName();
            $fileLampiran->move(public_path('uploads/files'), $namaFile);
            $dataUpdate['file'] = $namaFile;
        }

        $data = Anggota::find($id);
        $data->update($dataUpdate);

        return redirect('/anggota');
    }

    public function destroy($id)
    {
        $data = Anggota::find($id);
        $data->delete();

        return redirect('/anggota');
    }
}
