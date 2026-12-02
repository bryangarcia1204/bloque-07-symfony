<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CatalogoController extends AbstractController
{
    #[Route('/catalogo', name: 'catalogo')]
    public function listado(): Response
    {
        return $this->render('catalogo/listado.html.twig', ['libros' => $this->cargarLibros()]);
    }

    private function cargarLibros(): array
    {
        $ruta = $this->getParameter('kernel.project_dir') . '/datos/libros.json';

        return json_decode(file_get_contents($ruta), true);
    }
}
