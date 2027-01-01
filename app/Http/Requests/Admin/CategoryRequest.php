<?php

namespace App\Http\Requests\Admin;

use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
    public function rules(): array
    {
        $unique = Rule::unique('categories', 'name');
        $category = $this->route('category');
        if ($category instanceof Category) {
            $unique->ignore($category);
        }

        return [
            'name' => ['required', 'string', 'max:26', $unique],
            'image' => ['nullable', 'string', 'max:255'],
        ];
    }
}
