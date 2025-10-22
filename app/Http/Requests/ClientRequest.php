<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ClientRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "nom"=>'required |string|max:50',
            "prenom"=>'required |string|max:50',
            "telephone"=>'required |string|max:9 |unique:clients,telephone',
            'adresse' => 'required|string|max:50',
            'cni' => 'required|string|max:11|unique:clients,cni',




        ];
    }
    public  function messages():array{
            return [
                'nom.required' => 'Le nom est obligatoire.',
            'prenom.required' => 'Le prénom est obligatoire.',
            'telephone.required' => 'Le numéro de téléphone est obligatoire.',
            'telephone.unique' => 'Ce numéro est déjà utilisé.',
            'cni.required' => 'La CNI est obligatoire.',
            'cni.unique' => 'Cette CNI est déjà utilisée.',
            ];
        }
    
     
}
