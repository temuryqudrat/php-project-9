<?php

declare(strict_types=1);

namespace App;

use Psr\Http\Message\ResponseFactoryInterface;
use Psr\Http\Message\ResponseInterface;
use Slim\Handlers\ErrorHandler;
use Slim\Interfaces\CallableResolverInterface;
use Slim\Views\PhpRenderer;

final class PageErrorHandler extends ErrorHandler
{
    public function __construct(
        CallableResolverInterface $callableResolver,
        ResponseFactoryInterface $responseFactory,
        private PhpRenderer $view
    ) {
        parent::__construct($callableResolver, $responseFactory);
    }

    protected function determineStatusCode(): int
    {
        return $this->exception->getCode() === 404 ? 404 : 500;
    }

    protected function respond(): ResponseInterface
    {
        $response = $this->responseFactory->createResponse($this->statusCode)
            ->withHeader('Content-Type', 'text/html; charset=utf-8');
        $template = $this->statusCode === 404 ? '404.php' : '500.php';

        return $this->view->render($response, $template);
    }
}
