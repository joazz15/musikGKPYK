<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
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
     */
    public function rules(): array
    {
        $rules = [
            'phone' => [
                'required',
                'string',
                'max:20',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
        ];

        // Hanya admin yang bisa mengubah nama
        if ($this->user()->role === 'admin') {
            $rules['name'] = ['required', 'string', 'max:255'];
        }

        return $rules;
    }

    /**
     * Prepare the data for validation.
     * Normalisasi nomor HP Indonesia ke format 62XXXXXXXXXXX
     */
    protected function prepareForValidation()
    {
        if ($this->has('phone')) {
            $phone = preg_replace('/[^0-9]/', '', $this->input('phone')); // hapus karakter non-digit
            if (substr($phone, 0, 1) === '0') {
                $phone = '62' . substr($phone, 1);
            }
            $this->merge([
                'phone' => $phone,
            ]);
        }
    }
}