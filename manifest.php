<?php
header('Content-Type: application/manifest+json');
echo json_encode([
    "name" => "University Management System",
    "short_name" => "UTMS",
    "lang" => "en",
    "dir" => "ltr",
    "display" => "standalone",
    "orientation" => "any",
    "start_url" => "/",
    "scope" => "/",
    "background_color" => "#ffffff",
    "theme_color" => "#a5aca1",
    "icons" => [
        [
            "src" => "/icons/university.png",
            "sizes" => "192x192",
            "type" => "image/png"
        ],
        [
            "src" => "/icons/university.png",
            "sizes" => "512x512",
            "type" => "image/png"
        ]
    ]
]);
