# Biblioteca del barrio · Symfony 7.4

Proyecto del **Bloque 7** (jornadas 19–21) de *Fundamentos de programación web*. Catálogo de la
biblioteca con Symfony, Twig y Doctrine sobre una base MySQL existente: listado, búsqueda, ficha,
libros por género, alta y edición con validación, mensajes flash y un servicio de estadísticas.

El resumen día a día de los ejercicios está en [`../README.md`](../README.md) y las entregas
detalladas en `../dia19/`, `../dia20/` y `../dia21/`.

## Arrancar

```bash
(cd ../proyecto-practica && docker compose up -d)     # MySQL en 127.0.0.1:3399
composer install
echo 'DATABASE_URL="mysql://alumno:alumno@127.0.0.1:3399/biblioteca?serverVersion=8.0.46&charset=utf8mb4"' > .env.local
php bin/console doctrine:schema:validate
php -S localhost:8000 -t public
```

## Piezas

| Pieza | Fichero |
|---|---|
| Controladores | `src/Controller/InicioController.php`, `src/Controller/LibroController.php` |
| Entidad y reglas | `src/Entity/Libro.php` |
| Repositorio (`buscar()`) | `src/Repository/LibroRepository.php` |
| Formulario | `src/Form/LibroType.php` |
| Servicio | `src/Service/EstadisticasCatalogo.php` |
| Plantillas | `templates/base.html.twig`, `templates/inicio/`, `templates/libro/` |
| Estilos | `public/css/biblioteca.css` |
| Solo la tabla `libros` es de Doctrine | `config/packages/doctrine.yaml` (`schema_filter`) |
