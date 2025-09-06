<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\Mahasiswa;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Resources\MahasiswaResource;

class MahasiswaController extends Controller
{
public function index(Request $request)
{
    $mahasiswas = Mahasiswa::when($request->q, function ($query) use ($request) {
        $query->where('nama', 'like', '%'.$request->q.'%');
    })->latest()->paginate(5);

    return MahasiswaResource::collection($mahasiswas)
        ->additional([
            'success' => true,
            'message' => 'List Data Mahasiswa',
        ]);
}

public function show($id)
{
    $mahasiswa = Mahasiswa::find($id);
if (!$mahasiswa) {
            return (new MahasiswaResource($mahasiswa))
        ->additional([
            'success' => false,
            'message' => 'Data Mahasiswa Tidak ditemukan',
        ]);
        }
    return (new MahasiswaResource($mahasiswa))
        ->additional([
            'success' => true,
            'message' => 'Detail Data Mahasiswa',
        ]);
}


public function store(Request $request)
{
$validator = Validator::make($request->all(), [
        'nim' => 'required|unique:mahasiswas,nim',
        'nama' => 'required|string|max:255',
        'prodi_id' => 'string|max:10',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => 'Validasi gagal',
            'errors'  => $validator->errors()
        ], 422);
    }
    $mahasiswa = Mahasiswa::create($request->all());

    return (new MahasiswaResource($mahasiswa))
        ->additional([
            'success' => true,
            'message' => 'Data Mahasiswa Berhasil Ditambahkan',
        ]);
}

public function update(Request $request, $id)
{
    $mahasiswa = Mahasiswa::find($id);
if (!$mahasiswa) {
            return (new MahasiswaResource($mahasiswa))
        ->additional([
            'success' => false,
            'message' => 'Data Mahasiswa Tidak ditemukan',
        ]);
        }
    $mahasiswa->update($request->all());

    return (new MahasiswaResource($mahasiswa))
        ->additional([
            'success' => true,
            'message' => 'Data Mahasiswa Berhasil Diupdate',
        ]);
}

public function destroy($id)
{
    $mahasiswa = Mahasiswa::findOrFail($id);
    $mahasiswa->delete();

    // kalau tanpa data:
    return response()->json([
        'success' => true,
        'message' => 'Data Mahasiswa Berhasil Dihapus',
        'data'    => null,
    ]);
}

}
