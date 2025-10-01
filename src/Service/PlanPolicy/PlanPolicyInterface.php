<?php
namespace App\Service\PlanPolicy;

interface PlanPolicyInterface
{
    public function getPlanCode(): string;

    public function validateLimits(string $type, string $size): array;
}
