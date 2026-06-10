<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class HealthAssistantController extends Controller
{
    public function index()
    {
        return view('health-assistant.index');
    }

    public function consult(Request $request)
    {
        $symptom = $request->input('symptom');

        // Mapping symptom ke kategori obat dan rekomendasi
        $recommendations = $this->getRecommendations($symptom);

        // Cari produk yang relevan berdasarkan indikasi ATAU kategori yang disarankan
        $products = Product::with('category')
            ->where(function ($q) use ($symptom, $recommendations) {
                $q->where('indication', 'like', "%{$symptom}%")
                  ->orWhere('description', 'like', "%{$symptom}%")
                  ->orWhereHas('category', function($query) use ($recommendations) {
                      if (!empty($recommendations['categories'])) {
                          $query->whereIn('name', $recommendations['categories']);
                      }
                  });
            })
            ->limit(6)
            ->get();

        return response()->json([
            'success' => true,
            'symptom' => $symptom,
            'recommendations' => $recommendations,
            'products' => $products,
        ]);
    }

    private function getRecommendations($symptom)
    {
        $symptomMap = [
            'demam' => [
                'advice' => 'Untuk demam, Anda dapat menggunakan obat penurun panas seperti parasetamol atau ibuprofen. Istirahat cukup dan minum banyak air.',
                'warning' => 'Jika demam berlangsung lebih dari 3 hari atau disertai gejala berat, segera konsultasi ke dokter.',
                'categories' => ['Analgesik & Antipiretik', 'Suplemen Daya Tahan Tubuh'],
            ],
            'batuk' => [
                'advice' => 'Untuk batuk, Anda dapat menggunakan obat batuk dengan ekspektoran atau penekan batuk.',
                'warning' => 'Batuk terus-menerus lebih dari 2 minggu perlu konsultasi dokter untuk pemeriksaan lebih lanjut.',
                'categories' => ['Obat Batuk & Pilek', 'Suplemen Pernapasan'],
            ],
            'pilek' => [
                'advice' => 'Untuk pilek, gunakan obat flu dengan dekongestan untuk melegakan hidung. Minum banyak air hangat.',
                'warning' => 'Jika pilek disertai demam tinggi atau sulit bernapas, konsultasi ke dokter.',
                'categories' => ['Obat Batuk & Pilek', 'Vitamin & Mineral'],
            ],
            'sakit kepala' => [
                'advice' => 'Untuk sakit kepala, gunakan analgesik seperti parasetamol atau ibuprofen. Coba kompres dahi dengan air dingin.',
                'warning' => 'Sakit kepala yang sangat berat atau berulang perlu pemeriksaan medis lebih lanjut.',
                'categories' => ['Analgesik & Antipiretik'],
            ],
            'diare' => [
                'advice' => 'Untuk diare, gunakan obat anti-diare dan jangan lupa rehidrasi dengan elektrolit. Hindari makanan berat.',
                'warning' => 'Diare lebih dari 3 hari atau dengan darah perlu segera konsultasi dokter.',
                'categories' => ['Obat Pencernaan', 'Oralit & Elektrolit'],
            ],
            'mual' => [
                'advice' => 'Untuk mual, hindari makanan berlemak. Anda dapat menggunakan obat anti-mual atau minum jahe hangat.',
                'warning' => 'Mual berkelanjutan perlu konsultasi dokter untuk diagnosis lebih lanjut.',
                'categories' => ['Obat Pencernaan'],
            ],
            'asam lambung' => [
                'advice' => 'Untuk asam lambung, hindari makanan pedas dan asam. Gunakan antasida atau penghambat asam lambung.',
                'warning' => 'Gejala berkelanjutan perlu evaluasi dokter untuk mencegah komplikasi.',
                'categories' => ['Obat Pencernaan', 'Suplemen Lambung'],
            ],
            'alergi' => [
                'advice' => 'Untuk alergi, hindari alergen dan gunakan antihistamin. Terapkan pola hidup bersih.',
                'warning' => 'Reaksi alergi berat seperti kesulitan bernapas adalah keadaan darurat medis.',
                'categories' => ['Obat Alergi', 'Antihistamin'],
            ],
        ];

        $lowercaseSymptom = strtolower($symptom);
        
        foreach ($symptomMap as $key => $data) {
            if (strpos($lowercaseSymptom, $key) !== false) {
                return $data;
            }
        }

        return [
            'advice' => 'Untuk keluhan Anda, silakan konsultasi dengan dokter atau apoteker kami untuk mendapatkan rekomendasi obat yang tepat.',
            'warning' => 'Selalu konsultasi dengan profesional kesehatan sebelum menggunakan obat baru.',
            'categories' => [],
        ];
    }
}
