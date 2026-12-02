<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class NotificationCampaignRequest extends FormRequest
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
            'title' => ['required', 'string', 'max:120'],
            'body' => ['required', 'string', 'max:500'],
            'url' => ['nullable', 'url', 'max:255'],
            'send_now' => ['sometimes', 'boolean'],
            'scheduled_at' => ['nullable', 'date', 'required_unless:send_now,true'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'send_now' => $this->boolean('send_now'),
        ]);
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'scheduled_at.required_if' => 'Kies een tijdstip of vink “direct versturen” aan.',
        ];
    }
}