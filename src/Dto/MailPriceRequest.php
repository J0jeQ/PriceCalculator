<?php
namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

class MailPriceRequest
{
    #[Assert\NotBlank(message: 'plan must be one of BASIC|STANDARD|PREMIUM')]
    #[Assert\Choice(choices: ['BASIC','STANDARD','PREMIUM'], message: 'plan must be one of BASIC|STANDARD|PREMIUM')]
    public ?string $plan = null;

    #[Assert\NotBlank(message: 'type must be one of letter|parcel')]
    #[Assert\Choice(choices: ['letter','parcel'], message: 'type must be one of letter|parcel')]
    public ?string $type = null;

    #[Assert\NotBlank(message: 'size must be one of S|M|L')]
    #[Assert\Choice(choices: ['S','M','L'], message: 'size must be one of S|M|L')]
    public ?string $size = null;

    #[Assert\GreaterThanOrEqual(0, message: 'weightGrams must be >= 0')]
    public ?int $weightGrams = null;
}
