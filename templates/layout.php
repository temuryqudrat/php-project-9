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
        <?php foreach ($flashMessages ?? [] as $flash) : ?>
            <?php
            $message = is_string($flash) ? $flash : $flash['message'];
            $colors = ($flash['type'] ?? '') === 'error'
                ? 'border-red-200 bg-red-50 text-red-900'
                : 'border-green-200 bg-green-50 text-green-900';
            ?>
            <div role="alert" class="mb-4 rounded-md border px-4 py-3 <?= $colors ?>">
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
