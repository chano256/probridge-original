<?php

namespace App\Filters;

use App\Filters\BaseFilter;

class LogLevelFilter extends BaseFilter
{
    protected function applyFilter($data, $value)
    {
        $data->builder->whereRaw("{$data->context}.level_name = ?", [$value]);
        return $data;
    }
}
