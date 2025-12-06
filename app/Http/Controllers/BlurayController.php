<?php

namespace App\Http\Controllers;

use App\Models\Bluray;
use App\Http\Resources\BlurayResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BlurayController extends Controller
{
    /**
     * ===========1================
     * Buat fungsi index yang mengembalikan semua data bluray
     */
    public function index()
    {
        // ambil semua data bluray
        // $blurays = ....
        $Blueray = Bluray::all();

        // return koleksi bluray
        // return ....
        return BlurayResource::collection($Blueray);
    }

    /**
     * ===========2================
     * Buat fungsi store untuk menambahkan data bluray baru
     */
    public function store(Request $request)
    {
        // Request body berisi title, director dan year
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'director' => 'required|string|max:255',
            'year' => 'required|date_format:Y',
        ]);

        if ($validator->fails()) {
            return response()->json([
                // 'success' => false,
                'success' => false,
                // 'errors' => ....
               'errors' => $validator->errors()
            ], 422);
        }

        // Buat data bluray
        // $bluray = ....
        $bluray = BluRay::create([
            'title' => $request->title,
            'director' => $request->director,
            'year' => $request->year,
        ]);

        // return bluray yang dibuat sebagai resource
        // return ....
        return response()->json($bluray, 201);


    }

    /**
     * ===========3================
     * Buat fungsi show untuk menampilkan satu data bluray berdasarkan ID
     */
    public function show(string $id)
    {
        // Cari data bluray berdasarkan ID
        $bluray = BluRay::find($id);

        if (!$bluray) {
            return response()->json([
                // 'success' => false,
                'success' => false,
                // 'message' => ....
                'message' => 'Data blueray tidak ditemukan'
            ], 404);
        }

        // return bluray sebagai resource
        // return ....
        return response()->json($bluray);
    }

    /**
     * ===========4================
     * Buat fungsi update untuk mengubah data bluray yang ada
     */
    public function update(Request $request, string $id)
    {
        // Request body berisi title, director dan year
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'director' => 'required|string|max:255',
            'year' => 'required|date_format:Y',
        ]);

        // Cari data bluray berdasarkan ID
        // $bluray = ....
        $bluray = BluRay::find($id);

        if (!$bluray) {
            return response()->json([
                // 'success' => false,
                'success' => false,
                // 'message' => ....
                'message' => 'Data blueray tidak ditemukan'
            ], 404);
        }


        if ($validator->fails()) {
            return response()->json([
                // 'success' => false,
                'success' => false,
                // 'errors' => ....
                'errors' =>$validator->errors()
            ], 422);
        }

        // Update data bluray
        // $bluray->....
        $bluray->update([
            'title' => $request->title,
            'director' => $request->director,
            'year' => $request->year,
        ]);

        // return bluray yang diupdate sebagai resource
        // return ....
        return response()->json($bluray);
    }

    /**
     * ===========5================
     * Buat fungsi destroy untuk menghapus data bluray
     */
    public function destroy(string $id)
    {
        // Cari data bluray berdasarkan ID
        // $bluray = ....
        $bluray = BluRay::find($id);

        if (!$bluray) {
            return response()->json([
                // 'success' => false,
                'success' => false,
                // 'message' => ....
                'message' => 'Data blueray tidak ditemukan'
            ], 404);
        }

        // Hapus data bluray
        // $bluray->....
        $bluray->delete();

        // return message sukses
        // return ....
        return response()->json([
            'success' => true,
            'message' => 'Data bluray berhasil dihapus'
        ]);
    }
}
