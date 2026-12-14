<?php

namespace App\Http\Requests;

use App\Enum\Webhook\Type;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PixelForgeWebhookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $type = $this->input('type');

        $rules = [
            "id" => ["required", "unique:webhooks,reference"],
            "type" => ["required", Rule::enum(Type::class)],
            "data'" => ["nullable", "array"],
        ];



        return $rules;
    }
}
