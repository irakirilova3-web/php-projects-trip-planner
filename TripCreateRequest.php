<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TripCreateRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        // Sur la création d'un voyage, pays/ville sont requis.
        // Sur la mise à jour, ils restent optionnels pour ne pas bloquer le formulaire d'édition.
        $isStore = $this->isMethod('post');

        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'starts_at' => 'required|date',
            'ends_at' => 'required|date|after_or_equal:starts_at',
            'people_count' => 'required|integer|min:1',
            'country_id' => ($isStore ? 'required' : 'nullable') . '|integer|exists:countries,country_id',
            'city_name' => ($isStore ? 'required' : 'nullable') . '|string|max:255',
            'destinations' => 'nullable|array',
        ];
    }

    public function messages(): array
    {
        return [
            'ends_at.after_or_equal' => 'La date de fin ne peut pas être antérieure à la date de début.',
            'title.required' => 'Le titre est obligatoire.',
            'description.required' => 'La description est obligatoire.',
            'country_id.required' => 'Le pays est obligatoire.',
            'country_id.exists' => 'Le pays sélectionné est invalide.',
            'city_name.required' => 'La ville est obligatoire.',
        ];
    }
}