<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PaiementRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'commande_id' => 'required|integer',
            'statut' => 'required|string',
            'mode_paiement' => 'required|string',
            'stock' => 'required|integer',
            'montant_payé' => 'required|decimal:2',
            'date_paiement' => 'required|date'
            
        ];
    }
}
