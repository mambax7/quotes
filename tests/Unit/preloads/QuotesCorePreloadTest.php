<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use QuotesCorePreload;

/**
 * Class QuotesCorePreloadTest.
 *
 * @covers \QuotesCorePreload
 */
final class QuotesCorePreloadTest extends TestCase
{
    use \RequiresXoops;

    private QuotesCorePreload $quotesCorePreload;

    /**
     * {@inheritdoc}
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->requiresXoops();

        /** @todo Correctly instantiate tested object to use it. */
        $this->quotesCorePreload = new QuotesCorePreload();
    }

    /**
     * {@inheritdoc}
     */
    protected function tearDown(): void
    {
        parent::tearDown();

        unset($this->quotesCorePreload);
    }

    public function testEventCoreIncludeCommonEnd(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }
}
