<?php

namespace Tests\Unit;

use App\Models\Announcement;
use Tests\TestCase;

class AnnouncementExcerptTest extends TestCase
{
    public function test_excerpt_strips_html_and_limits_length(): void
    {
        $announcement = new Announcement(['body' => '<b>'.str_repeat('a', 300).'</b>']);

        $excerpt = $announcement->excerpt(50);

        $this->assertStringNotContainsString('<b>', $excerpt);
        $this->assertLessThanOrEqual(53, mb_strlen($excerpt));
    }
}
