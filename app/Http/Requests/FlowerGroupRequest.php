<?php

namespace App\Http\Requests;

use App\DTO\FlowerGroupData;
use Illuminate\Foundation\Http\FormRequest;

class FlowerGroupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return ['name' => ['required', 'string', 'max:255']];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Укажите название группы.',
            'name.max' => 'Название не должно превышать :max символов.',
        ];
    }

    public function toData(): FlowerGroupData
    {
        return new FlowerGroupData(name: $this->validated()['name']);
    }
}
