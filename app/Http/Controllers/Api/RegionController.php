<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Provinsi;
use App\Models\Kabupaten;
use App\Models\Kecamatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Http;

class RegionController extends Controller
{
    /**
     * Return list of provinces.
     */
    public function provinces()
    {
        $provinces = Provinsi::select('id', 'name')->orderBy('name')->get();
        return Response::json(['status' => 'success', 'data' => $provinces]);
    }

    /**
     * Return list of cities (kabupatens) for a given province.
     */
    public function cities(string $province_id)
    {
        $cities = Kabupaten::where('province_id', $province_id)
            ->select('id', 'full_name as name')
            ->orderBy('full_name')
            ->get();
        return Response::json(['status' => 'success', 'data' => $cities]);
    }

    /**
     * Return list of districts (kecamatans) for a given city.
     */
    public function districts(string $city_id)
    {
        $districts = Kecamatan::where('regency_id', $city_id)
            ->select('id', 'name')
            ->orderBy('name')
            ->get();
        return Response::json(['status' => 'success', 'data' => $districts]);
    }

    /**
     * Return list of villages for a given district.
     * Fetches from dynamic public API with fallback to empty array.
     */
    public function villages(string $district_id)
    {
        try {
            $response = Http::get("https://emsifa.github.io/api-wilayah-indonesia/api/villages/{$district_id}.json");
            if ($response->successful()) {
                $villages = $response->json();
                return Response::json(['status' => 'success', 'data' => $villages]);
            }
        } catch (\Exception $e) {
            // Fallback gracefully
        }
        return Response::json(['status' => 'success', 'data' => []]);
    }
}
