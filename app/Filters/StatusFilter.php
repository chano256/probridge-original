<?php

namespace App\Filters;

use App\Filters\BaseFilter;

class StatusFilter extends BaseFilter
{
    protected function applyFilter($data, $value)
    {
        $data->builder->whereRaw("{$data->context}.status = ?", [$value]);
        return $data;
    }
}
