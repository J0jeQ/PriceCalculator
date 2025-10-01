<?php
namespace App\Tests\Service;

use App\Dto\MailPriceRequest;
use App\Service\PlanPolicy\BasicPlanPolicy;
use App\Service\PlanPolicy\PremiumPlanPolicy;
use App\Service\PlanPolicy\StandardPlanPolicy;
use App\Service\PriceCalculator;
use PHPUnit\Framework\TestCase;

class PriceCalculatorTest extends TestCase
{
    private function createCalculator(): PriceCalculator
    {
        $config = [
            'currency' => 'PLN',
            'base_rates' => [
                'letter' => 6.00,
                'parcel' => 10.00,
            ],
            'weight_surcharge_per_gram' => 0.02,
        ];
        $policies = [new BasicPlanPolicy(), new StandardPlanPolicy(), new PremiumPlanPolicy()];
        return new PriceCalculator($config, $policies);
    }

    public function testStandardParcelM350(): void
    {
        $calc = $this->createCalculator();
        $dto = new MailPriceRequest();
        $dto->plan = 'STANDARD';
        $dto->type = 'parcel';
        $dto->size = 'M';
        $dto->weightGrams = 350;

        $result = $calc->calculate($dto);

        $this->assertArrayNotHasKey('errors', $result);
        $this->assertSame('PLN', $result['currency']);
        $this->assertSame(10.00, $result['breakdown']['base']);
        $this->assertSame(7.0, $result['breakdown']['weight']);
        $this->assertSame(17.0, $result['price']);
    }

    public function testBasicLetterS100(): void
    {
        $calc = $this->createCalculator();
        $dto = new MailPriceRequest();
        $dto->plan = 'BASIC';
        $dto->type = 'letter';
        $dto->size = 'S';
        $dto->weightGrams = 100;

        $result = $calc->calculate($dto);

        $this->assertArrayNotHasKey('errors', $result);
        $this->assertSame('PLN', $result['currency']);
        $this->assertSame(6.00, $result['breakdown']['base']);
        $this->assertSame(2.0, $result['breakdown']['weight']);
        $this->assertSame(8.0, $result['price']);
    }

    public function testPremiumParcelL1000(): void
    {
        $calc = $this->createCalculator();
        $dto = new MailPriceRequest();
        $dto->plan = 'PREMIUM';
        $dto->type = 'parcel';
        $dto->size = 'L';
        $dto->weightGrams = 1000;

        $result = $calc->calculate($dto);

        $this->assertArrayNotHasKey('errors', $result);
        $this->assertSame('PLN', $result['currency']);
        $this->assertSame(10.00, $result['breakdown']['base']);
        $this->assertSame(20.0, $result['breakdown']['weight']);
        $this->assertSame(30.0, $result['price']);
    }

    public function testBasicPlanWithParcelError(): void
    {
        $calc = $this->createCalculator();
        $dto = new MailPriceRequest();
        $dto->plan = 'BASIC';
        $dto->type = 'parcel';
        $dto->size = 'M';
        $dto->weightGrams = 200;

        $result = $calc->calculate($dto);

        $this->assertArrayHasKey('errors', $result);
        $this->assertContains('BASIC allows only type letter', $result['errors']);
    }
}
