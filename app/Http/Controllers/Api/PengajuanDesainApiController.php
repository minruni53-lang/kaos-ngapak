<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PengajuanDesain;

class PengajuanDesainApiController extends Controller
{
    public function index()
    {
        $daftar = PengajuanDesain::latest()->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Daftar pengajuan desain',
            'data'    => $daftar,
        ], 200);
    }

    public function show($id)
    {
        $desain = PengajuanDesain::find($id);

        if (! $desain) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Pengajuan desain tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Detail pengajuan desain',
            'data'    => $desain,
        ], 200);
    }
}