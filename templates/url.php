<?php

/** @var \Slim\Interfaces\RouteParserInterface $routes */
/** @var array{id: int, name: string, created_at: string} $url */
/** @var list<array{
 *     id: int, status_code: ?int, h1: ?string, title: ?string, description: ?string, created_date: string
 * }> $checks
 */
$name = htmlspecialchars($url['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

?>
<h1 class="mb-3 text-4xl break-all">Сайт: <?= $name ?></h1>
<table data-test="url" class="w-full border-collapse text-left [&_td]:border [&_td]:border-zinc-300 [&_td]:p-2
                             [&_th]:border [&_th]:border-zinc-300 [&_th]:p-2 [&_th]:font-normal">
    <tbody>
        <tr>
            <th scope="row">ID</th>
            <td><?= $url['id'] ?></td>
        </tr>
        <tr class="bg-zinc-100">
            <th scope="row">Имя</th>
            <td class="break-all"><?= $name ?></td>
        </tr>
        <tr>
            <th scope="row">Дата создания</th>
            <td><?= substr($url['created_at'], 0, 19) ?></td>
        </tr>
    </tbody>
</table>

<h2 class="mt-14 mb-4 text-3xl">Проверки</h2>
<form method="post" action="<?= $routes->urlFor('checks.store', ['url_id' => $url['id']]) ?>" class="mb-6">
    <input type="submit" value="Запустить проверку"
           class="cursor-pointer rounded-md bg-blue-600 px-3 py-2 text-white hover:bg-blue-700">
</form>
<table data-test="checks" class="w-full border-collapse text-left [&_td]:border [&_td]:border-zinc-300 [&_td]:p-2
                                [&_th]:border [&_th]:border-zinc-300 [&_th]:p-2">
    <thead>
        <tr>
            <th scope="col">ID</th>
            <th scope="col">Код ответа</th>
            <th scope="col">h1</th>
            <th scope="col">title</th>
            <th scope="col">description</th>
            <th scope="col">Дата создания</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($checks as $check) : ?>
            <tr>
                <td><?= $check['id'] ?></td>
                <td><?= $check['status_code'] ?? '' ?></td>
                <?php foreach (['h1', 'title', 'description'] as $field) : ?>
                    <?php
                    $value = $check[$field] ?? '';
                    $suffix = '....';
                    if (mb_strlen($value, 'UTF-8') > 200) {
                        $value = mb_substr($value, 0, 200 - strlen($suffix), 'UTF-8') . $suffix;
                    }
                    ?>
                    <td class="break-all"><?= htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
                <?php endforeach; ?>
                <td><?= $check['created_date'] ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
