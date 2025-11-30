<?php

namespace App\Controller;

use App\Entity\Product;
use App\Entity\Category;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/products')]
class ProductController extends AbstractController
{
    #[Route('', methods: ['GET'])]
    public function index(ManagerRegistry $doctrine): JsonResponse
    {
        $products = $doctrine->getRepository(Product::class)->findAll();

        $data = array_map(fn($p) => [
            'id' => $p->getId(),
            'name' => $p->getName(),
            'price' => $p->getPrice(),
            'category' => $p->getCategory()?->getName(),
            'category_id' => $p->getCategory()?->getId()
        ], $products);

        return new JsonResponse($data);
    }

    #[Route('', methods: ['POST'])]
    public function store(Request $request, ManagerRegistry $doctrine): JsonResponse
    {
        $em = $doctrine->getManager();
    
        // Lire le corps JSON
        $data = json_decode($request->getContent(), true);
    
        if (!$data) {
            return new JsonResponse(['error' => 'Invalid JSON body'], 400);
        }
    
        if (!isset($data['name'], $data['price'], $data['category_id'])) {
            return new JsonResponse(['error' => 'name, price et category_id sont requis'], 400);
        }
    
        // Chercher la catégorie
        $category = $doctrine->getRepository(Category::class)
            ->find((int)$data['category_id']);
    
        if (!$category) {
            return new JsonResponse(['error' => 'Category not found'], 404);
        }
    
        // Créer le produit
        $product = new Product();
        $product->setName($data['name']);
        $product->setPrice((float)$data['price']);
        $product->setCategory($category);
    
        $em->persist($product);
        $em->flush();
    
        return new JsonResponse([
            'message' => 'Product created',
            'id' => $product->getId(),
            'name' => $product->getName(),
            'price' => $product->getPrice(),
            'category' => $category->getName(),
            'category_id' => $category->getId()
        ], 201);
    }

    #[Route('/{id}', methods: ['PUT'])]
    public function update(int $id, Request $request, ManagerRegistry $doctrine): JsonResponse
    {
        $em = $doctrine->getManager();
        $product = $doctrine->getRepository(Product::class)->find($id);

        if (!$product) {
            return new JsonResponse(['error' => 'Product not found'], 404);
        }

        $data = json_decode($request->getContent(), true);

        if (!$data) {
            return new JsonResponse(['error' => 'Invalid JSON body'], 400);
        }

        // Mettre à jour le nom si fourni
        if (isset($data['name'])) {
            $product->setName($data['name']);
        }

        // Mettre à jour le prix si fourni
        if (isset($data['price'])) {
            $product->setPrice((float)$data['price']);
        }

        // Mettre à jour la catégorie si category_id est fourni
        if (isset($data['category_id'])) {
            $category = $doctrine->getRepository(Category::class)
                ->find((int)$data['category_id']);
            
            if (!$category) {
                return new JsonResponse(['error' => 'Category not found'], 404);
            }
            $product->setCategory($category);
        }

        $em->flush();

        return new JsonResponse([
            'message' => 'Product updated successfully',
            'id' => $product->getId(),
            'name' => $product->getName(),
            'price' => $product->getPrice(),
            'category' => $product->getCategory()?->getName(),
            'category_id' => $product->getCategory()?->getId()
        ]);
    }

    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(int $id, ManagerRegistry $doctrine): JsonResponse
    {
        $em = $doctrine->getManager();
        $product = $doctrine->getRepository(Product::class)->find($id);
    
        if (!$product) {
            return new JsonResponse([
                'error' => 'Product not found'
            ], 404);
        }
    
        $em->remove($product);
        $em->flush();
    
        return new JsonResponse([
            'message' => 'Product deleted successfully'
        ]);
    }


    #[Route('/{id}', methods: ['GET'])]
    public function show(int $id, ManagerRegistry $doctrine): JsonResponse
    {
        $product = $doctrine->getRepository(Product::class)->find($id);

        if (!$product) {
            return new JsonResponse(['error' => 'Product not found'], 404);
        }

        return new JsonResponse([
            'id' => $product->getId(),
            'name' => $product->getName(),
            'price' => $product->getPrice(),
            'category' => $product->getCategory()?->getName(),
            'category_id' => $product->getCategory()?->getId()
        ]);
    }
}