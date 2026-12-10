<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class provinceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $wajib = $this->isMethod('patch') ? 'sometimes' : 'required';

        return [
            'code' => [
                $wajib,
                'string',
                'max:10',
                Rule::unique('provinces', 'code')->ignore($this->route('province')),
            ],
            'name' => [
                $wajib,
                'string',
                'max:100',
            ],
        ];
    }
}