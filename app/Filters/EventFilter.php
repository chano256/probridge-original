<?php

namespace App\Filters;

use App\Filters\BaseFilter;

class EventFilter extends BaseFilter
{
    protected function applyFilter($data, $value)
    {
        $data->builder->whereRaw("{$data->context}.event = ?", [$value]);
        return $data;
    }
}
