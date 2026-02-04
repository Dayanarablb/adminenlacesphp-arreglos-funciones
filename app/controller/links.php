<?php
$title = "Proyectos";

/**
 * Arreglo bidimensional (asociativo) de enlaces por categoría.
 * - 1ra dimensión: categorías (clave => nombre de la categoría)
 * - 2da dimensión: lista indexada de enlaces (cada enlace es un arreglo asociativo con url y descripcion)
 */
$enlacesCategorizados = [
    "Herramientas de Desarrollo" => [
        [
            "url" => "https://git-scm.com/",
            "descripcion" => "Sistema de control de versiones distribuido."
        ],
        [
            "url" => "https://code.visualstudio.com/",
            "descripcion" => "Editor de código fuente ligero pero potente."
        ],
    ],
    "Recursos Educativos" => [
        [
            "url" => "https://www.php.net/manual/es/",
            "descripcion" => "Manual oficial de PHP en español."
        ],
        [
            "url" => "https://developer.mozilla.org/es/docs/Web",
            "descripcion" => "Recursos para desarrolladores web, por desarrolladores."
        ],
    ],
    "Frameworks PHP" => [
        [
            "url" => "https://laravel.com/",
            "descripcion" => "Framework de aplicaciones web con una sintaxis expresiva y elegante."
        ],
        [
            "url" => "https://symfony.com/",
            "descripcion" => "Conjunto de componentes PHP reutilizables y un framework robusto."
        ],
    ],
];

// Pasar el arreglo a la vista (la vista lo renderiza con bucles anidados)
require __DIR__ . '/../../resources/links.template.php';
?>
