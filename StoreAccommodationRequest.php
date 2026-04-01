<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAccommodationRequest extends FormRequest
{
    // Tous les utilisateurs autorisés à appeler cette action peuvent soumettre ce formulaire.
    public function authorize(): bool
    {
        return true;
    }

    // Validation des hébergements, y compris la règle nights >= 1 demandée.
    public function rules(): array
    {
        return [
            'title' => 'required|string',
            'price_per_night' => 'required|numeric|min:0',
            'nights' => 'required|integer|min:1',
            'capacity' => 'required|integer|min:1',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Le titre de l\'hébergement est obligatoire.',
            'price_per_night.required' => 'Le prix par nuit est obligatoire.',
            'price_per_night.min' => 'Le prix par nuit ne peut pas être négatif.',
            'nights.required' => 'Le nombre de nuits est obligatoire.',
            'nights.min' => 'Le nombre de nuits doit être au moins de 1.',
            'capacity.required' => 'La capacité est obligatoire.',
            'capacity.min' => 'La capacité doit être au moins de 1.',
        ];
    }
}
