<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use App\Entity\Contrat;
use App\Form\ContratType;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ContratController extends AbstractController
{
    #[Route('/contrat', name: 'app_contrat')]
    public function index(): Response
    {
        return $this->render('contrat/index.html.twig', [
            'controller_name' => 'ContratController',
        ]);
    }
    #[Route('/readcontrat', name: 'contrat_read')]
    public function read(ManagerRegistry $doctrine): Response
    {
        $contrat = $doctrine->getRepository(Contrat::class)->findAll();
        return $this->render('contrat/readcontrat.html.twig',
            ["contrat" => $contrat]);
    }
    #[Route('/addcontrat', name: 'contrat_add')]
    public function  add(ManagerRegistry $doctrine, Request  $request) : Response
    { $contrat = new Contrat() ;
        $form = $this->createForm(ContratType::class, $contrat);
        $form->add('ajouter', SubmitType::class) ;
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid() )
        {

            $em = $doctrine->getManager();
            $em->persist($contrat);
            $em->flush();
            return $this->redirectToRoute('contrat_read');
        }
        return $this->renderForm("contrat/addcontrat.html.twig", ["f"=>$form]) ;
    }

    #[Route('/updatecontrat/{id}', name: 'contrat_update')]
    public function  update(ManagerRegistry $doctrine,$id,  Request  $request) : Response
    { $contrat = $doctrine
        ->getRepository(Contrat::class)
        ->find($id);
        $form = $this->createForm(ContratType::class, $contrat);
        $form->add('update', SubmitType::class) ;
        $form->handleRequest($request);
        if ($form->isSubmitted()&& $form->isValid())
        {

            $em = $doctrine->getManager();
            $em->flush();
            return $this->redirectToRoute('contrat_read');
        }
        return $this->renderForm("contrat/updatecontrat.html.twig",
            ["f"=>$form]) ;


    }
    #[Route("/deletecontrat/{id}", name:'contrat_delete')]
    public function delete($id, ManagerRegistry $doctrine)
    {$c = $doctrine
        ->getRepository(Contrat::class)
        ->find($id);
        $em = $doctrine->getManager();
        $em->remove($c);
        $em->flush() ;
        return $this->redirectToRoute('contrat_read');
    }
}
