<?php

namespace App\Controller;

use App\Entity\Product;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ProductController extends AbstractController
{
    #[Route('/product', name: 'create_product')]
    public function createProduct(EntityManagerInterface $entityManager): Response
    {        
        $product = new Product();
        $product->setName('Keyboard');
        $product->setPrice(1999); 
        $product->setDescription('Brand new!');              

        $entityManager->persist($product);

        $entityManager->flush();

        return new Response('Saved new product with id ' . $product->getID());
    }

    #[Route('/product/{id}', name: 'product_show')]
    public function show(?Product $product): Response
    {
        //$product = $entityManager->getRepository(Product::class)->find($id);

        if ($product == null)
        {
            throw $this->createNotFoundException(
                'No product found'
            );
        }

        return $this->render('product/product.html.twig', [
              'product' => $product->getName(),
        ]);
     }
}
