<?php

namespace App\Http\Requests\Admin;

use App\Models\Instructor;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class InstructorRequest extends FormRequest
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
            'profile_one_name' => ['nullable', 'string', 'max:80'],
            'profile_two_name' => ['nullable', 'string', 'max:80'],
            'profile_one_image' => ['nullable', 'image', 'max:10240'],
            'profile_two_image' => ['nullable', 'image', 'max:10240'],
            'remove_profile_one' => ['sometimes', 'boolean'],
            'remove_profile_two' => ['sometimes', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $hasUpload = $this->hasFile('profile_one_image') || $this->hasFile('profile_two_image');

            if ($hasUpload && ! extension_loaded('gd') && ! extension_loaded('imagick')) {
                $message = 'De server mist de PHP-extensie GD (of Imagick). Profielfoto’s kunnen hier nog niet worden verwerkt — vraag hosting om php-gd in te schakelen.';
                $validator->errors()->add('profile_one_image', $message);

                return;
            }

            if ($this->hasFile('profile_one_image') && ! $this->filled('profile_one_name')) {
                $validator->errors()->add('profile_one_name', 'Vul een naam in bij de eerste profielfoto.');
            }

            if ($this->hasFile('profile_two_image') && ! $this->filled('profile_two_name')) {
                $validator->errors()->add('profile_two_name', 'Vul een naam in bij de tweede profielfoto.');
            }

            if (Instructor::composeDisplayName($this->input('profile_one_name'), $this->input('profile_two_name')) === '') {
                $validator->errors()->add('profile_one_name', 'Vul minstens één docentnaam in.');
            }
        });
    }

    /**
     * @return array<string, mixed>
     */
    public function instructorAttributes(): array
    {
        $profileOneName = $this->filled('profile_one_name') ? trim($this->string('profile_one_name')) : null;
        $profileTwoName = $this->filled('profile_two_name') ? trim($this->string('profile_two_name')) : null;

        return [
            'profile_one_name' => $profileOneName,
            'profile_two_name' => $profileTwoName,
            'name' => Instructor::composeDisplayName($profileOneName, $profileTwoName),
            'sort_order' => $this->integer('sort_order'),
        ];
    }
}
