<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
class SiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    $data = Siswa::with('kelas')->get();

        return view('siswa.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('siswa.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|integer',
            'id_kelas' => 'required',
            'nama' => 'required',
            'jenis_kelamin' => 'required',
            'alamat' => 'required',
            'no_telephone' => 'required',
        ]);

        Siswa::create([
            'nis' => $request->nis,
            'id_kelas' => $request->id_kelas,
            'nama' => $request->nama,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat' => $request->alamat,
            'no_telephone' => $request->no_telephone,
        ]);

        return redirect()
            ->route('siswa.index')
            ->with('success', 'Siswa berhasil ditambahkan');
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $siswa = siswa::findOrFail($id);
        return view('siswa.edit', compact('siswa'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nis' => 'required',
            'id_kelas' => 'required',
            'nama' => 'required',
            'jenis_kelamin' => 'required',
            'alamat' => 'required',
            'no_telephone' => 'required'
        ]);

        $siswa = siswa::findOrFail($id);
        $siswa->update([
            'nis' => $request->nis,
            'id_kelas' => $request->id_kelas,
            'nama' => $request->nama,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat' => $request->alamat,
            'no_telephone' => $request->no_telephone
        ]);


        return redirect('/')
            ->with('success', 'Data kelas berhasil diupdate');
            }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
    $siswa = siswa::findOrFail($id);
    $siswa->delete();

    return redirect()->route('siswa.index')
        ->with('success', 'Data kelas berhasil dihapus');
    }
}
