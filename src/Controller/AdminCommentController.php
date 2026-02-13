<?php

namespace App\Controller;

use App\Entity\Comment;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin/comment', name: 'admin_comment', methods: ['GET'])]
class AdminCommentController extends AbstractController
{
    #[Route('/', name: 'index')]
    public function index(EntityManagerInterface $em): Response
    {
        $comments = $em->getRepository(Comment::class)->findBy([], ['createdAt' => 'DESC']);
dd($comments);
        return $this->render('admin/comment/index.html.twig', [
            'comments' => $comments,
        ]);
    }

    #[Route('/approve/{id}', name: 'approve')]
    public function approve(Comment $comment, EntityManagerInterface $em): Response
    {
        $comment->setStatus('approved');
        $em->flush();

        return $this->redirectToRoute('admin_comment_index');
    }

    #[Route('/reject/{id}', name: 'reject')]
    public function reject(Comment $comment, EntityManagerInterface $em): Response
    {
        $comment->setStatus('rejected');
        $em->flush();

        return $this->redirectToRoute('admin_comment_index');
    }
}
