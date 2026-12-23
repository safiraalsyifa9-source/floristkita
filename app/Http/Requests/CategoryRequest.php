<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() || $this->user()?->isOwner();
    }

    public function rules(): array
    {
        $id = $this->route('category')?->id;
        return [
            'name' => ['required', 'string', 'max:80', Rule::unique('categories', 'name')->ignore($id)],
            'description' => ['nullable', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:60'],
        ];
    }
}
