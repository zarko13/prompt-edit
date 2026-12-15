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
        $type = $this->input("type");

        $rules = [
            "id" => ["required", "string"],
            "type" => ["required", Rule::enum(Type::class)]
        ];

        if($type === Type::PING->value){
            return $rules;
        }

        $rules["data"] = ["required", "array"];
        $rules["data.object"] = ["required", "array"];
        $rules["data.object.id"] = ["required", "string"];

        if($type === Type::FAILED->value){
            $rules["data.object.error"] = ["required", "array"];
        }

        if($type === Type::SUCCEEDED->value){
            $rules["data.object.image_url"] = ["required", "url:http,https"];
            $rules["data.object.image_url_expires_at"] = ["required", "date"];
            $rules["data.object.completed_at"] = ["required", "date"];
            $rules["data.object.usage"] = ["required", "array"];
            $rules["data.object.rates"] = ["required", "array"];

            foreach(["input_text_tokens", "input_image_tokens", "output_tokens", "reasoning_tokens"] as $field){
                $rules["data.object.usage." . $field] = ["required", "integer", "min:0"];
                $rules["data.object.rates." . $field] = ["required", "string", "numeric", "min:0"];
            }
        }

        return $rules;
    }
}
