<?php

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Slim\Factory\AppFactory;
use Slim\Views\PhpRenderer;

require __DIR__ . '/../vendor/autoload.php';

$app = AppFactory::create();
$view = new PhpRenderer(__DIR__ . '/../templates');
$view->setLayout('layout.php');

$app->get(
    '/',
    static function (ServerRequestInterface $request, ResponseInterface $response) use ($view): ResponseInterface {
        return $view->render($response->withHeader('Content-Type', 'text/html; charset=UTF-8'), 'home.php');
    }
);

$app->addErrorMiddleware(false, true, true);
$app->run();
