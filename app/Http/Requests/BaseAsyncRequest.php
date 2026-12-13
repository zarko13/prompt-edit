<?php

namespace App\Http\Requests;

use App\Repositories\ServiceResponse;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class BaseAsyncRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function failedValidation(Validator $validator): never
    {
        throw new HttpResponseException(
            (new ServiceResponse(errors: array_values($validator->errors()->all())))->toAsyncResponse()
        );
    }
}
