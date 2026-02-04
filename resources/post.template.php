<?php
// LLAMAR A LA PLANTILLA DE INICIO
require __DIR__ . '/partials/header.php';
?>

<div class="border-b border-gray-200 pb-8 mb-8">
    <!-- Título principal del post -->
    <h1 class="text-4xl font-semibold text-gray-900 sm:text-5xl">
        <?= htmlspecialchars($post['titulo'], ENT_QUOTES, 'UTF-8') ?>
    </h1>

    <!-- Información de autor (llamada a función) -->
    <p class="mt-3 text-sm text-gray-600">
        <?php
        // Se llama a la función solicitada para formar la línea: "Publicado por [autor] el [fecha]"
        echo htmlspecialchars(formatear_info_autor($post), ENT_QUOTES, 'UTF-8');
        ?>
    </p>
</div>

<div class="space-y-6">
    <!-- Contenido principal del post -->
    <p class="text-base text-gray-700 leading-relaxed">
        <?= htmlspecialchars($post['contenido'], ENT_QUOTES, 'UTF-8') ?>
    </p>

    <!-- Metadatos: conteo de palabras -->
    <p class="text-sm text-gray-600">
        <?php
        // Se llama a la función solicitada para contar el número de palabras del contenido
        $numeroPalabras = contar_palabras($post['contenido']);
        echo "Número de palabras: " . (int)$numeroPalabras;
        ?>
    </p>

    <!-- Tags renderizados como HTML -->
    <div class="mt-2">
        <p class="text-sm font-medium text-gray-700 mb-2">Etiquetas:</p>
        <?php
        // Se llama a la función solicitada para renderizar los tags como <span class='tag'>...</span>
        echo renderizar_tags_html($post['tags']);
        ?>
    </div>
</div>

<?php
require __DIR__ . '/partials/footer.php';
?>
