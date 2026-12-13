<?php

namespace App\Http\Requests;


class UserGenerationDashboardStatsRequest extends BaseAsyncRequest
{
    public function rules(): array
    {
        return [
            "from_date" => ["required", "date_format:Y-m-d", "before_or_equal:today"],
            "to_date" => ["required", "date_format:Y-m-d", "after_or_equal:from_date", "before_or_equal:today"]
        ];
    }
}
