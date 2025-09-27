<?php

namespace App\Filters;

use App\Filters\BaseFilter;

class AuditableIdFilter extends BaseFilter
{
    protected function applyFilter($data, $value)
    {
        $data->builder->whereRaw("{$data->context}.auditable_id = ?", [$value]);
        return $data;
    }
}
