<?php

/*
| Organisation settings for the Quantum Minds portal.
| Edit the text below (or set the matching .env keys) to match the
| organisation's real details.
|
| BUILD_SHA / BUILD_TIME are written by the deploy pipeline. They are not
| shown to visitors; they appear only in the page's <meta name="build-sha">
| tag and the /health endpoint, which the pipeline uses to verify releases.
*/

return [
    'name' => env('APP_NAME', 'Quantum Minds'),
    'organisation' => env('PORTAL_ORGANISATION', 'Quantum Minds'),
    'tagline' => env('PORTAL_TAGLINE', 'Ideas, people and technology working together.'),
    'intro' => 'The Quantum Minds portal is where members, partners and the public find our latest news, notices and documents in one place.',
    'mission' => 'To nurture curious minds and turn ideas into practical solutions that make a difference in our community.',
    'vision' => 'A community where every person has the knowledge, tools and support to innovate.',
    'values' => [
        ['title' => 'Curiosity', 'text' => 'We ask questions, learn continuously and share what we discover.'],
        ['title' => 'Integrity', 'text' => 'We are open, honest and accountable in everything we do.'],
        ['title' => 'Collaboration', 'text' => 'We achieve more by working together with members and partners.'],
        ['title' => 'Impact', 'text' => 'We focus on work that creates real, lasting value.'],
    ],

    'contact' => [
        'email' => env('PORTAL_CONTACT_EMAIL'),
        'phone' => env('PORTAL_CONTACT_PHONE'),
        'location' => env('PORTAL_CONTACT_LOCATION', 'Kampala, Uganda'),
        'hours' => env('PORTAL_CONTACT_HOURS', 'Monday to Friday, 8:00am to 5:00pm'),
    ],

    'version' => env('APP_VERSION', '1.0.0'),
    'build_sha' => env('BUILD_SHA', 'local'),
    'build_time' => env('BUILD_TIME'),

    'resources_disk' => env('RESOURCES_DISK', 'local'),
    'admin_email' => env('ADMIN_EMAIL', 'admin@portal.test'),
    'admin_password' => env('ADMIN_PASSWORD'),
    'categories' => ['General', 'Programmes', 'Events', 'Opportunities', 'Notices'],
    'document_types' => ['Policy', 'Form', 'Guide', 'Report', 'Other'],
];
