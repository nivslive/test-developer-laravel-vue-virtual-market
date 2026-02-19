<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProdutoRequest extends FormRequest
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
            'codigo' => [
                'sometimes',
                'required',
                'string',
                'max:50',
                Rule::unique('produtos')->ignore($this->route('produto')),
            ],
            'preco' => ['sometimes', 'required', 'numeric', 'min:0'],
            'quantidade_estoque' => ['sometimes', 'required', 'integer', 'min:0'],
            'ativo' => ['boolean'],
        ];
    }
}
