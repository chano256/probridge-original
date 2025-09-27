<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SystemMetricRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "user_id" => "required|integer|exists:users,id",
            //"user_type" =>"required|in:Agent,University,School,Student",
            "metric_owner" => "required|in:Agent,University,School,Student",
            "session_id" => "required|string",
            "metric_type" => "required|in:totalLoginViews,sessionDuration,userEngagement,userFeedback,applicationSubmissionRate,applicationAcceptanceRate,applicationGenderDemographics,applicationDemographics,studentDropOutRate,studentsPerCourse,studentsPerStakeholder,studentsPerRegion,studentsPerInstitution"
        ];
    }
}
