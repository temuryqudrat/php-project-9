<?php

/** @var \Slim\Interfaces\RouteParserInterface $routes */

?>
<section class="mx-auto max-w-2xl rounded-lg border border-zinc-200 bg-zinc-100 p-6 sm:p-12">
    <h1 class="mb-3 text-4xl">404. Страница не найдена</h1>
    <p class="mb-4">Проверьте адрес или выберите сайт из списка.</p>
    <a class="text-blue-600 underline" href="<?= $routes->urlFor('urls.index') ?>">Перейти к списку сайтов</a>
</section>
