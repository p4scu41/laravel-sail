<?php

namespace App\Http\Requests;

use App\Enums\BookStatus;
use App\Http\Requests\Support\FormRequestUtils;
use App\Models\Author;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBookRequest extends FormRequest
{
    use FormRequestUtils;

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
            'author_id' => ['sometimes', 'integer', 'exists:'.Author::class.',id'],
            'title' => 'sometimes|max:255',
            'cover_image' => 'sometimes|max:255|url',
            'description' => 'sometimes|max:255',
            'published_at' => 'sometimes|date_format:Y-m-d',
            'status' => ['sometimes', Rule::enum(BookStatus::class)],
            'meta' => 'sometimes|json',
        ];
    }

    protected function passedValidation()
    {
        $this->merge($this->inputJsonDecode('meta'));
    }
}
