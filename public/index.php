<?php

declare(strict_types=1);

use App\PageErrorHandler;
use App\UrlController;
use DI\Container;
use GuzzleHttp\Client;
use Psr\Http\Message\ResponseFactoryInterface;
use Slim\Factory\AppFactory;
use Slim\Flash\Messages;
use Slim\Interfaces\CallableResolverInterface;
use Slim\Interfaces\RouteParserInterface;
use Slim\Views\PhpRenderer;

require __DIR__ . '/../vendor/autoload.php';

session_start();

$container = new Container();
$container->set(Messages::class, static fn (): Messages => new Messages());
$container->set(Client::class, static fn (): Client => new Client([
    'connect_timeout' => 3,
    'timeout' => 10,
]));
$container->set(PhpRenderer::class, static function (RouteParserInterface $routes, Messages $flash): PhpRenderer {
    $view = new PhpRenderer(__DIR__ . '/../templates');
    $view->setLayout('layout.php');
    $view->addAttribute('routes', $routes);
    $view->addAttribute('flashMessages', $flash->getMessages());

    return $view;
});

AppFactory::setContainer($container);
$app = AppFactory::create();
$container->set(RouteParserInterface::class, $app->getRouteCollector()->getRouteParser());
$container->set(CallableResolverInterface::class, $app->getCallableResolver());
$container->set(ResponseFactoryInterface::class, $app->getResponseFactory());

$app->get('/', UrlController::class . ':home')->setName('home');
$app->post('/urls', UrlController::class . ':store')->setName('urls.store');
$app->get('/urls', UrlController::class . ':index')->setName('urls.index');
$app->get('/urls/{id:[0-9]+}', UrlController::class . ':show')->setName('urls.show');
$app->post('/urls/{url_id:[0-9]+}/checks', UrlController::class . ':check')->setName('checks.store');

$app->addBodyParsingMiddleware();
$app->addRoutingMiddleware();
$app->addErrorMiddleware(false, true, true)->setDefaultErrorHandler(PageErrorHandler::class);
$app->run();
