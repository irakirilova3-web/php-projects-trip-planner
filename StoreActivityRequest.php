<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreActivityRequest extends FormRequest
{
    // Tous les utilisateurs authentifiés peuvent soumettre ce formulaire.
    public function authorize(): bool
    {
        return true;
    }

    // Validation des activités: le formulaire envoie destination_id,
    // donc on valide explicitement cette clé.
    public function rules(): array
    {
        return [
            'destination_id' => 'required|integer|exists:destinations,id',
            'title'            => 'required|string|max:255',
            'about'            => 'nullable|string',
            'location'         => 'nullable|string|max:255',
            'day'              => 'nullable|date',
            'start_time'       => 'nullable|date_format:H:i',
            'duration_minutes' => 'nullable|integer|min:1',
            'price_per_person' => 'required|numeric|min:0',
        ];
    }

    // Messages d'erreur personnalisés en français.
    public function messages(): array
    {
        return [
            'destination_id.required' => 'La destination est obligatoire.',
            'destination_id.exists'   => 'La destination sélectionnée est invalide.',
            'title.required'          => 'Le titre de l\'activité est obligatoire.',
            'price_per_person.required' => 'Le prix par personne est obligatoire.',
            'price_per_person.min'    => 'Le prix par personne ne peut pas être négatif.',
            'duration_minutes.min'    => 'La durée doit être d\'au moins 1 minute.',
        ];
    }
}
