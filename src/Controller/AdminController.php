<?php

namespace App\Controller;

use App\Entity\Category;
use App\Entity\Post;
use App\Form\CategoryType;
use App\Form\PostType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use App\Repository\CommentRepository;
use App\Entity\Comment;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\UserRepository;
use App\Entity\User;
use Symfony\Component\HttpFoundation\Request;

#[IsGranted('ROLE_ADMIN')]
final class AdminController extends AbstractController
{
    #[Route('/admin', name: 'app_admin_dashboard')]
    public function index(
        CommentRepository $commentRepository,
        UserRepository $userRepository,
        \App\Repository\PostRepository $postRepository
    ): Response {
        $categoryForm = $this->createForm(CategoryType::class, new Category(), [
            'action' => $this->generateUrl('app_category_new'),
            'method' => 'POST',
        ]);

        $postForm = $this->createForm(PostType::class, new Post(), [
            'action' => $this->generateUrl('app_admin_post_new'),
            'method' => 'POST',
        ]);

        $pendingComments = $commentRepository->findBy(
            ['status' => 'pending'],
            ['id' => 'DESC']
        );

        $users = $userRepository->findBy([], ['id' => 'DESC']);
        $posts = $postRepository->findBy([], ['id' => 'DESC']);

        return $this->render('admin/index.html.twig', [
            'categoryForm' => $categoryForm->createView(),
            'postForm' => $postForm->createView(),
            'pendingComments' => $pendingComments,
            'users' => $users,
            'posts' => $posts,
        ]);
    }

    #[Route('/{id}/approve', name: 'app_admin_comments_approve', methods: ['POST'])]
public function approve(Comment $comment, EntityManagerInterface $em): Response
{
    $comment->setStatus('approved');
    $em->flush();

    return $this->redirectToRoute('app_admin_dashboard');
}

#[Route('/{id}/reject', name: 'app_admin_comments_reject', methods: ['POST'])]
public function reject(Comment $comment, EntityManagerInterface $em): Response
{
    $comment->setStatus('rejected');
    $em->flush();

    return $this->redirectToRoute('app_admin_dashboard');
}


    #[Route('/admin/users/{id}/toggle', name: 'app_admin_users_toggle', methods: ['POST'])]
public function toggleUser(Request $request, User $user, EntityManagerInterface $em): Response
{
    if (!$this->isCsrfTokenValid('toggle-user'.$user->getId(), $request->request->get('_token'))) {
        $this->addFlash('error', 'Token CSRF invalide.');
        return $this->redirectToRoute('app_admin_dashboard');
    }

    // Empêcher la désactivation de l’admin principal
    if (in_array('ROLE_ADMIN', $user->getRoles())) {
        $this->addFlash('warning', 'Impossible de désactiver un administrateur.');
        return $this->redirectToRoute('app_admin_dashboard');
    }

    $user->setIsActive(!$user->isActive());
    $em->flush();

    $this->addFlash('success', 'Statut utilisateur mis à jour.');
    return $this->redirectToRoute('app_admin_dashboard');
}


    #[Route('/admin/post/new', name: 'app_admin_post_new', methods: ['POST'])]
public function newPost(Request $request, EntityManagerInterface $em): Response
{
    $post = new Post();
    $form = $this->createForm(PostType::class, $post);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        $em->persist($post);
        $em->flush();

        return $this->redirectToRoute('app_admin_dashboard');
    }

    return $this->redirectToRoute('app_admin_dashboard');
}

}