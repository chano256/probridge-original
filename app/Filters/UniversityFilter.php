<?php

namespace App\Filters;

use App\Filters\BaseFilter as Filters;
use App\Models\University;
use Illuminate\Support\Str;

class UniversityFilter extends Filters
{
    /**
     * Registered filters to operate upon.
     *
     * @var array
     */
    protected $filters = ['active', 'startDate', 'endDate', 'branch', 'status'];

    public function active($status)
    {
        if (isset($status)) {
            $status = ($status == 'true') ? 'active' : 'inactive';
            // return $this->builder->whereStatus($status);
        }
    }


    protected function startDate($date)
    {
        if (isset($date)) {
            // return $this->builder->where('date', ">=", $date);
        }
    }


    protected function endDate($date)
    {
        if (isset($date)) {
            // return $this->builder->where('date', "<=", $date);
        }
    }

    protected function branch($branch)
    {
        if (isset($branch)) {
            // return $this->builder->whereHas(
            //     'branch',
            //     function ($query) use ($branch) {
            //         return $query->where('prefix', '=', $branch);
            //     }
            // );
        }
    }

    public function status($status)
    {
        if (isset($status)) {
            if ($status == 'blocked') {
                // $max_login_attempts = InstitutionSettings::first()->max_failed_login_count;
                // return $this->builder->where('failed_login_count', '>', $max_login_attempts);
            }
            // return $this->builder->where('users.status', $status);
        }
    }

    protected function applyFilter($data, $value)
    {
        $table = $data->context;

        // replace special characters to prevent sql errors allowing only numbers, letters with spaces
        $safe_string = preg_replace('/[^a-zA-Z0-9\s\-]/', '', $value);

        // escape hyphens
        if (Str::contains($safe_string, '-')) {
            $safe_string = "'\\\"{$safe_string}\\\"'";
        }

        //tokenize search value for fulltext search
        //string must always start with + and ends with *
        // this is because users know what they want at start (+) but dont after that (*)
        $search = Str::start(str_replace(' ', ' +', $safe_string), '+') . "*";

        // match with boolean mode is efficient in partly search
        $sql = '';
        $bindings = [$search];
        switch ($table) {
            case 'users':
                $sql = "MATCH(users.name) AGINST (? IN BOOLEAN MODE)";
                $bindings = [$search];
                break;

            default:
                # code...
                break;
        }

        // use bindings to prevent sql injection
        $data->builder->whereRaw($sql, $bindings);
        return $data;
    }
}
