<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class KonsultasiController extends Controller
{
    public function prosesKlikLoket(Request $request)
    {
        // 1. Validasi input yang masuk dari JavaScript
        $request->validate([
            'nama_loket' => 'required|string'
        ]);

        $namaLoket = $request->input('nama_loket');

        // (Opsional) Di sini Anda bisa menambahkan logika PHP untuk mencatat riwayat ke Database MySQL
        // Contoh: RiwayatKlik::create(['loket' => $namaLoket, 'waktu' => now()]);

        try {
            // 2. TEMBAK SERVER AI PYTHON (FastAPI/Flask)
            // Kita asumsikan server Python nanti berjalan di port 5000 dengan endpoint /api/ai-rekomendasi
            $responseKonektorAI = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->post('http://127.0.0.1:5000/api/ai-rekomendasi', [
                'nama_loket' => $namaLoket
            ]);

            // 3. Ambil data respon balik dari Python
            $dataDariAI = $responseKonektorAI->json();

            // 4. Kembalikan hasilnya ke Front-End JavaScript dalam bentuk JSON
            return response()->json([
                'status' => 'success',
                'loket_terdeteksi' => $namaLoket,
                'respon_ai' => $dataDariAI['jawaban_ai'] ?? 'AI tidak memberikan jawaban.'
            ], 200);

        } catch (\Exception $e) {
            // Jika server Python mati atau tidak merespon, tangkap error-nya agar web PHP tidak crash
            Log::error('Koneksi ke AI Gagal: ' + $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Gagal terhubung ke engine AI Python di latar belakang.'
            ], 500);
        }
    }
}