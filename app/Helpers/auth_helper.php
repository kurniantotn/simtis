<?php

if (!function_exists('is_admin')) {
    function is_admin(): bool
    {
        return session()->get('role') === 'administrator';
    }
}

if (!function_exists('is_kaupt')) {
    function is_kaupt(): bool
    {
        return session()->get('role') === 'ka_upt';
    }
}

if (!function_exists('is_kadin')) {
    function is_kadin(): bool
    {
        return session()->get('role') === 'kadin';
    }
}

if (!function_exists('is_kabid')) {
    function is_kabid(): bool
    {
        return session()->get('role') === 'kabid';
    }
}

if (!function_exists('is_op')) {
    function is_op(): bool
    {
        return session()->get('role') === 'operator';
    }
}

if (!function_exists('is_adm')) {
    function is_adm(): bool
    {
        return session()->get('role') === 'admin';
    }
}

