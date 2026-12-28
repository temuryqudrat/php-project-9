<?php

/** @var \Slim\Interfaces\RouteParserInterface $routes */

?>
<section class="mx-auto max-w-2xl rounded-lg border border-zinc-200 bg-zinc-100 p-6 sm:p-12">
    <h1 class="mb-3 text-4xl">500. Внутренняя ошибка сервера</h1>
    <p class="mb-4">Не удалось обработать запрос. Попробуйте ещё раз позже.</p>
    <a class="text-blue-600 underline" href="<?= $routes->urlFor('home') ?>">Вернуться на главную</a>
</section>
