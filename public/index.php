<?php

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Slim\Factory\AppFactory;

require __DIR__ . '/../vendor/autoload.php';

$app = AppFactory::create();

$app->get('/', static function (ServerRequestInterface $request, ResponseInterface $response): ResponseInterface {
    $response->getBody()->write('Анализатор страниц');

    return $response->withHeader('Content-Type', 'text/plain; charset=UTF-8');
});

$app->addErrorMiddleware(false, true, true);
$app->run();
