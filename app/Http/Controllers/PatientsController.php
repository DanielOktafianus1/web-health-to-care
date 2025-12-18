<?php

namespace App\Http\Controllers;

use App\Models\Patients;
use Illuminate\Http\Request;

class PatientsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi
        $validated = $request->validate([
            'id_user'        => 'required|integer',
            'nama_lengkap'   => 'required|string|max:255',
            'status_keluarga' => 'required|string',
            'jenis_kelamin'  => 'required|string',
            'tanggal_lahir'  => 'required|date',
            'address'        => 'nullable|string|max:255',
        ], [
            'nama_lengkap.required'     => 'Nama lengkap wajib diisi.',
            'status_keluarga.required'  => 'Status keluarga wajib dipilih.',
            'jenis_kelamin.required'    => 'Jenis kelamin wajib dipilih.',
            'tanggal_lahir.required'    => 'Tanggal lahir wajib diisi.',
        ]);

        Patients::create($validated);

        // Redirect jika berhasil
        return back()->with('success', 'Data pasien berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Patients $patients)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Patients $patients)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Validasi
        $validated = $request->validate([
            'id_user'        => 'required|integer',
            'nama_lengkap'   => 'required|string|max:255',
            'status_keluarga' => 'required|string',
            'jenis_kelamin'  => 'required|string',
            'tanggal_lahir'  => 'required|date',
            'address'        => 'nullable|string|max:255',
        ], [
            'nama_lengkap.required'     => 'Nama lengkap wajib diisi.',
            'status_keluarga.required'  => 'Status keluarga wajib dipilih.',
            'jenis_kelamin.required'    => 'Jenis kelamin wajib dipilih.',
            'tanggal_lahir.required'    => 'Tanggal lahir wajib diisi.',
        ]);

        $patient = Patients::findOrFail($id);

        $patient->update($validated);

        // Redirect jika berhasil
        return redirect()->route('profileClient')->with('success', 'Data pasien berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $patient = Patients::findOrFail($id);
        $patient->delete();

        return back()->with('success', 'Data pasien berhasil dihapus!');
    }
}
