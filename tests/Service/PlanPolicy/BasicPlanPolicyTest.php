<?php
namespace App\Tests\Service\PlanPolicy;

use App\Service\PlanPolicy\BasicPlanPolicy;
use PHPUnit\Framework\TestCase;

class BasicPlanPolicyTest extends TestCase
{
    private BasicPlanPolicy $policy;

    protected function setUp(): void
    {
        $this->policy = new BasicPlanPolicy();
    }

    public function testGetPlanCode(): void
    {
        $this->assertSame('BASIC', $this->policy->getPlanCode());
    }

    public function testValidLetterS(): void
    {
        $errors = $this->policy->validateLimits('letter', 'S');
        $this->assertEmpty($errors);
    }

    public function testValidLetterM(): void
    {
        $errors = $this->policy->validateLimits('letter', 'M');
        $this->assertEmpty($errors);
    }

    public function testInvalidParcel(): void
    {
        $errors = $this->policy->validateLimits('parcel', 'S');
        $this->assertContains('BASIC allows only type letter', $errors);
    }

    public function testInvalidSizeL(): void
    {
        $errors = $this->policy->validateLimits('letter', 'L');
        $this->assertContains('size not allowed for plan BASIC', $errors);
    }

    public function testMultipleErrors(): void
    {
        $errors = $this->policy->validateLimits('parcel', 'L');
        $this->assertCount(2, $errors);
        $this->assertContains('BASIC allows only type letter', $errors);
        $this->assertContains('size not allowed for plan BASIC', $errors);
    }
}
