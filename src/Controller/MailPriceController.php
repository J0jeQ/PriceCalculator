<?php
namespace App\Controller;

use App\Dto\MailPriceRequest;
use App\Service\PriceCalculator;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class MailPriceController extends AbstractController
{
    #[Route('/api/mail/price', name: 'mail_price', methods: ['GET'])]
    public function price(Request $request, ValidatorInterface $validator, PriceCalculator $calculator): JsonResponse
    {
        $dto = new MailPriceRequest();
        $dto->plan = $request->query->get('plan');
        $dto->type = $request->query->get('type');
        $dto->size = $request->query->get('size');
        $weight = $request->query->get('weightGrams');
        $dto->weightGrams = is_numeric($weight) ? (int) $weight : -1;

        $violations = $validator->validate($dto);
        $errors = [];
        if (count($violations) > 0) {
            foreach ($violations as $violation) {
                $errors[] = $violation->getMessage();
            }
        }

        if (!empty($errors)) {
            return $this->json(['errors' => array_unique($errors)], 400);
        }

        $result = $calculator->calculate($dto);

        if (isset($result['errors'])) {
            return $this->json(['errors' => $result['errors']], 400);
        }

        return $this->json($result);
    }
}