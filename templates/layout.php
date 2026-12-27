<?php

/** @var \Slim\Interfaces\RouteParserInterface $routes */
/** @var string $content */

?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Анализатор страниц</title>
    <link href="/assets/css/main.css" rel="stylesheet" />
</head>
<body class="flex min-h-screen flex-col bg-white text-zinc-800">
    <nav class="flex flex-wrap items-center gap-x-6 gap-y-2 bg-zinc-900 px-4 py-3.5 text-white">
        <a class="text-xl" href="<?= $routes->urlFor('home') ?>">Анализатор страниц</a>
        <a class="text-zinc-300 hover:text-white" href="<?= $routes->urlFor('home') ?>">Главная</a>
        <a class="text-zinc-300 hover:text-white" href="<?= $routes->urlFor('urls.index') ?>">Сайты</a>
    </nav>
    <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-4">
        <?php foreach ($flashMessages ?? [] as $message) : ?>
            <div role="alert" class="mb-4 rounded-md border border-blue-200 bg-blue-50 px-4 py-3 text-blue-900">
                <?= htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
            </div>
        <?php endforeach; ?>
        <?= $content ?>
    </main>
    <footer class="border-t border-zinc-200 py-4 text-center">
        <a class="text-blue-600 underline hover:text-blue-800" href="https://ru.hexlet.io/">Hexlet</a>
    </footer>
</body>
</html>
