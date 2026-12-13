<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Local videos folder
    |--------------------------------------------------------------------------
    | Every .mp4 / .webm / .mov file in this folder is shown first in
    | "Featured Works". By default it is the "vids" folder this project sits in.
    */
    'videos_path' => env('VIDEOS_PATH', dirname(base_path())),

    'video_extensions' => ['mp4', 'webm', 'mov', 'm4v'],

    /*
    | Optional nicer titles / tags for local files (keyed by file name).
    | Files not listed here still show up, titled from their file name.
    | Set 'hidden' => true to keep a file off the site.
    */
    'video_meta' => [
        'wrxvid.mp4' => ['title' => 'Subaru WRX — Car Edit', 'tag' => 'Car Edit'],
        'FINAL.mp4' => ['title' => 'GTR-R32 — Car Edit', 'tag' => 'Car Edit'],
        'sample.mp4' => ['title' => 'Travel Montage', 'tag' => 'Montage'],
        'Group 3- Finals Alternative TedTalk.mp4' => ['title' => 'TED Talk Type (School Project)', 'tag' => 'Talk / Long-form'],
    ],

    /*
    | Client work posted on social platforms.
    */
    'social_videos' => [
        'https://www.tiktok.com/@djperezzz/video/7692790467611626773',
        'https://www.tiktok.com/@djperezzz/video/7704998051718450453',
        'https://www.tiktok.com/@djperezzz/video/7694952716585504020',
        'https://www.tiktok.com/@djperezzz/video/7674652507280264468',
        'https://www.tiktok.com/@djperezzz/video/7690060748025777428',
        'https://www.tiktok.com/@djperezzz/video/7696467525487349012',
        'https://www.tiktok.com/@djperezzz/video/7698630718766894356',
        'https://www.instagram.com/reel/Ddd5c1FzuhT/',
        'https://www.tiktok.com/@djperezzz/video/7705740312320445717',
    ],

    'profile' => [
        'name' => 'Richard Loquillano',
        'role' => 'Video Editor',
        'location' => 'Philippines',
        'facebook' => 'https://www.facebook.com/chard.loquii/',
        'email' => 'almonterichardaaron@gmail.com',
    ],
];
