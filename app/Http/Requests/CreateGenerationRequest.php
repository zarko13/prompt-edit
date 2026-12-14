<?php

namespace App\Http\Requests;

use App\Constants\Number;
use App\Enum\Generation\Quality;
use App\Enum\Generation\Size;
use Illuminate\Validation\Rule;

class CreateGenerationRequest extends BaseAsyncRequest
{
    public function rules(): array
    {
        return [
            "prompt" => ["required", "string", "max:" . Number::MAX_CHARS],
            "size" => ["required", Rule::enum(Size::class)],
            "quality" => ["required", Rule::enum(Quality::class)],
            "reference_images" => ["present", "array", "min:0", "max:". Number::MAX_REFERENCE_IMAGES],
            "reference_images.*" => ["required", "url"]
        ];
    }
}
