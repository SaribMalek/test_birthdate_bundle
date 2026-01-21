<?php

namespace App\Controller;

use Local\BirthdateBundle\Service\BirthdateCalculator;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use DateTime;

class TestController extends AbstractController
{
    #[Route('/test-birthdate', name: 'app_test_birthdate')]
    public function index(BirthdateCalculator $calculator): Response
    {
        $birthdate = new DateTime('1990-05-15');
        
        return $this->render('test/index.html.twig', [
            'birthdate' => $birthdate,
            'calculator_info' => $calculator->calculateAge($birthdate),
            'zodiac' => $calculator->getZodiacSign($birthdate),
            'days_until' => $calculator->getDaysUntilNextBirthday($birthdate),
        ]);
    }
}
