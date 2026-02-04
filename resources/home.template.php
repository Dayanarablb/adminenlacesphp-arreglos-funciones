<?php
// LLAMAR A LA PLANTILLA DE INICIO
require __DIR__ . '/partials/header.php';
?>

<div class="border-b border-gray-200 pb-8 mb-8">
    <h2 class="text-4xl font-semibold text-gray-900 sm:text-5xl">Publicaciones recientes</h2>

    <p class="text-lg text-gray-600 w-full max-w-4xl">
        Lorem ipsum dolor sit amet consectetur adipisicing elit. Neque suscipit qui necessitatibus officiis soluta voluptatum numquam a aperiam quasi nemo quas ullam eaque, optio modi nam ut odit dolore. Impedit.
    </p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-x-8 gap-y-16">

    <?php if (!is_array($posts) || count($posts) === 0): ?>
        <p class="text-gray-600">No hay publicaciones disponibles.</p>
    <?php else: ?>

        <!-- foreach -->
        <?php foreach ($posts as $post): ?>
            <article>
                <h3 class="text-lg font-semibold text-gray-900 hover:text-gray-600">
                    <!-- Uso de Query Params -->
                    <a href="/post?id=<?= (int)$post['id'] ?>">
                        <?= htmlspecialchars($post['title'] ?? '') ?>
                    </a>
                </h3>

                <p class="mt-2 text-sm text-gray-600">
                    <?= htmlspecialchars($post['excerpt'] ?? '') ?>
                </p>
            </article>
        <?php endforeach; ?>
        <!-- endforeach -->

    <?php endif; ?>

</div>

<?php
require __DIR__ . '/partials/footer.php';
?>
