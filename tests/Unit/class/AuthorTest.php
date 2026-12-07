<?php

declare(strict_types=1);

namespace Tests\Unit\XoopsModules\Quotes;

use PHPUnit\Framework\TestCase;
use XoopsModules\Quotes\Author;

/**
 * Class AuthorTest.
 *
 * @covers \XoopsModules\Quotes\Author
 */
final class AuthorTest extends TestCase
{
    use \RequiresXoops;

    private Author $author;

    /**
     * {@inheritdoc}
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->requiresXoops();

        $this->author = new Author();
    }

    /**
     * {@inheritdoc}
     */
    protected function tearDown(): void
    {
        parent::tearDown();

        unset($this->author);
    }

    public function testGetForm(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testGetGroupsRead(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testGetGroupsSubmit(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testGetGroupsModeration(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }
}
