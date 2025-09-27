<?php

namespace App\Filters;

use App\Filters\BaseFilter;

class UserTypesFilter extends BaseFilter
{
    protected function applyFilter($data, $value)
    {
        $data->builder->whereRaw("{$data->context}.user_types = ?", [$value]);
        return $data;
    }
}
