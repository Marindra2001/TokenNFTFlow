<?php
/**
 * Tests for TokenNFTFlow
 */

use PHPUnit\Framework\TestCase;
use Tokennftflow\Tokennftflow;

class TokennftflowTest extends TestCase {
    private Tokennftflow $instance;

    protected function setUp(): void {
        $this->instance = new Tokennftflow(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Tokennftflow::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
