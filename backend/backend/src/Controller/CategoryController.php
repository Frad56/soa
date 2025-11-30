<?php

namespace App\Controller;

use App\Entity\Category;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/categories')]
class CategoryController extends AbstractController
{
    #[Route('', methods: ['GET'])]
    public function index(ManagerRegistry $doctrine): JsonResponse
    {
        $categories = $doctrine->getRepository(Category::class)->findAll();

        $data = array_map(fn($c) => [
            'id' => $c->getId(),
            'name' => $c->getName()
        ], $categories);

        return new JsonResponse($data);
    }

    #[Route('', methods: ['POST'])]
    public function store(Request $request, ManagerRegistry $doctrine): JsonResponse
    {
        $em = $doctrine->getManager();
    
        // Récupération du contenu JSON
        $data = json_decode($request->getContent(), true);
    
        if (!$data || !isset($data['name'])) {
            return new JsonResponse(['error' => 'Le champ "name" est requis'], 400);
        }
    
        $category = new Category();
        $category->setName($data['name']);
    
        $em->persist($category);
        $em->flush();
    
        return new JsonResponse([
            'message' => 'Category created',
            'id' => $category->getId()
        ]);
    }
    
}
