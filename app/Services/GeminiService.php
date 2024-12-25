<?php

namespace App\Services;

class GeminiService
{
    private string $url;
    private string $apiKey;
    private string $model;
    private string $version;
    private array $contentTypes;

    public function __construct()
    {
    }
}
