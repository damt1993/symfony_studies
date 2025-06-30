<?php

namespace App\Controller\Admin;

use App\Entity\Editor;
use App\Form\EditorTypeForm;
use App\Repository\EditorRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/editor')]
final class EditorController extends AbstractController
{
    #[Route('', name: 'app_admin_editor_index')]
    public function index(EditorRepository $editorRepository): Response
    {
        $editors = $editorRepository->findAll();

        return $this->render('admin/editor/index.html.twig', [
            'editors' => $editors,
        ]);
    }

    #[IsGranted('ROLE_ADD_BOOK')]
    #[Route('/new', name: 'app_admin_editor_new', methods: ['GET', 'POST'])]
    #[Route('/{id}/edit', name: 'app_admin_editor_edit', requirements: ['id'=>'\d+'], methods: ['POST', 'GET'])]
    public function new(?Editor $editor, Request $request, EntityManagerInterface $manager): Response
    {
        if($editor){
            $this->denyAccessUnlessGranted('ROLE_EDIT_BOOK');
        }
        $editor ??= new Editor();
        $form = $this->createForm(EditorTypeForm::class, $editor);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()){
            $manager->persist($editor);
            $manager->flush();

            return $this->redirectToRoute('app_admin_editor_show', ['id'=>$editor->getId()]);
        }

        return $this->render('admin/editor/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_admin_editor_show', requirements: ['id'=>'\d+'], methods: ['GET'])]
    public function show(?Editor $editor): Response
    {
        return $this->render('admin/editor/show.html.twig', [
            'editor' => $editor,
        ]);
    }
}
