<?php

namespace Palmans\Tracker\Tests;

use PHPUnit\Framework\Attributes\Test;

class TrackerServiceProviderTest extends TestBase
{
    #[Test]
    public function it_registers_the_tracker_service()
    {
        $this->assertInstanceOf(
            'Palmans\Tracker\Tracker',
            $this->app['tracker']
        );
    }

    #[Test]
    public function it_allows_access_via_helper()
    {
        $this->assertInstanceOf(
            'Palmans\Tracker\Tracker',
            app('tracker')
        );
    }
}
