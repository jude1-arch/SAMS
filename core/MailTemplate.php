<?php

declare(strict_types=1);

namespace Core;

class MailTemplate
{
    private string $templatePath;

    public function __construct(string $templatePath = BASE_PATH . '/email-templates/')
    {
        $this->templatePath = rtrim($templatePath, '/') . '/';
    }

    public function render(string $type, array $data = []): string
    {
        $base = file_get_contents($this->templatePath . 'main.html');
        $content = file_get_contents($this->templatePath . $type . '.html');

        $data['year'] = date('Y');
        $data['link'] = $data['link'] ?? '#';
        $data['link_text'] = $data['link_text'] ?? "View Details";
        foreach ($data as $key => $value) {
            $safeValue = htmlspecialchars((string)$value);
            $content = str_replace('{{' . $key . '}}', $safeValue, $content);
            $base = str_replace('{{' . $key . '}}', $safeValue, $base);
        }

        return str_replace('{{content}}', $content, $base);
    }
}
