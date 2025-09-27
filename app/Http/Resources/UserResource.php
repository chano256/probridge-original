<?php

namespace App\Http\Resources;

use App\Models\Agent;
use App\Models\HighSchool;
use App\Models\Student;
use App\Models\University;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $bio = [];
        switch ($this->user_types) {
            case 'University':
                $bio = University::whereUserId($this->id)->first()->bio;
                break;

            case 'Student':
                $bio = Student::whereUserId($this->id)->first()->bio;
                break;

            case 'Agent':
                $bio = Agent::whereUserId($this->id)->first()->bio;
                break;

            case 'School':
                $bio = HighSchool::whereUserId($this->id)->first()->bio;
                break;

            default:
                break;
        }

        $arr =  [
            "id" => $this->id,
            "name" => $this->name,
            "email" => $this->email,
            "primary_contact" => $this->primary_contact,
            "secondary_contact" => $this->secondary_contact,
            "address" => $this->address,
            "photo" => $this->photo ? Storage::url($this->photo) : null,
            "user_type" => $this->user_types,
            "updated_at" => $this->updated_at,
            "created_at" => $this->created_at,
            "status" => $this->status,
            "user_roles" => $this->getRoleNames(),
            "user_permissions" => $this->getPermissionNames(),
            "bio" => $bio,
            "fully_authenticated" => $this->fully_authenticated,
            "parent" => $this->parent,
            "children" => $this->children,
            "finance_settings" => $this->financeSetting,
            "gender" => $this->gender,
            "date_of_birth" => $this->date_of_birth,
            "current_address" => $this->current_address,
            "home_address" => $this->home_address,
            "wallpaper" => $this->wallpaper ? Storage::url($this->wallpaper) : null
        ];

        if ($this->user_types =='University') {
            $univ = University::whereUserId($this->id)->first();
            $arr['university_id'] =  $univ->id;
            $arr['code'] = $univ->code;
            $arr['year_of_establishment'] = $univ->year_of_establishment;
            $arr['registration_number'] = $univ->registration_number;
            $arr['status'] = $univ->status;
            $arr['mission'] = $univ->mission;
            $arr["vision"] = $univ->vision;
            $arr["about_us"] = $univ->about_us;
            $arr["faculties"] = $univ->faculty ? $univ->faculty->map(function ($faculty) {
                return [
                    "id" => $faculty->id,
                    "accredited_school" => $faculty->accreditedSchool->name
                ];
            }) : [];
            $arr['latitude'] =  $univ->latitude;
            $arr['longitude'] = $univ->longitude;
            $arr['number_of_annual_intake']= $univ->number_of_annual_intake;
            $arr['motto']= $univ->motto;
        }

        if ($this->user_types =='School') {
            $sch = HighSchool::whereUserId($this->id)->first();
            $arr['school_id'] =  $sch->id;
            $arr['motto'] = $sch->motto;

            $arr['year_of_registration'] = $sch->year_of_registration;
            $arr['vision'] = $sch->vision;
            $arr['mission'] = $sch->mission;
            $arr['about_us'] = $sch->about_us;
            $arr["bio"] =  $sch->bio ? $sch->bio->only(
                "school_type",
                "School_gender",
                "religious_affiliation",
                "level",
                "population",
                "description",
                "no_of_s4_candidates",
                "no_of_s6_candidates",
                "intake_number",
                "lot_number",
                "website",
                'intake_number',
                'affiliated_body'
            ) : [];
        }

        if ($this->user_types =='Student') {
            $st = Student::whereUserId($this->id)->first();
            $arr['student_id'] =  $st->id;
            $arr["p7_results"] = $st->primarySevenResult->each->only('subject','grade');
            $arr["s4_results"] = $st->seniorFourResult->each->only('subject','grade');
            $arr["s6_results"] = $st->seniorSixResult->each->only('subject','grade');
            $arr["attachents"] = $st->attachment;
            $arr["bio"] = $st->bio;
            $arr["national_id"] = $st->national_id;
            $arr["occupation"] = $st->occupation;
            $arr["career_choices"] = $st->careerChoice;
        }

        if ($this->user_types =='Agent') {
            $ag = Agent::whereUserId($this->id)->first();
            $arr['agent_id'] =  $ag->id;
            $arr["national_id"] = $ag->national_id;
            $arr['type'] = $ag->type;
            $arr["company_name"] = $ag->company_name;
            $arr["registration_number"] = $ag->registration_number;
            $arr["religious_affiliation"] =  $ag->religious_affiliation;
            $arr["speciality"] = $ag->speciality;
            $arr['year_of_establishment'] = $ag->year_of_establishment;
            $arr["about"] = $ag->about;
            $arr["region"] = $ag->region;
            $arr["no_of_students"] = $ag->noOfStudents();
            $arr["no_of_schools"] = $ag->noOfSchools();
            $arr["students"] = $ag->students ? $ag->students->map(function ($student) {
                return [
                    'id' => $student->id,
                    'name' => $student->user->name,
                ];
            }) : [];
            $arr["schools"] = $ag->students ? $ag->students->map(function ($student) {
                return [
                    'id' => $student->id,
                    'name' => $student->user->name,
                ];
            }) : [];
        }
        return $arr;
    }
}
