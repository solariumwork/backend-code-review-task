<?php

declare(strict_types=1);

namespace Raketa\BackendTestTask\Controller;

use Nyholm\Psr7\Response;

final class JsonResponse
{
    public static function create(array|\JsonSerializable $data, int $status = 200, array $headers = []): Response
    {
        $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);

        $headers = array_merge(['Content-Type' => 'application/json; charset=utf-8'], $headers);

        return new Response($status, $headers, $json);
    }
}
