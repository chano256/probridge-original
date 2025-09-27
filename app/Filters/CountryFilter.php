<?php

namespace App\Filters;

use App\Filters\BaseFilter;

class CountryFilter extends BaseFilter
{
    protected function applyFilter($data, $value)
    {
        $data->builder->whereRaw("{$data->context}.country_id = ?", [$value]);
        return $data;
    }
}
