<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFornecedorRequest extends FormRequest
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
            'nome' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => [
                'sometimes',
                'required',
                'email',
                Rule::unique('fornecedores')->ignore($this->route('fornecedor')),
            ],
            'cnpj' => [
                'sometimes',
                'required',
                'string',
                'max:20',
                Rule::unique('fornecedores')->ignore($this->route('fornecedor')),
            ],
            'ativo' => ['boolean'],
        ];
    }
}
