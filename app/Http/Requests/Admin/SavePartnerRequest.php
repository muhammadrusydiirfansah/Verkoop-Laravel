<?php

namespace App\Http\Requests\Admin;

use App\Models\Partner;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SavePartnerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $slug = $this->input('slug');

        if (
            ($slug === null || (is_string($slug) && trim($slug) === ''))
            && is_string($this->input('name'))
        ) {
            $this->merge(['slug' => Str::slug($this->input('name'))]);
        }
    }

    public function rules(): array
    {
        $partner = $this->route('partner');
        $partnerId = $partner instanceof Partner ? $partner->getKey() : null;

        return [
            'name' => ['bail', 'required', 'string', 'max:150'],
            'slug' => [
                'bail',
                'required',
                'string',
                'max:170',
                Rule::unique('partners', 'slug')->ignore($partnerId),
            ],
            'description' => [
                'bail',
                'nullable',
                'string',
                function ($attribute, $value, $fail): void {
                    if (is_string($value) && strlen($value) > 65535) {
                        $fail('Deskripsi tidak boleh melebihi kapasitas kolom database.');
                    }
                },
            ],
            'logo' => ['bail', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'contact' => ['bail', 'nullable', 'string', 'max:255'],
            'url' => [
                'bail',
                'nullable',
                'string',
                'max:255',
                'url',
                'regex:/\Ahttps?:\/\/.+/i',
            ],
            'is_active' => ['bail', 'required', 'boolean'],
        ];
    }
}
