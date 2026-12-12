<?php

// ==== MODUL B: DOKTER (Ryu) ====

namespace App\Http\Controllers;

use App\Models\Dokter;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DokterController extends Controller
{
    private $daftarSpesialisasi = ['Internal Medicine', 'Neurosurgery', 'Pediatrics', 'Dermatology'];
    private $daftarHari = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

    public function index()
    {
        $data = Dokter::orderByDesc('id')->get();
        return view('dokter.index', compact('data'));
    }

    public function create()
    {
        return view('dokter.form', [
            'dokter'             => null,
            'daftarSpesialisasi' => $this->daftarSpesialisasi,
            'daftarHari'         => $this->daftarHari,
        ]);
    }

    public function store(Request $request)
    {
        Dokter::create($this->validasi($request));
        return redirect()->route('dokter.index')->with('pesan', 'Doctor added successfully.');
    }

    public function edit(Dokter $dokter)
    {
        return view('dokter.form', [
            'dokter'             => $dokter,
            'daftarSpesialisasi' => $this->daftarSpesialisasi,
            'daftarHari'         => $this->daftarHari,
        ]);
    }

    public function update(Request $request, Dokter $dokter)
    {
        $dokter->update($this->validasi($request, $dokter->id));
        return redirect()->route('dokter.index')->with('pesan', 'Doctor updated successfully.');
    }

    public function destroy(Dokter $dokter)
    {
        $dokter->delete();
        return redirect()->route('dokter.index')->with('pesan', 'Doctor deleted successfully.');
    }

    public function reset()
    {
        Dokter::truncate();
        return redirect()->route('dokter.index')->with('pesan', 'All doctor data has been reset.');
    }

    private function validasi(Request $request, $id = null)
    {
        $data = $request->validate([
            'kode_dokter'   => ['required', 'max:20', Rule::unique('dokter_0004', 'kode_dokter')->ignore($id)],
            'nama_lengkap'  => 'required|max:100',
            'gelar'         => 'nullable|max:50',
            'jenis_kelamin' => 'required|in:Male,Female',
            'sip'           => 'required|max:50',
            'spesialisasi'  => ['required', Rule::in($this->daftarSpesialisasi)],
            'hari_praktik'  => 'nullable|array',
            'email'         => 'nullable|email|max:100',
            'telepon'       => 'required|max:20',
        ], [
            'kode_dokter.unique' => 'This doctor code is already used, please use another one.',
        ]);

        $data['hari_praktik'] = implode(',', $request->input('hari_praktik', []));
        return $data;
    }
}
