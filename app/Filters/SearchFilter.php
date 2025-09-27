<?php

namespace App\Filters;

use App\Filters\BaseFilter;
use Illuminate\Support\Str;

class SearchFilter extends BaseFilter
{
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

        // prevent search if no value is provided
        $table = $search == '+*' ? '' : $table;

        // match with boolean mode is efficient in partly search
        $sql = '';
        $bindings = [$search];
        switch ($table) {
            case 'users':
                $sql = "(MATCH(users.name) AGAINST (? IN BOOLEAN MODE))";
                $bindings = [$search];
                break;

            case 'log':
                $sql = "(MATCH(log.message) AGAINST (? IN BOOLEAN MODE))";
                $bindings = ["'$search'"];
                break;

            case 'roles':
                $sql = "(MATCH(roles.name) AGAINST (? IN BOOLEAN MODE))";
                $bindings = [$search];
                break;

            case 'permissions':
                $sql = "(MATCH(permissions.name) AGAINST (? IN BOOLEAN MODE))";
                $bindings = [$search];
                break;

            case 'universities':
            case 'schools':
                $sql = "(MATCH(users.name) AGAINST (? IN BOOLEAN MODE))";
                $bindings = [$search];
                break;

            case 'scholarships':
                $sql = "(MATCH(scholarships.name) AGAINST (? IN BOOLEAN MODE))";
                $bindings = [$search];
                break;

            default:
                return $data;
                break;
        }

        // use bindings to prevent sql injection
        $data->builder->whereRaw($sql, $bindings);
        return $data;
    }
}
