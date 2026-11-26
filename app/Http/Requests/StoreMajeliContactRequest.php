<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validation des demandes envoyées depuis le formulaire de majeliconnect.com.
 */
class StoreMajeliContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        // L'accès est déjà contrôlé par le middleware VerifyMajeliApiKey.
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:200'],
            'phone' => ['required', 'string', 'max:40'],
            'company' => ['nullable', 'string', 'max:150'],
            'request_type' => ['required', 'in:projet,intervention,formation'],
            'selected_plan' => ['nullable', 'string', 'max:100'],
            'budget_range' => ['nullable', 'string', 'max:50'],
            'equipment_count' => ['nullable', 'string', 'max:50'],
            'urgency' => ['nullable', 'string', 'max:50'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'full_name' => 'nom complet',
            'email' => 'email',
            'phone' => 'téléphone',
            'request_type' => 'type de demande',
            'message' => 'message',
        ];
    }
}
