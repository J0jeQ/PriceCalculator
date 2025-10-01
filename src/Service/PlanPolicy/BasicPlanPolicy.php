<?php
namespace App\Service\PlanPolicy;

class BasicPlanPolicy implements PlanPolicyInterface
{
    public function getPlanCode(): string
    {
        return 'BASIC';
    }

    public function validateLimits(string $type, string $size): array
    {
        $errors = [];
        if ($type !== 'letter') {
            $errors[] = 'BASIC allows only type letter';
        }
        if (!in_array($size, ['S', 'M'], true)) {
            $errors[] = 'size not allowed for plan BASIC';
        }
        return $errors;
    }
}
