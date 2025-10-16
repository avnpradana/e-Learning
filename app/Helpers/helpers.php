<?php

if (!function_exists('getYoutubeId')) {
    function getYoutubeId($url)
    {
        // Ambil ID dari berbagai format URL YouTube
        preg_match('/(?:youtube\.com.*(?:\/|v=)|youtu\.be\/)([^&\n?#]+)/', $url, $matches);
        return $matches[1] ?? null;
    }
}
