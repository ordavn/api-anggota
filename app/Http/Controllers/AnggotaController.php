<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;

class AnggotaController extends Controller
{
    // GET
    public function index()
    {
        return response()->json(Anggota::all());
    }

    //POST
    public function store(Request $request)
    {
        $anggota = Anggota::create($request->all());
        return response()->json([
            'status' => 'success',
            'message' => 'Anggota created successfully',
            'data' => $anggota
        ]);
    }

    //GET (Specific Member)
    public function show(Anggota $anggota)
    {
        return response()->json($anggota);
    }

    //PUT
    public function update(Request $request, Anggota $anggota)
    {
        $anggota->update($request->all());
        return response()->json([
            'status' => 'success',
            'message' => 'Anggota updated successfully',
            'data' => $anggota
        ]);
    }

    //DELETE
    public function destroy(Anggota $anggota)
    {
        $anggota->delete();
        return response()->json([
            'status' => 'success',
            'message' => 'Anggota deleted successfully'
        ]);
    }
}
