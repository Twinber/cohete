<?php

namespace pascualmg\cohete\ddd\Infrastructure\HttpServer\RequestHandler\Trait;

use Psr\Http\Message\ServerRequestInterface;

trait DetectLangTrait
{
    private function detectLang(ServerRequestInterface $request): string
    {
        $accept = $request->getHeaderLine('Accept-Language');
        if (!$accept) {
            return 'es';
        }
        $primary = strtolower(substr($accept, 0, 2));
        if ($primary === 'es') {
            return 'es';
        }
        if ($primary === 'en' || str_contains(strtolower($accept), 'en')) {
            return 'en';
        }
        return 'es';
    }
}
