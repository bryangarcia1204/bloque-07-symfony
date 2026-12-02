<?php

namespace App\Controller;

use App\Service\EstadisticasCatalogo;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class InicioController extends AbstractController
{
    #[Route('/', name: 'inicio')]
    public function inicio(EstadisticasCatalogo $estadisticas): Response
    {
        return $this->render('inicio/index.html.twig', [
            'horario' => 'De lunes a viernes, de 10 a 20 h',
            'aviso' => '<b>Cerrado</b> el 24 de diciembre',
            'resumen' => $estadisticas->resumen(),
        ]);
    }
}
