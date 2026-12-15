<?php

namespace App\Http\Requests;

use App\Constants\Number;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Validator;

class AdminDashboardProviderReportRequest extends BaseAsyncRequest
{
    public function rules(): array
    {
        return [
            "from_date" => ["required", "date_format:Y-m-d", "before_or_equal:today"],
            "to_date" => ["required", "date_format:Y-m-d", "after_or_equal:from_date", "before_or_equal:today"]
        ];
    }

    public function after(): array
    {
        return [
            function(Validator $validator): void {
                if($validator->errors()->isNotEmpty()){
                    return;
                }

                $fromDate = Carbon::parse($this->input("from_date"));
                $toDate = Carbon::parse($this->input("to_date"));

                if($fromDate->diffInDays($toDate) > Number::MAX_REPORT_DATE_DIFFERENCE){
                    $validator->errors()->add("to_date", "The difference between the dates must not exceed " . Number::MAX_REPORT_DATE_DIFFERENCE . " days.");
                }
            }
        ];
    }
}
