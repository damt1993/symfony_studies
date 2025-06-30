<?php

namespace App\Controller\Admin;

use App\Entity\Comment;
use App\Form\CommentTypeForm;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/comment')]
final class CommentController extends AbstractController
{
    #[Route('', name: 'app_admin_comment_index')]
    public function index(): Response
    {
        return $this->render('admin/comment/index.html.twig', [
            'controller_name' => 'CommentController',
        ]);
    }

    #[Route('/new', name: 'app_admin_comment_new', methods: ['GET', 'POST'])]
    public function new(Request $request): Response
    {
        $comment = new Comment();
        $form = $this->createForm(CommentTypeForm::class, $comment);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()){
            
        }

        return $this->render('admin/comment/new.html.twig', [
            'form' => $form,
        ]);
    }
}
