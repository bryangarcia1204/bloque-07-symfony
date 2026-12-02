<?php

namespace App\Service;

use App\Repository\LibroRepository;

class EstadisticasCatalogo
{
    public function __construct(private LibroRepository $repositorio)
    {
    }

    /**
     * @return array{titulos: int, ejemplares: int, agotados: int}
     */
    public function resumen(): array
    {
        $resumen = ['titulos' => 0, 'ejemplares' => 0, 'agotados' => 0];
        foreach ($this->repositorio->findAll() as $libro) {
            $resumen['titulos']++;
            $resumen['ejemplares'] += $libro->getEjemplares();
            if ($libro->getEjemplares() === 0) {
                $resumen['agotados']++;
            }
        }

        return $resumen;
    }
}
