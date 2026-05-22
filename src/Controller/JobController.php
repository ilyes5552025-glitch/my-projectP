<?php

namespace App\Controller;

use App\Entity\Candidature;
use App\Entity\Image;
use App\Entity\Job;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType; 
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\HttpFoundation\Request;

class JobController extends AbstractController
{
    #[Route('/job', name: 'app_job')]
    public function index(EntityManagerInterface $entityManager): Response{
        $job = new Job();
        $job->setType(type: 'Developpeur');
        $job->setCompany(company: 'SOTORIPOP');
        $job->setDescription(description: 'LARAVEL');
        $job->setExpiresAt(expires_at: new \DateTimeImmutable());
        $job->setEmail(email: 'haykel@gmail.com');
        $image=new Image();
        $image->setSrc('https://cdn.pixabay.com/photo/2015/10/30/10/03/gold-1013618_960_720.jpg ');
        $image->setAlt('job de reves');
        $entityManager->persist($image);
        $job->setImage($image);
        //creation des candidats
        $candidature1=new Candidature();
        $candidature2=new Candidature();
        //remplir candidat 1
        $candidature1->setCandidat(candidat: "Rhaien");
        $candidature1->setContenu(contenu: "formation J2EE");
        $candidature1->setDate(date: new \DateTime());
        //remplir candidat 2
        $candidature2->setCandidat(candidat: "Salima");
        $candidature2->setContenu(contenu: "formation Symfony");
        $candidature2->setDate(date: new \DateTime());
        //affecter un Job Aux candidats
        $candidature1->setJob(Job: $job);
        $candidature2->setJob(Job: $job);
        $entityManager->persist($job);
        $entityManager->persist($candidature1);
        $entityManager->persist($candidature2);
        $entityManager->flush();
        return $this->render(view: 'job/index.html.twig', parameters: [
            'id' => $job->getId(),
        ]);
    }
    #[Route('/job/{id}', name: 'job_show')]
    public function show(EntityManagerInterface $entityManager, $id)
    {
        $job = $entityManager->getRepository(Job::class)->find($id);
        $listCandidatures=$entityManager->getRepository(Candidature::class)
          ->findBy(['Job'=>$job]);
          if (!$job) {
            throw $this->createNotFoundException(
            'No job found for id '.$id
        );
        }
        return $this->render('job/show.html.twig', [
        'job' =>$job,
        'listCandidatures' => $listCandidatures,
        ]);
    }
    #[Route(path: "/Ajouter", name: "add_candidat")]
public function ajouter_cand(Request $request, EntityManagerInterface $em): Response
{
    $candidat = new Candidature();
    $fb = $this->createFormBuilder(data: $candidat)
        ->add(child: 'candidat', type: TextType::class)
        ->add(child: 'contenu', type: TextType::class, options: array("label" => "Contenu"))
        ->add(child: 'date', type: DateType::class)
        ->add(child: 'job', type: EntityType::class, options: [
            'class' => Job::class,
            'choice_label' => 'type',
        ])
        ->add(child: 'Valider', type: SubmitType::class);

    $form = $fb->getForm();
    //injection dans la base de données
$form->handleRequest($request);
if ($form->isSubmitted()) {
    $em->persist($candidat);
    $em->flush();
    return $this->redirectToRoute(route: 'home');
}
    return $this->render(view: 'job/ajouter.html.twig',
        parameters: ['f' => $form->createView()]);
}
#[Route ("/",name:"home")]
public function home(EntityManagerInterface $em, Request $request){
// lancer la recherche quand on clique sur le bouton
$form = $this->createFormBuilder()
        ->add("critere",TextType::class) 
        ->add('Valider', SubmitType::class)
        ->getForm();
       $form->handleRequest($request);
        
        $repo = $em->getRepository(Candidature::class);
        $lesCandidats = $repo->findAll();
        // lancer la recherche quand on clique sur le bouton
      if ($form->isSubmitted())
      {
       $data = $form->getData();
       $lesCandidats = $repo->recherche($data['critere']);
      }
        return $this->render('job/home.html.twig',
        ['lesCandidats' => $lesCandidats,'form' =>$form->createView() ]);
}
#[Route(path: "/add", name: "ajout_job")]
public function ajouter2(Request $request, EntityManagerInterface $em): Response
{
    $job = new Job();
    $form = $this->createForm(type: "App\Form\JobType", data: $job);
    $form->handleRequest(request: $request);

    if ($form->isSubmitted()) {
        $em->persist($job);
        $em->flush();
        return $this->redirectToRoute(route: 'liste');
    }

    return $this->render(view: 'job/ajouter.html.twig', 
        parameters: ['f' => $form->createView()]
    );
}
#[Route ("liste",name:"liste")]
public function liste_jobs(EntityManagerInterface $em){
$repo = $em->getRepository(Job::class);
$lesJobs = $repo->findAll();
// lancer la recherche quand on clique sur le bouton
return $this->render('job/liste.html.twig',
['lesJobs' => $lesJobs]);
}
#[Route(path: '/supp/{id}', name: 'cand_delete')]
public function delete(Request $request, $id, EntityManagerInterface $entityManager): Response
{
    $c = $entityManager
        ->getRepository(Candidature::class)
        ->find($id);

    if (!$c) {
        throw $this->createNotFoundException(
            message: 'No candidature found for id ' . $id
        );
    }

    $entityManager->remove($c);
    $entityManager->flush();

    return $this->redirectToRoute('home');
}
#[Route('/editU/{id}', name: 'edit_user', methods: ['GET', 'POST'])]
public function edit(Request $request, $id, EntityManagerInterface $em)
{$candidat = new Candidature();
$candidat = $em->getRepository(Candidature::class)->find($id);
if (!$candidat) {
throw $this->createNotFoundException(
'No candidat found for id '.$id
);
}
$fb = $this->createFormBuilder($candidat)
->add('candidat', TextType::class)
->add('contenu', TextType::class, array("label" => "Contenu"))
->add('date', DateType::class)
->add('job', EntityType::class, [
'class' => Job::class,
'choice_label' => 'type',
])
->add('Valider', SubmitType::class);
// générer le formulaire à partir du FormBuilder
$form = $fb->getForm();
$form->handleRequest($request);
if ($form->isSubmitted()) {
$em->flush();
return $this->redirectToRoute('home');
}
return $this->render('job/ajouter.html.twig',
['f' => $form->createView()] );
}
}
