<?php

namespace App\Traits;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait HelperTrait
{
    protected static $sizes = ['photo'  => [320, 320], 'pdf' => [1240, 1754]];

    public static function getSizes($type)
    {
        return collect(self::$sizes)->first(function ($value, $key) use ($type) {
            unset($value);
            return $key == $type;
        }, [320, 320]);
    }

    public function uploadFile(Request $request, $type = 'photo')
    {
        if ($request->hasFile($type)) {
            $image = $request->file($type);
            $extension = $image->extension();

            $file_name = time() . Str::uuid()->toString() . '.' . $extension;
            Storage::disk('local')->putFileAs('public', $image, $file_name);
            return $file_name;

            // if (in_array($extension, ['jpg', 'jpeg', 'png'])) {
            //     [$width, $length] = self::getSizes($type);

            //     $image = Image::make($image)->resize(
            //         $width,
            //         $length,
            //         function ($constraint) {
            //             $constraint->aspectRatio();
            //         }
            //     )->encode('jpg', 80) // Encodes image to jpg with 80% quality
            //         ->encode('data-url'); // encode image to base64

            //     return  $image->getEncoded(); // return string
            // }
        }

        return null;
    }

    public function getGradedPoints(Student $st) 
    {
        $points_count = 0;
        foreach ($st->seniorFourResult as $res) {
            $points_count += $this->GradePointsEquivalent($res->grade);
        }

        foreach ($st->seniorSixResult as $res) {
            $points_count += $this->GradePointsEquivalent($res->grade);
        }

        foreach ($st->primarySevenResult as $res) {
            $points_count += $this->GradePointsEquivalent($res->grade);
        }

        return $points_count;  
    }

    private function GradePointsEquivalent(string $grade) 
    {
        switch ($grade) {
            case 'D1': 
                return 1;
            case 'D2': 
                return 2;
            case 'C3': 
                return 3;
            case 'C4': 
                return 4;
            case 'D5': 
                return 5;
            case 'C6': 
                return 6;
            case 'O': 
                return 7;
            case 'E':
                return 1;
            case 'A':
                return 5;
            case 'B':
                return 4;
            case 'C':
                return 3;
            case 'D':
                return 2;
            case 'F':
                return 0;

            default :
                return 0;
        }

    }

    public function universityPermissions()
    {
        return [
            "update university",
            "update user",
            "create university gallery",
            "update university gallery",
            "delete university gallery",
            "create campus",
            "update campus",
            "delete campus",
            "create faculty",
            "update faculty",
            "delete faculty",
            "create department",
            "update department",
            "create scholarship",
            "update scholarship",
            "delete scholarship",
            "create scholarship eligibility",
            "update scholarship eligibility",
            "delete scholarship eligibility",
            "approve university application",
            "reject university application",
            "admit university application",
            "create course",
            "update course",
            "delete course",
        ];
    }

    public function agentPermissions()
    {
        return [
            "update agent",
            "update user",
            "create agent gallery",
            "update agent gallery",
            "create scholarship",
            "update scholarship",
            "delete scholarship",
            "create scholarship eligibility",
            "update scholarship eligibility",
            "delete scholarship eligibility",
        ];
    }

    public function schoolPermissions()
    {
        return [
            "update high school",
            "update user",
            "create school gallery",
            "update school gallery",
            "delete school gallery",
        ];
    }

    public function studentPermissions()
    {
        return [
            "update student",
            "update user",
            "create result",
            "update result",
            "delete result"
        ];
    }
}
