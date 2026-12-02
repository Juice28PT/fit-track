<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            'sex' => ['nullable', 'in:male,female'],
            'age' => ['nullable', 'integer', 'min:10', 'max:120'],
            'height_cm' => ['nullable', 'numeric', 'min:50', 'max:300'],
            'weight_kg' => ['nullable', 'numeric', 'min:20', 'max:500'],
            'activity_level' => ['nullable', 'in:sedentary,light,moderate,active'],
            'goal' => ['nullable', 'in:lose_fat,maintain,muscle_gain'],
            'daily_calorie_target' => ['nullable', 'integer', 'min:800', 'max:10000'],
        ];
    }
}
