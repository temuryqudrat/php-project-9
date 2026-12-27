<?php

/** @var \Slim\Interfaces\RouteParserInterface $routes */
/** @var list<array{id: int, name: string, created_date: string, last_check_date: ?string, status_code: ?int}> $urls */

?>
<h1 class="mb-3 text-4xl">Сайты</h1>
<div class="overflow-x-auto">
    <table data-test="urls" class="w-full border-collapse text-left [&_td]:border [&_td]:border-zinc-300 [&_td]:p-2
                                  [&_th]:border [&_th]:border-zinc-300 [&_th]:p-2">
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Имя</th>
                <th scope="col">Дата создания</th>
                <th scope="col">Последняя проверка</th>
                <th scope="col">Код ответа</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($urls as $url) : ?>
                <tr>
                    <td><?= $url['id'] ?></td>
                    <td class="break-all">
                        <a class="text-blue-600 underline"
                           href="<?= $routes->urlFor('urls.show', ['id' => $url['id']]) ?>">
                            <?= htmlspecialchars($url['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                        </a>
                    </td>
                    <td><?= $url['created_date'] ?></td>
                    <td><?= $url['last_check_date'] ?? '' ?></td>
                    <td><?= $url['status_code'] ?? '' ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
