<?php

if (!function_exists('setActive')) {
    function setActive($routes, $class = 'active')
    {
        foreach ((array) $routes as $route) {
            if (request()->routeIs($route)) {
                return $class;
            }
        }
        return '';
    }
}

if (!function_exists('rupiah')) {
    function rupiah($n): string
    {
        $n = (int) round((float) $n);
        return ($n < 0 ? '-' : '') . 'Rp ' . number_format(abs($n), 0, ',', '.');
    }
}
