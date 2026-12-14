<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use App\Entity\User;
use App\Form\UserType;

final class SecurityController extends AbstractController
{
    #[Route('/login', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        $error = $authenticationUtils->getLastAuthenticationError();    
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('security/login.html.twig', [
            'error' => $error,
            'last_username' => $lastUsername,
        ]);
    }

    #[Route('/register', name: 'app_regsiter')]
    public function register(Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $passwordHasher,): Response
    {
        $user = new User();
        $form = $this->createForm(UserType::class, $user);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $user = $form->getData();
            $user->setRoles(['ROLE_USER']);
             // Récupération du mot de passe non hashé
            $plainPassword = $form->get('password')->getData();

            // Hashage du mot de passe
            $hashedPassword = $passwordHasher->hashPassword(
                $user,
                $plainPassword
            );

        // Enregistrement dans l'entité
        $user->setPassword($hashedPassword);

            // Générer un token unique
            //$token = Uuid::v4()->toRfc4122();
            //$user->setVerificationToken($token);
            //$user->setIsVerified(false);

            $em->persist($user);
            $em->flush();

            // Envoyer un mail de confirmation
            //$verificationUrl = $this->generateUrl('app_verify_email', [
            //    'token' => $token,
            //], UrlGeneratorInterface::ABSOLUTE_URL);

            //$email = (new TemplatedEmail())
             //   ->from('contact.shop@heligend34.fr')
            //    ->to($user->getEmail())
            //    ->subject('verif email')
            //    ->htmlTemplate('security/verify_email.html.twig')
            //    ->context([
            //        'verificationUrl' => $verificationUrl,
            //    ]);

            //$mailer->send($email);

            // Ajout du flash message
            //$this->addFlash('success', 'Un email de confirmation vous a été envoyé.');


            return $this->redirectToRoute('app_weight');
        }

        return $this->render('security/register.html.twig',[
            'form' => $form,
        ]);
    }
}
