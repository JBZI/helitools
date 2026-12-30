<?php

namespace App\Controller;

use App\Entity\Aircraft;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class WeightController extends AbstractController
{
    #[Route('/weight', name: 'app_weight')]
    public function index(EntityManagerInterface $em): Response
    {
        $aircrafts = $em->getRepository(Aircraft::class)->findAll();
        if (!$aircrafts) {
            throw $this->createNotFoundException(
                'Aircraft non trouvés'
            );
        }
        return $this->render('weight/panelWeight.html.twig', [
            'aircrafts' => $aircrafts,
        ]);
    }
}
