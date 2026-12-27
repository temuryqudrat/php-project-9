<?php

declare(strict_types=1);

/** @var \Slim\Interfaces\RouteParserInterface $routes */
?>
<section class="mx-auto max-w-[55rem] rounded-lg border border-zinc-200 bg-zinc-100 p-6 sm:p-12">
    <h1 class="mb-3 text-4xl font-light sm:text-6xl">Анализатор страниц</h1>
    <p class="mb-4 text-xl">Бесплатно проверяйте сайты на SEO пригодность</p>
    <?php if (isset($error)) : ?>
        <p id="url-error" role="alert" class="mb-4 rounded-md border border-red-200 bg-red-50 p-3 text-red-900">
            <?= htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
        </p>
    <?php endif; ?>
    <form action="<?= $routes->urlFor('urls.store') ?>" method="post"
          class="grid gap-4 sm:grid-cols-[minmax(0,1fr)_auto] sm:gap-10">
        <label for="url" class="sr-only">URL сайта</label>
        <input id="url" name="url" type="text" inputmode="url" placeholder="https://www.example.com"
               value="<?= htmlspecialchars($url ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
               <?php if (isset($error)) : ?>
                   aria-invalid="true" aria-describedby="url-error"
               <?php endif; ?>
               class="w-full rounded-lg border-zinc-300 px-4 py-2.5 text-xl focus:border-blue-600 focus:ring-blue-600">
        <input type="submit" value="Проверить"
               class="cursor-pointer rounded-lg bg-blue-600 px-12 py-2.5 text-xl text-white uppercase
                      hover:bg-blue-700">
    </form>
</section>
