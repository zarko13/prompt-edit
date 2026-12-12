<?php

namespace App\Repositories;

use Exception;
use Illuminate\Http\JsonResponse;

class ServiceResponse
{
    public function __construct(
        public mixed $errors = null,
        public mixed $data = [],
    ) {}

    public function throwExceptionWithErrorMessages(): never
    {
        throw new Exception($this->convertErrorsToString());
    }

    public function convertErrorsToString(): string
    {
        return implode('.', $this->errors ?? []);
    }

    public function toAsyncResponse(): JsonResponse
    {
        return response()->json($this->toAPIResponse(), $this->errors ? 422 : 200);
    }

    public function toAPIResponse(): mixed
    {
        return $this->errors ?: $this->data;
    }

    public function returnOrFail(): self
    {
        if ($this->errors) {
            $this->throwExceptionWithErrorMessages();
        }

        return $this;
    }
}
