<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class TimeCalculatorController extends AbstractController
{
    #[Route('/time_calculator', name: 'app_time_calculator')]
    public function index(): Response
    {
        return $this->render('time_calculator/showCalculator.html.twig');
    }
}
