<?php

declare(strict_types=1);

?>
<section class="mx-auto max-w-[55rem] rounded-lg border border-zinc-200 bg-zinc-100 p-6 sm:p-12">
    <h1 class="mb-3 text-4xl font-light sm:text-6xl">Анализатор страниц</h1>
    <p class="mb-4 text-xl">Бесплатно проверяйте сайты на SEO пригодность</p>
    <form action="/urls" method="post" class="grid gap-4 sm:grid-cols-[minmax(0,1fr)_auto] sm:gap-10">
        <label for="url" class="sr-only">URL сайта</label>
        <input id="url" name="url[name]" type="text" inputmode="url" placeholder="https://www.example.com"
               class="w-full rounded-lg border-zinc-300 px-4 py-2.5 text-xl focus:border-blue-600 focus:ring-blue-600">
        <button type="submit" class="rounded-lg bg-blue-600 px-12 py-2.5 text-xl text-white hover:bg-blue-700">
            ПРОВЕРИТЬ
        </button>
    </form>
</section>
