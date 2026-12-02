<?php

namespace App\Controller;

use App\Entity\Libro;
use App\Form\LibroType;
use App\Repository\LibroRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class LibroController extends AbstractController
{
    #[Route('/libros', name: 'libro_listado')]
    public function listado(Request $request, LibroRepository $repositorio): Response
    {
        $q = trim($request->query->get('q', ''));

        if ($q === '') {
            $libros = $repositorio->findBy([], ['titulo' => 'ASC']);
        } else {
            $libros = $repositorio->buscar($q);
        }

        return $this->render('libro/listado.html.twig', ['libros' => $libros, 'q' => $q]);
    }

    #[Route('/libros/{id}', name: 'libro_ficha', requirements: ['id' => '\d+'])]
    public function ficha(int $id, LibroRepository $repositorio): Response
    {
        $libro = $repositorio->find($id);

        if ($libro === null) {
            throw $this->createNotFoundException("No hay ningún libro con el id $id");
        }

        return $this->render('libro/ficha.html.twig', ['libro' => $libro]);
    }

    #[Route('/libros/genero/{genero}', name: 'libro_genero')]
    public function genero(string $genero, LibroRepository $repositorio): Response
    {
        $libros = $repositorio->findBy(['genero' => $genero], ['anio' => 'DESC']);

        return $this->render('libro/listado.html.twig', [
            'libros' => $libros,
            'q' => '',
            'genero' => $genero,
        ]);
    }

    #[Route('/libros/nuevo', name: 'libro_nuevo')]
    public function nuevo(Request $request, EntityManagerInterface $em): Response
    {
        $libro = new Libro();
        $form = $this->createForm(LibroType::class, $libro);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($libro);
            $em->flush();
            $this->addFlash('exito', 'Libro guardado: ' . $libro->getTitulo());

            return $this->redirectToRoute('libro_ficha', ['id' => $libro->getId()]);
        }

        return $this->render('libro/formulario.html.twig', [
            'form' => $form,
            'encabezado' => 'Añadir libro',
        ]);
    }

    #[Route('/libros/{id}/editar', name: 'libro_editar', requirements: ['id' => '\d+'])]
    public function editar(int $id, Request $request, LibroRepository $repositorio, EntityManagerInterface $em): Response
    {
        $libro = $repositorio->find($id);

        if ($libro === null) {
            throw $this->createNotFoundException("No hay ningún libro con el id $id");
        }

        $form = $this->createForm(LibroType::class, $libro);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('exito', 'Libro actualizado: ' . $libro->getTitulo());

            return $this->redirectToRoute('libro_ficha', ['id' => $libro->getId()]);
        }

        return $this->render('libro/formulario.html.twig', [
            'form' => $form,
            'encabezado' => 'Editar «' . $libro->getTitulo() . '»',
        ]);
    }
}
