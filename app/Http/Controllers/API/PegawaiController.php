<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Service\PegawaiService; // Memanggil namespace Service buatan kita

class PegawaiController extends Controller
{
    protected $pegawaiService;

    public function __construct(PegawaiService $pegawaiService)
    {
        $this->pegawaiService = $pegawaiService;
    }

    // GET: Mengambil semua data pegawai
    public function index()
    {
        return response()->json($this->pegawaiService->getAllPegawai());
    }

    // GET: Mengambil satu data pegawai berdasarkan ID
    public function show($id)
    {
        $pegawai = $this->pegawaiService->getPegawaiById($id);
        return $pegawai ? response()->json($pegawai) : response()->json(['message' => 'Pegawai tidak ditemukan'], 404);
    }

    // POST: Menambah data pegawai baru dengan Validasi
    public function store(Request $request)
    {
        $data = $request->validate([
            'nip' => 'required|numeric|digits_between:8,18|unique:pegawais,nip',
            'nama_lengkap' => 'required|string|min:3|max:100',
            'jabatan' => 'required|string|min:3|max:50',
            'email' => 'required|email|unique:pegawais,email',
        ]);

        $pegawai = $this->pegawaiService->createPegawai($data);
        return response()->json($pegawai, 201);
    }

    // PUT: Mengubah data pegawai berdasarkan ID
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            // Tambahan ','.$id agar saat update data sendiri tidak terkena error 'unique'
            'nip' => 'required|numeric|digits_between:8,18|unique:pegawais,nip,' . $id,
            'nama_lengkap' => 'required|string|min:3|max:100',
            'jabatan' => 'required|string|min:3|max:50',
            'email' => 'required|email|unique:pegawais,email,' . $id,
        ]);

        $pegawai = $this->pegawaiService->updatePegawai($id, $data);
        return $pegawai ? response()->json($pegawai) : response()->json(['message' => 'Pegawai tidak ditemukan'], 404);
    }

    // DELETE: Menghapus data pegawai berdasarkan ID
    public function destroy($id)
    {
        return $this->pegawaiService->deletePegawai($id)
            ? response()->json(['message' => 'Data pegawai berhasil dihapus'])
            : response()->json(['message' => 'Pegawai tidak ditemukan'], 404);
    }
}