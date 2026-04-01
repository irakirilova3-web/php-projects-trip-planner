<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTransportRequest extends FormRequest
{
    // Tous les utilisateurs autorisés à appeler cette action peuvent soumettre ce formulaire.
    public function authorize(): bool
    {
        return true;
    }

    // Validation des transports - type, prix et mode de tarification autorisé.
    public function rules(): array
    {
        return [
            'type' => 'required|string',
            'price' => 'required|numeric|min:0',
            'pricing_type' => 'required|in:fixed,per_person',
        ];
    }

    public function messages(): array
    {
        return [
            'type.required' => 'Le type de transport est obligatoire.',
            'price.required' => 'Le prix du transport est obligatoire.',
            'price.min' => 'Le prix du transport ne peut pas être négatif.',
            'pricing_type.in' => 'Le mode de tarification doit être fixed ou per_person.',
        ];
    }
}
