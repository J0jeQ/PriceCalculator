<?php
namespace App\Service;

use App\Dto\MailPriceRequest;
use App\Service\PlanPolicy\PlanPolicyInterface;
use Symfony\Component\DependencyInjection\Attribute\TaggedIterator;

class PriceCalculator
{
    private array $planPoliciesByCode;
    private array $baseRates;
    private float $surchargePerGram;
    private string $currency;

    public function __construct(
        private readonly array $pricingConfig,
        #[TaggedIterator('app.plan_policy')] iterable $planPolicies
    ) {
        $this->planPoliciesByCode = [];
        foreach ($planPolicies as $policy) {
            $this->planPoliciesByCode[$policy->getPlanCode()] = $policy;
        }

        $this->baseRates = (array) ($this->pricingConfig['base_rates'] ?? []);
        $this->surchargePerGram = (float) ($this->pricingConfig['weight_surcharge_per_gram'] ?? 0.0);
        $this->currency = (string) ($this->pricingConfig['currency'] ?? 'PLN');
    }

    public function calculate(MailPriceRequest $request): array
    {
        $policy = $this->planPoliciesByCode[$request->plan] ?? null;
        if ($policy === null) {
            return ['errors' => ['plan not supported']];
        }

        $limitErrors = $policy->validateLimits($request->type, $request->size);
        if ($limitErrors) {
            return ['errors' => array_values(array_unique($limitErrors))];
        }

        $base = (float) $this->baseRates[$request->type];
        $weight = (int) $request->weightGrams;
        $weightComponent = $this->surchargePerGram * $weight;
        $price = $base + $weightComponent;

        return [
            'price' => round($price, 2),
            'currency' => $this->currency,
            'breakdown' => [
                'base' => round($base, 2),
                'weight' => round($weightComponent, 2),
            ],
        ];
    }
}
