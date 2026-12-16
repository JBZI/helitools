<?php

namespace App\Controller;

use App\Entity\Aircraft;
use App\Repository\AircraftRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
final class AdminController extends AbstractController
{
    #[Route('/admin/show_aircrafts', name: 'app_show_aircrafts')]
    public function showAircrafs(EntityManagerInterface $em): Response
    {
        $aircrafs = $em->getRepository(Aircraft::class)->findAll();
        if (!$aircrafs) {
            throw $this->createNotFoundException(
                'Aircraft non trouvés'
            );
        }

        return $this->render('admin/showAircrafts.html.twig', [
            'aircrafts' => $aircrafs,
        ]);
    }

    #[Route('/admin/update_aircrafts', name: 'app_update_aircrafts', methods: ['POST'])]
    public function updateAircrafts(Request $request, AircraftRepository $aircraftRepository, EntityManagerInterface $em): response
    {
        
        $weights = $request->getPayload()->all('weights');
        foreach ($weights as $id => $weight) {

            $aircraft = $aircraftRepository->find($id);
            if ($aircraft) {
                $aircraft->setEmptyWeigth((float) $weight);
                $aircraft->setUpdateAt(new \DateTimeImmutable());
            }
        }
        $em->flush();

        $this->addFlash('success', 'Les masses ont été mises à jour.');
        return $this->redirectToRoute('app_show_aircrafts');
    }

    #[Route('/admin/add_aircraft', name: 'app_add_aircraft', methods: ['POST'])]
    public function addAircradt(Request $request, AircraftRepository $aircraftRepository, EntityManagerInterface $em): Response
    {
        $immatriculation = strtoupper(trim($request->request->get('immatriculation', '')));
        $weight = $request->request->get('emptyWeigth');

        if ($immatriculation === '' || !is_numeric($weight) || (int) $weight <= 0) {
            $this->addFlash('danger', 'Veuillez renseigner des valeurs valides.');

            return $this->redirectToRoute('app_show_aircrafts');
        }

        // Vérifier que l'immatriculation n'existe pas déjà
        if ($aircraftRepository->findOneBy(['immatriculation' => $immatriculation])) {
            $this->addFlash('danger', 'Cette immatriculation existe déjà.');

            return $this->redirectToRoute('app_show_aircrafts');
        }

        $aircraft = new Aircraft();

        $aircraft->setImmatriculation($immatriculation);
        $aircraft->setEmptyWeigth((int) $weight);
        $aircraft->setUpdateAt(new \DateTimeImmutable());

        $em->persist($aircraft);
        $em->flush();

    $this->addFlash('success', 'Aéronef ajouté avec succès.');

        return $this->redirectToRoute('app_show_aircrafts');
    }
}