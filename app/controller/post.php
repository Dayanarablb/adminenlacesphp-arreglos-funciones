<?php
/**
 * Controlador: Post
 * Tarea 2: Manipulación de Datos con Arreglos y Funciones en PHP
 *
 * En esta tarea NO se consulta la base de datos. Se simula la carga de un artículo
 * utilizando un arreglo asociativo ($post) y se procesan partes de la información
 * mediante funciones personalizadas.
 */

$title = "Post";

/**
 * Arreglo asociativo que representa un artículo de blog.
 * - 'contenido' tiene un texto de longitud razonable (50+ palabras).
 * - 'tags' contiene al menos 4 etiquetas.
 */
$post = [
    'titulo' => 'El Poder de PHP en el Desarrollo Web Moderno',
    'autor' => 'Dayanara Bautista',
    'fecha' => '2026-02-04',
    'contenido' => 'PHP sigue siendo una de las tecnologías más utilizadas en el desarrollo web, '
        . 'porque permite construir aplicaciones dinámicas de forma rápida y con una curva de aprendizaje accesible. '
        . 'En proyectos reales, es común organizar la información con arreglos asociativos y separar la lógica de la '
        . 'presentación usando un patrón tipo MVC. Además, el uso de funciones ayuda a reutilizar código, mantenerlo '
        . 'legible y reducir errores. En esta práctica, se simula un post y se muestran sus datos procesados en HTML '
        . 'para demostrar el manejo de arreglos y funciones en un entorno PHP real.',
    'tags' => ['PHP', 'Backend', 'Servidores', 'Desarrollo Web'],
];

/**
 * Función 1: formatear_info_autor
 * Recibe el arreglo $post y devuelve una línea con el formato solicitado.
 */
function formatear_info_autor(array $postData): string
{
    $autor = $postData['autor'] ?? '';
    $fecha = $postData['fecha'] ?? '';
    return "Publicado por {$autor} el {$fecha}";
}

/**
 * Función 2: renderizar_tags_html
 * Recibe el arreglo de tags y devuelve HTML con cada tag dentro de un <span>.
 */
function renderizar_tags_html(array $tags): string
{
    $html = '';

    foreach ($tags as $tag) {
        $safeTag = htmlspecialchars((string)$tag, ENT_QUOTES, 'UTF-8');
        // Se incluye la clase 'tag' como pide la consigna, y además clases utilitarias para estilo.
        $html .= "<span class='tag inline-block text-xs px-2 py-1 rounded bg-gray-100 text-gray-700 mr-2 mb-2'>{$safeTag}</span>";
    }

    return $html;
}

/**
 * Función 3: contar_palabras
 * Recibe un texto y devuelve el número total de palabras.
 */
function contar_palabras(string $texto): int
{
    $texto = trim($texto);

    if ($texto === '') {
        return 0;
    }

    // Separa por espacios (incluye múltiples espacios, saltos de línea, etc.)
    $palabras = preg_split('/\s+/', $texto);
    return is_array($palabras) ? count($palabras) : 0;
}

// Se carga la vista. Las variables ($post) y funciones están disponibles en el template.
require __DIR__ . '/../../resources/post.template.php';
