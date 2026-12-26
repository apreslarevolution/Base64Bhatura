<?php
/**
 * Tests for Base64Bhatura
 */

use PHPUnit\Framework\TestCase;
use Base64bhatura\Base64bhatura;

class Base64bhaturaTest extends TestCase {
    private Base64bhatura $instance;

    protected function setUp(): void {
        $this->instance = new Base64bhatura(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Base64bhatura::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
