<?php

/** @var array{id: int, name: string, created_at: string} $url */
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
