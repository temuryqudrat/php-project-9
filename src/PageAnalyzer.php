<?php

declare(strict_types=1);

namespace App;

use GuzzleHttp\Client;
use Symfony\Component\DomCrawler\Crawler;

final class PageAnalyzer
{
    public function __construct(private Client $client)
    {
    }

    /** @return array{status_code: int, h1: ?string, title: ?string, description: ?string} */
    public function analyze(string $url): array
    {
        $page = $this->client->request('GET', $url);
        $crawler = new Crawler();
        $crawler->addContent((string) $page->getBody(), $page->getHeaderLine('Content-Type') ?: 'text/html');
        $h1 = $crawler->filter('h1');
        $title = $crawler->filter('title');
        $description = $crawler->filter('meta[name="description"][content]');

        return [
            'status_code' => $page->getStatusCode(),
            'h1' => $h1->count() > 0 ? $h1->text() : null,
            'title' => $title->count() > 0 ? $title->text() : null,
            'description' => $description->count() > 0 ? $description->attr('content') : null,
        ];
    }
}
