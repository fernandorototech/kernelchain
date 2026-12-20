<?php
/**
 * Tests for kernelchain
 */

use PHPUnit\Framework\TestCase;
use Kernelchain\Kernelchain;

class KernelchainTest extends TestCase {
    private Kernelchain $instance;

    protected function setUp(): void {
        $this->instance = new Kernelchain(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Kernelchain::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
