<?php

namespace App\Helper;

use Illuminate\Support\Str;

if (!function_exists('generate_job_url_slug')) {

    function generate_job_url_slug(string $jobTitle): string
    {
        $randomAlphaNumeric = Str::random(16);
        $slugPrepared = "$jobTitle-$randomAlphaNumeric";
        $slug = Str::slug($slugPrepared);
        return $slug;
    }
}
