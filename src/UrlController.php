<?php

declare(strict_types=1);

namespace App;

use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Exception\TransferException;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Slim\Exception\HttpNotFoundException;
use Slim\Flash\Messages;
use Slim\Interfaces\RouteParserInterface;
use Slim\Views\PhpRenderer;
use Valitron\Validator;

final class UrlController
{
    private const CHECK_FAILED_MESSAGE = 'Произошла ошибка при проверке, не удалось подключиться';

    public function __construct(
        private UrlRepository $urls,
        private PageAnalyzer $analyzer,
        private PhpRenderer $view,
        private Messages $flash,
        private RouteParserInterface $routes
    ) {
    }

    public function home(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        return $this->view->render($response, 'home.php');
    }

    public function store(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $submittedUrl = $request->getParsedBody()['url'] ?? '';
        $trimmedUrl = is_string($submittedUrl) ? trim($submittedUrl) : '';

        // Valitron's URL rule looks for lowercase scheme prefixes.
        $urlForValidation = is_string($submittedUrl) ? strtolower($trimmedUrl) : $submittedUrl;
        $validator = new Validator(['url' => $urlForValidation]);
        $validator->setPrependLabels(false);
        $validator->stopOnFirstFail();
        $validator->rule(static fn ($field, $value): bool => is_string($value), 'url')->message('Некорректный URL');
        $validator->rule('required', 'url')->message('URL не должен быть пустым');
        $validator->rule('lengthMax', 'url', 255)->message('URL превышает 255 символов');
        $validator->rule('regex', 'url', '~^https?://~')->message('Некорректный URL');
        $validator->rule('url', 'url')->message('Некорректный URL');

        if (!$validator->validate()) {
            return $this->view->render($response->withStatus(422), 'home.php', [
                'url' => $trimmedUrl,
                'error' => $validator->errors('url')[0],
            ]);
        }

        $parts = parse_url($trimmedUrl);
        $name = strtolower($parts['scheme'] . '://' . $parts['host']);
        if (isset($parts['port'])) {
            $name .= ':' . $parts['port'];
        }

        $result = $this->urls->add($name);
        $message = $result['created'] ? 'Страница успешно добавлена' : 'Страница уже существует';
        $this->flash->addMessage('success', $message);

        return $this->redirectToUrl($response, $result['id']);
    }

    public function index(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        return $this->view->render($response, 'urls.php', [
            'urls' => $this->urls->findAll(),
            'latestChecks' => $this->urls->findLatestChecks(),
        ]);
    }

    public function show(ServerRequestInterface $request, ResponseInterface $response, array $args): ResponseInterface
    {
        $url = $this->findUrl($request, $args['id']);

        return $this->view->render($response, 'url.php', [
            'url' => $url,
            'checks' => $this->urls->findChecks($url['id']),
        ]);
    }

    public function check(ServerRequestInterface $request, ResponseInterface $response, array $args): ResponseInterface
    {
        $url = $this->findUrl($request, $args['url_id']);
        $redirect = $this->redirectToUrl($response, $url['id']);

        try {
            $check = $this->analyzer->analyze($url['name']);
        } catch (ConnectException) {
            $this->flash->addMessage('error', self::CHECK_FAILED_MESSAGE);
            return $redirect;
        } catch (RequestException $exception) {
            $status = $exception->getResponse()?->getStatusCode();
            $message = $status === null
                ? self::CHECK_FAILED_MESSAGE
                : self::CHECK_FAILED_MESSAGE . ". Сайт вернул HTTP $status";
            $this->flash->addMessage('error', $message);
            return $redirect;
        } catch (TransferException) {
            $this->flash->addMessage('error', 'Произошла ошибка при проверке, не удалось выполнить запрос');
            return $redirect;
        }

        $this->urls->addCheck($url['id'], $check);
        $this->flash->addMessage('success', 'Страница успешно проверена');

        return $redirect;
    }

    private function findUrl(ServerRequestInterface $request, string $argument): array
    {
        // The route checks the digits. This also rejects IDs outside the positive integer range.
        $id = filter_var($argument, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $url = $id === false ? null : $this->urls->find($id);
        if ($url === null) {
            throw new HttpNotFoundException($request);
        }

        return $url;
    }

    private function redirectToUrl(ResponseInterface $response, int $id): ResponseInterface
    {
        $location = $this->routes->urlFor('urls.show', ['id' => $id]);

        return $response->withHeader('Location', $location)->withStatus(303);
    }
}
