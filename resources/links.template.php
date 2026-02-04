<?php
// LLAMAR A LA PLANTILLA DE INICIO
require __DIR__ . '/partials/header.php';
?>
<div class="border-b border-gray-200 pb-8 mb-8">
    <h2 class="text-4xl font-semibold text-gray-900 sm:text-5xl">Enlaces por categorías</h2>

    <p class="text-lg text-gray-600 w-full max-w-4xl">
        En esta sección los enlaces se muestran agrupados por categoría, utilizando un arreglo bidimensional en PHP.
    </p>
</div>

<div class="space-y-10">

    <?php
    // Bucle externo: recorre la primera dimensión (categorías)
    foreach ($enlacesCategorizados as $categoria => $enlaces):
    ?>
        <section class="border border-gray-200 rounded-lg p-6">
            <h3 class="text-2xl font-semibold text-gray-900 mb-4"><?= htmlspecialchars($categoria) ?></h3>

            <ul class="list-disc pl-6 space-y-3">
                <?php
                // Bucle interno: recorre la segunda dimensión (enlaces de la categoría)
                foreach ($enlaces as $enlace):
                    $url = $enlace['url'] ?? '#';
                    $descripcion = $enlace['descripcion'] ?? '';
                ?>
                    <li class="text-gray-700">
                        <a class="text-blue-700 hover:underline" href="<?= htmlspecialchars($url) ?>" target="_blank" rel="noopener noreferrer">
                            <?= htmlspecialchars($descripcion !== '' ? $descripcion : $url) ?>
                        </a>
                        <div class="text-xs text-gray-500 break-all mt-1"><?= htmlspecialchars($url) ?></div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    <?php endforeach; ?>

</div>

<?php
require __DIR__ . '/partials/footer.php';
?>
