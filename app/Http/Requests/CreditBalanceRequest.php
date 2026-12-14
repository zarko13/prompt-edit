<?php

namespace App\Http\Requests;

class CreditBalanceRequest extends BaseAsyncRequest
{
    public function rules(): array
    {
        return [
            "amount" => ["required", "numeric", "gt:0"]
        ];
    }
}
