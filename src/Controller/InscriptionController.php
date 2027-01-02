<?php

namespace App\Controller;

use App\Entity\Evenement;
use App\Entity\Inscription;
use App\Form\InscriptionType;
use App\Repository\InscriptionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class InscriptionController extends AbstractController
{
    #[Route('/evenement/{id}/inscriptions', name: 'app_inscription', methods: ['GET', 'POST'])]
    public function index(Evenement $evenement, Request $request, InscriptionRepository $repo, EntityManagerInterface $em): Response
    {
        $inscription = new Inscription();
        $form = $this->createForm(InscriptionType::class, $inscription);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $doublon = $repo->findOneBy([
                'evenement' => $evenement,
                'participant' => $inscription->getParticipant(),
                'statut' => 'active',
            ]);

            if ($doublon) {
                $this->addFlash('danger', 'Ce participant est déjà inscrit.');
            } elseif ($evenement->getPlacesRestantes() <= 0) {
                $this->addFlash('danger', 'Événement complet.');
            } else {
                $inscription->setEvenement($evenement);
                $inscription->setDateInscription(new \DateTime());
                $inscription->setStatut('active');
                $em->persist($inscription);
                $em->flush();
                $this->addFlash('success', 'Inscription enregistrée.');
            }

            return $this->redirectToRoute('app_inscription', ['id' => $evenement->getId()]);
        }

        return $this->render('inscription/index.html.twig', [
            'evenement' => $evenement,
            'form' => $form,
            'actifs' => $repo->findActives($evenement),
        ]);
    }

    #[Route('/inscription/{id}/annuler', name: 'app_inscription_annuler', methods: ['POST'])]
    public function annuler(Inscription $inscription, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('annuler'.$inscription->getId(), $request->getPayload()->getString('_token'))) {
            $inscription->setStatut('annulee');
            $em->flush();
            $this->addFlash('success', 'Inscription annulée.');
        }

        return $this->redirectToRoute('app_inscription', ['id' => $inscription->getEvenement()->getId()]);
    }
}