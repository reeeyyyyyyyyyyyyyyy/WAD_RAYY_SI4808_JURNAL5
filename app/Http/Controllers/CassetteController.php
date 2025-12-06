<?php

namespace App\Http\Controllers;

use App\Models\Cassette;
use App\Http\Resources\CassetteResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CassetteController extends Controller
{
    /**
     * ===========1================
     * Buat fungsi index yang mengembalikan semua data cassette
     */
    public function index()
    {
        // ambil semua data cassette
        // $cassettes = ....
        $cassette = Cassette::all();

        // return koleksi cassette
        // return ....
        return CassetteResource::collection($cassette);
    }

    /**
     * ===========2================
     * Buat fungsi store untuk menambahkan data cassette baru
     */
    public function store(Request $request)
    {
        // Request body berisi title, artist dan year
        $validator = Validator::make($request->all(), [
            
        ]);

        if ($validator->fails()) {
            return response()->json([
                // 'success' => false,
                'message' => 'Please check your request',
                // 'errors' => ....
                'error' => $validator->errors()
            ], 422);
        }

        // Buat data cassette
        // $cassette = ....
        $cassette = Cassette::create($validator->validated());

        // return cassette yang dibuat sebagai resource
        // return ....
        return (new CassetteResource($cassette))
        ->additional(['message' => 'Cassette created succesfully'])
        ->response()
        ->setStatusCode(201);


    }

    /**
     * ===========3================
     * Buat fungsi show untuk menampilkan satu data cassette berdasarkan ID
     */
    public function show(string $id)
    {
        // Cari data cassette berdasarkan ID
        // $cassette = ....
        $cassette = Cassette::find($id);

        if (!$cassette) {
            return response()->json(['message' => 'Cassette not found'
                // 'success' => false,
                // 'message' => ....
            ], 404);
        }

        // return cassette sebagai resource
        // return ....
        return new CassetteResource($Cassette);
    }

    /**
     * ===========4================
     * Buat fungsi update untuk mengubah data cassette yang ada
     */
    public function update(Request $request, string $id)
    {
        // Request body berisi title, artist dan year
        $validator = Validator::make($request->all(), [
            
        ]);

        // Cari data cassette berdasarkan ID
        // $cassette = ....
        $cassette - Cassette::find($id);

        if (!$cassette) {
            return response()->json(['message' => 'Cassette not found'
                // 'success' => false,
                // 'message' => ....
                
            ], 404);
        }


        if ($validator->fails()) {
            return response()->json([
                // 'success' => false,
                // 'errors' => ....
                'mesagge' => 'Please check your request ',
                "errors" =>$vallidator->errors()
            ], 422);
        }

        // Update data cassette
        // $cassette->....

        $cassette->update(validator->validated());

        // return cassette yang diupdate sebagai resource
        // return ....
        return (new CassetteResource($Cassette))
        ->additional(['message' => 'Cassette created succesfully'])
        ->response()
        ->setStatusCode(200);
    }

    /**
     * ===========5================
     * Buat fungsi destroy untuk menghapus data cassette
     */
    public function destroy(string $id)
    {
        // Cari data cassette berdasarkan ID
        // $cassette = ....
        $cassette = Cassette::find($id);

        if (!$cassette) {
            return response()->json(['message' => 'Cassette not found'
                // 'success' => false,
                // 'message' => ....
            ], 404);
        }

        // Hapus data cassette
        // $cassette->....
        cassette->delete();

        // return message sukses
        // return ....
        return response()->jshon(['message' => 'Cassette created succesfully'], 200);
    }
}
