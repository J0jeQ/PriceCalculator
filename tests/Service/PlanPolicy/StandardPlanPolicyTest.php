<?php
namespace App\Tests\Service\PlanPolicy;

use App\Service\PlanPolicy\StandardPlanPolicy;
use PHPUnit\Framework\TestCase;

class StandardPlanPolicyTest extends TestCase
{
    private StandardPlanPolicy $policy;

    protected function setUp(): void
    {
        $this->policy = new StandardPlanPolicy();
    }

    public function testGetPlanCode(): void
    {
        $this->assertSame('STANDARD', $this->policy->getPlanCode());
    }

    public function testValidLetterS(): void
    {
        $errors = $this->policy->validateLimits('letter', 'S');
        $this->assertEmpty($errors);
    }

    public function testValidParcelL(): void
    {
        $errors = $this->policy->validateLimits('parcel', 'L');
        $this->assertEmpty($errors);
    }

    public function testInvalidType(): void
    {
        $errors = $this->policy->validateLimits('package', 'M');
        $this->assertContains('STANDARD allows only type letter or parcel', $errors);
    }

    public function testInvalidSize(): void
    {
        $errors = $this->policy->validateLimits('letter', 'XL');
        $this->assertContains('size not allowed for plan STANDARD', $errors);
    }
}
