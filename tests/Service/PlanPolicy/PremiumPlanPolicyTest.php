<?php
namespace App\Tests\Service\PlanPolicy;

use App\Service\PlanPolicy\PremiumPlanPolicy;
use PHPUnit\Framework\TestCase;

class PremiumPlanPolicyTest extends TestCase
{
    private PremiumPlanPolicy $policy;

    protected function setUp(): void
    {
        $this->policy = new PremiumPlanPolicy();
    }

    public function testGetPlanCode(): void
    {
        $this->assertSame('PREMIUM', $this->policy->getPlanCode());
    }

    public function testNoLimitsForAnyTypeAndSize(): void
    {
        $testCases = [
            ['letter', 'S'],
            ['letter', 'M'],
            ['letter', 'L'],
            ['parcel', 'S'],
            ['parcel', 'M'],
            ['parcel', 'L'],
        ];

        foreach ($testCases as [$type, $size]) {
            $errors = $this->policy->validateLimits($type, $size);
            $this->assertEmpty($errors, "Should allow {$type} with size {$size}");
        }
    }
}
