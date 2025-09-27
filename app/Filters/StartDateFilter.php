<?php

namespace App\Filters;

use App\Filters\BaseFilter;

class StartDateFilter extends BaseFilter
{
    protected function applyFilter($data, $value)
    {
        $data->builder->whereRaw("{$data->context}.created_at <= ?", [$value]);
        return $data;
    }
}
