<?php

namespace App\Http\Requests\Delete;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Category;

class DeleteCategoryRequest extends FormRequest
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


    protected function prepareForValidation(): void
    {
        $this->merge([
            'category' => $this->route('category'),
        ]);
    }


    public function rules(): array
    {
        return [
            'category' => [
                'required',
                function ($attribute, $category, $fail) {

                    if (!Category::where(['id' => $category->id])->exists()) {
                        $fail('La categoria que intentas eliminar no existe');
                        return;
                    }

                    if ($category->products()->count() > 0) {
                        $fail('No puedes eliminar esta categoria porque tiene productos relacionados');
                    }

                }
            ]
        ];
    }


    public function messages() : array
    {
        return [
            'category.required' => 'No se recibió la categoria'
        ];
    }
}
