<?php

declare(strict_types=1);

use GuzzleHttp\Client;
use GuzzleHttp\Exception\TransferException;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Slim\Exception\HttpNotFoundException;
use Slim\Factory\AppFactory;
use Slim\Views\PhpRenderer;
use Symfony\Component\DomCrawler\Crawler;

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../src/database.php';

session_start();

$app = AppFactory::create();
$routes = $app->getRouteCollector()->getRouteParser();
$view = new PhpRenderer(__DIR__ . '/../templates');
$view->setLayout('layout.php');
$view->addAttribute('routes', $routes);
$view->addAttribute('flashMessages', $_SESSION['flashMessages'] ?? []);
unset($_SESSION['flashMessages']);

$app->get('/', static function (ServerRequestInterface $request, ResponseInterface $response) use ($view) {
    return $view->render($response, 'home.php');
})->setName('home');

$app->post('/urls', static function (
    ServerRequestInterface $request,
    ResponseInterface $response
) use (
    $view,
    $routes
) {
    $submittedUrl = $request->getParsedBody()['url'] ?? '';
    $url = is_string($submittedUrl) ? trim($submittedUrl) : '';
    $parts = parse_url($url);
    $error = match (true) {
        !is_string($submittedUrl) => 'Некорректный URL',
        $url === '' => 'URL не должен быть пустым',
        strlen($url) > 255 => 'URL превышает 255 символов',
        filter_var($url, FILTER_VALIDATE_URL) === false,
        !in_array(strtolower($parts['scheme'] ?? ''), ['http', 'https'], true) => 'Некорректный URL',
        default => null,
    };

    if ($error !== null) {
        return $view->render($response->withStatus(422), 'home.php', [
            'url' => $url,
            'error' => $error,
        ]);
    }

    $name = strtolower($parts['scheme'] . '://' . $parts['host']);
    if (isset($parts['port'])) {
        $name .= ':' . $parts['port'];
    }

    $pdo = connectToDatabase();
    $insert = $pdo->prepare('INSERT INTO urls (name) VALUES (?) ON CONFLICT (name) DO NOTHING RETURNING id');
    $insert->execute([$name]);
    $id = $insert->fetchColumn();
    $message = 'Страница успешно добавлена';

    if ($id === false) {
        $existing = $pdo->prepare('SELECT id FROM urls WHERE name = ?');
        $existing->execute([$name]);
        $id = $existing->fetchColumn();
        $message = 'Страница уже существует';
    }

    $_SESSION['flashMessages'][] = ['message' => $message, 'type' => 'success'];
    return $response->withHeader('Location', $routes->urlFor('urls.show', ['id' => $id]))->withStatus(303);
})->setName('urls.store');

$app->get('/urls', static function (ServerRequestInterface $request, ResponseInterface $response) use ($view) {
    $urls = connectToDatabase()->query(
        'SELECT urls.id, urls.name, CAST(urls.created_at AS date) AS created_date,
                CAST(last_check.created_at AS date) AS last_check_date, last_check.status_code
         FROM urls
         LEFT JOIN LATERAL (
             SELECT created_at, status_code FROM url_checks WHERE url_id = urls.id
             ORDER BY created_at DESC, id DESC LIMIT 1
         ) AS last_check ON true
         ORDER BY urls.created_at DESC, urls.id DESC'
    )->fetchAll();

    return $view->render($response, 'urls.php', ['urls' => $urls]);
})->setName('urls.index');

$app->get('/urls/{id:[0-9]+}', static function (
    ServerRequestInterface $request,
    ResponseInterface $response,
    array $args
) use ($view) {
    $id = filter_var($args['id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id === false) {
        throw new HttpNotFoundException($request);
    }

    $pdo = connectToDatabase();
    $query = $pdo->prepare('SELECT id, name, created_at FROM urls WHERE id = ?');
    $query->execute([$id]);
    $url = $query->fetch();

    if ($url === false) {
        throw new HttpNotFoundException($request);
    }

    $checks = $pdo->prepare(
        'SELECT id, status_code, h1, title, description, CAST(created_at AS date) AS created_date
         FROM url_checks WHERE url_id = ? ORDER BY created_at DESC, id DESC'
    );
    $checks->execute([$id]);

    return $view->render($response, 'url.php', ['url' => $url, 'checks' => $checks->fetchAll()]);
})->setName('urls.show');

$app->post('/urls/{url_id:[0-9]+}/checks', static function (
    ServerRequestInterface $request,
    ResponseInterface $response,
    array $args
) use ($routes) {
    $id = filter_var($args['url_id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id === false) {
        throw new HttpNotFoundException($request);
    }

    $pdo = connectToDatabase();
    $query = $pdo->prepare('SELECT name FROM urls WHERE id = ?');
    $query->execute([$id]);
    $name = $query->fetchColumn();
    if ($name === false) {
        throw new HttpNotFoundException($request);
    }

    $redirect = $response->withHeader('Location', $routes->urlFor('urls.show', ['id' => $id]))->withStatus(303);
    $client = new Client([
        'http_errors' => false,
        'connect_timeout' => 3,
        'timeout' => 10,
    ]);

    try {
        $page = $client->request('GET', $name);
    } catch (TransferException) {
        $_SESSION['flashMessages'][] = [
            'message' => 'Произошла ошибка при проверке, не удалось подключиться',
            'type' => 'error',
        ];
        return $redirect;
    }

    $crawler = new Crawler();
    $crawler->addContent((string) $page->getBody(), $page->getHeaderLine('Content-Type') ?: 'text/html');
    $h1 = $crawler->filter('h1');
    $title = $crawler->filter('title');
    $description = $crawler->filter('meta[name="description"][content]');

    $insert = $pdo->prepare(
        'INSERT INTO url_checks (url_id, status_code, h1, title, description) VALUES (?, ?, ?, ?, ?)'
    );
    $insert->execute([
        $id,
        $page->getStatusCode(),
        $h1->count() > 0 ? $h1->text() : null,
        $title->count() > 0 ? $title->text() : null,
        $description->count() > 0 ? $description->attr('content') : null,
    ]);

    $_SESSION['flashMessages'][] = ['message' => 'Страница успешно проверена', 'type' => 'success'];
    return $redirect;
})->setName('checks.store');

$app->addBodyParsingMiddleware();
$app->addErrorMiddleware(false, true, true);
$app->run();
