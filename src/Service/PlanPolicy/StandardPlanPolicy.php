<?php
namespace App\Service\PlanPolicy;

class StandardPlanPolicy implements PlanPolicyInterface
{
    public function getPlanCode(): string
    {
        return 'STANDARD';
    }

    public function validateLimits(string $type, string $size): array
    {
        $errors = [];
        if (!in_array($type, ['letter', 'parcel'], true)) {
            $errors[] = 'STANDARD allows only type letter or parcel';
        }
        if (!in_array($size, ['S', 'M', 'L'], true)) {
            $errors[] = 'size not allowed for plan STANDARD';
        }
        return $errors;
    }
}
