<?php

namespace App\Controller;

use App\Repository\LibroRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class LibroController extends AbstractController
{
    #[Route('/libros', name: 'libro_listado')]
    public function listado(LibroRepository $repositorio): Response
    {
        $libros = $repositorio->findBy([], ['titulo' => 'ASC']);

        return $this->render('libro/listado.html.twig', ['libros' => $libros]);
    }
}
