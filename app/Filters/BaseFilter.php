<?php

namespace App\Filters;

use Closure;
use Illuminate\Support\Str;

abstract class BaseFilter
{
    public function handle($request, Closure $next)
    {
        $data = $next($request);

        if (!request()->has($this->fileName())) {
            return $data;
        }
        $value = request()->input($this->fileName());
        return $this->applyFilter($data, $value);
    }

    abstract protected function applyFilter($builder, $value);

    protected function fileName()
    {
        return Str::snake(Str::before(class_basename($this), 'Filter'));
    }
}
