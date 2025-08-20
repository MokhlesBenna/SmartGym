<?php

namespace App\Controller;

use App\Entity\Admin;
use App\Entity\Receptionist;
use App\Form\RegistrationFormType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class RegistrationController extends AbstractController
{
    #[Route('/register', name: 'app_register')]
    public function register(Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $passwordHasher): Response
    {
       
        $form = $this->createForm(RegistrationFormType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $userType = $form->get('user_type')->getData();
            $email = $form->get('email')->getData();
            $plainPassword = $form->get('password')->getData();

            if ($userType === 'admin') {
                $user = new Admin();
                $user->setRoles(['ROLE_ADMIN']);
            } elseif ($userType === 'receptionist') {
                $user = new Receptionist();
                $user->setRoles(['ROLE_RECEPTIONIST']);
                $user->setNom($form->get('nom')->getData());
                $user->setPrenom($form->get('prenom')->getData());
            } else {
                $this->addFlash('danger', 'Invalid user type.');
                return $this->redirectToRoute('app_register');
            }

            $user->setEmail($email);

            $user->setPassword($plainPassword);

            $em->persist($user);
            $em->flush();

            $this->addFlash('success', 'Account created! You can now log in.');
            return $this->redirectToRoute('app_login');
        }

        return $this->render('registration/index.html.twig', [
            'registrationForm' => $form->createView(),
        ]);
    }
}
