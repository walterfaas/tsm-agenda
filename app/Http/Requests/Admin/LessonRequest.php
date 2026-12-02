<?php

namespace App\Http\Requests\Admin;

use App\Enums\DanceStyle;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LessonRequest extends FormRequest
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
        return [
            'title' => ['required', 'string', 'max:160'],
            'instructor_id' => ['required', 'integer', Rule::exists('instructors', 'id')],
            'dance_style' => ['required', Rule::enum(DanceStyle::class)],
            'lesson_group_id' => ['nullable', 'integer', Rule::exists('lesson_groups', 'id')],
            'location_id' => ['nullable', 'integer', Rule::exists('locations', 'id')],
            'notes' => ['nullable', 'string', 'max:2000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ];
    }
}