<?php
namespace App\Service\PlanPolicy;

class PremiumPlanPolicy implements PlanPolicyInterface
{
    public function getPlanCode(): string
    {
        return 'PREMIUM';
    }

    public function validateLimits(string $type, string $size): array
    {
        return [];
    }
}
