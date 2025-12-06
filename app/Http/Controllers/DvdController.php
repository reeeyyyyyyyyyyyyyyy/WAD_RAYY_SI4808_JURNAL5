<?php

namespace App\Http\Controllers;

use App\Models\Dvd;
use App\Http\Resources\DvdResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DvdController extends Controller
{
    /**
     * ===========1================
     * Buat fungsi index yang mengembalikan semua data dvd
     */
    

    public function index()
    {
        // ambil semua data dvd
        // $dvds = ....
        $dvds = Dvd::all();
    return DvdResource::collection($dvds);
        // return koleksi dvd
        // return ....
    }

    /**
     * ===========2================
     * Buat fungsi store untuk menambahkan data dvd baru
     */
    public function store(Request $request)
    {
        // Request body berisi title, director dan year
        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'director' => 'required',
            'year' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation Error',
                'errors' => $validator->errors(),
                
                // 'success' => false,
                
                // 'errors' => ....

            ], 422);
        }

        // Buat data dvd

        
        // $dvd = ....
        $dvd = Dvd::create($validator->validated());

         return (new DvdResource($dvd))
                ->additional(['message' => 'Dvd created successfully'])
                ->response()
                ->setStatusCode(201);

        // return dvd yang dibuat sebagai resource
        // return ....

    }

    /**
     * ===========3================
     * Buat fungsi show untuk menampilkan satu data dvd berdasarkan ID
     */

    public function show(string $id)
    {
        $dvd = Dvd::find($id);
        if ($dvd) {
            return new DvdResource($dvd);
        } else {
            return response()->json([
                'message' => 'Dvd not found'
            ], 404);
        }
        // Cari data dvd berdasarkan ID
        // $dvd = ....

        if (!$dvd) {
            return response()->json([
                'success' => false,
                'message' => 'Dvd not found',
                // 'success' => false,
                // 'message' => ....
            ], 404);
        }

        // return dvd sebagai resource
        // return ....
        return new DvdResource($dvd);

    }

    /**
     * ===========4================
     * Buat fungsi update untuk mengubah data dvd yang ada
     */
    public function update(Request $request, string $id)
    {
        // Request body berisi title, director dan year
        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|required|string|max:255',
            'director' => 'sometimes|required|string|max:255',
            'year' => 'sometimes|required|integer|min:1900|max:' . date('Y'),
            
        ]);

        // Cari data dvd berdasarkan ID

         $dvd = dvd::find($id);

        if (!$dvd) {
            return response()->json([
                 'success' => false,
                 'message' => 'Dvd not found',
            ], 404);
        }


        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                 'errors' => $validator->errors(),
            ], 422);
        }

        // Update data dvd
         $dvd->update($validator->validated());

        // return dvd yang diupdate sebagai resource
        // return ....
        return (new DvdResource($dvd))
                ->additional(['message' => 'Dvd updated successfully']);
    }

    /**
     * ===========5================
     * Buat fungsi destroy untuk menghapus data dvd
     */
    public function destroy(string $id)
    {
        // Cari data dvd berdasarkan ID
         $dvd = dvd::find($id); 

        if (!$dvd) {
            return response()->json([
                'success' => false,
                'message' => 'Dvd not found',
            ], 404);
        }

        // Hapus data dvd
            $dvd->delete();
        // $dvd->....

        // return message sukses
        return response()->json([
            'message' => 'Dvd deleted successfully',
        ]);
        
        // return ....
    }
}
