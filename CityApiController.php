<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class CityApiController extends Controller
{
    public function getCities($countryId)
    {
        // Récupérer le pays dans ta base
        $country = \App\Models\Countries::findOrFail($countryId);

        // Appel API CountriesNow
        $response = Http::post('https://countriesnow.space/api/v0.1/countries/cities', [
            'country' => $country->country_name,
        ]);

        $json = $response->json();

        // Si data n'est pas un tableau → renvoyer un tableau vide
        if (!isset($json['data']) || !is_array($json['data'])) {
            return response()->json([]);
        }

        // Transformer le format pour ton front
        $cities = collect($json['data'])
            ->map(fn ($city) => [
                'id' => $city,
                'name' => $city,
            ])
            ->values();

        return response()->json($cities);
    }

}