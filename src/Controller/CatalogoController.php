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

    #[Route('/catalogo/{id}', name: 'catalogo_ficha', requirements: ['id' => '\d+'])]
    public function ficha(int $id): Response
    {
        foreach ($this->cargarLibros() as $libro) {
            if ($libro['id'] === $id) {
                return $this->render('catalogo/ficha.html.twig', ['libro' => $libro]);
            }
        }

        throw $this->createNotFoundException("No hay ningún libro con el id $id");
    }

    private function cargarLibros(): array
    {
        $ruta = $this->getParameter('kernel.project_dir') . '/datos/libros.json';

        return json_decode(file_get_contents($ruta), true);
    }
}
