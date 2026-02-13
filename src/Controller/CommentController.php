<?php

namespace App\Controller;

use App\Entity\Comment;
use App\Entity\Post;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/comment')]
class CommentController extends AbstractController
{
    #[IsGranted('ROLE_USER')]
#[Route('/add/{id}', name: 'app_comment_add', methods: ['POST'])]
public function add(Post $post, Request $request, EntityManagerInterface $em): Response
{
    $content = trim($request->request->get('content'));

    if (!$content) {
        $this->addFlash('danger', 'Le commentaire ne peut pas être vide.');
        return $this->redirectToRoute('app_post_show', ['id' => $post->getId()]);
    }

    $comment = new Comment();
    $comment->setContent($content);
    $comment->setCreatedAt(new \DateTime());
    $comment->setStatus('pending'); // en attente de validation
    $comment->setUser($this->getUser());
    $comment->setPost($post);

    $em->persist($comment);
    $em->flush();

    $this->addFlash('success', 'Commentaire ajouté, en attente de validation.');
    return $this->redirectToRoute('app_post_show', ['id' => $post->getId()]);
}
}