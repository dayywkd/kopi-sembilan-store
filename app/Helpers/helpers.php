<?php

if (!function_exists('__trans')) {
    function __trans($id, $en) {
        $locale = session('locale', \Illuminate\Support\Facades\App::getLocale());
        return $locale === 'en' ? $en : $id;
    }
}
