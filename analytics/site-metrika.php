<?php
declare(strict_types=1);

function withSiteMetrika(string $html, string $page): string
{
    // Do not change any other directives; admin and preview never call this function.
    $pattern = '~(<meta http-equiv="Content-Security-Policy" content=")([^"]+)(">)~i';
    $updated = preg_replace_callback($pattern, static function (array $match): string {
        $policy = html_entity_decode($match[2], ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $replacements = [
            "script-src 'self';" => "script-src 'self' https://mc.yandex.ru https://yastatic.net;",
            "img-src 'self' data:;" => "img-src 'self' data: https://mc.yandex.ru;",
            "connect-src 'none';" => "connect-src https://mc.yandex.ru;",
        ];
        foreach (array_keys($replacements) as $directive) {
            if (substr_count($policy, $directive) !== 1) {
                return $match[0];
            }
        }
        return $match[1] . strtr($policy, $replacements) . $match[3];
    }, $html, 1, $changes);
    if ($changes !== 1 || $updated === null || $updated === $html || !str_contains($updated, '</head>') || !str_contains($updated, '</body>')) {
        return $html;
    }
    $head = '<link rel="stylesheet" href="/assets/site-metrika.css?v=1"><script defer src="/assets/site-metrika.js?v=1"></script>';
    $body = '<section class="metrika-consent" id="metrika-consent" aria-label="Настройки аналитики" hidden>'
          . '<p>Разрешить Яндекс Метрике считать посещения? <a href="/privacy/#site-analytics">Подробнее</a></p>'
          . '<div><button type="button" id="metrika-yes">Разрешить</button> <button type="button" id="metrika-no">Нет, спасибо</button></div></section>'
          . '<button type="button" id="metrika-settings" class="metrika-settings" hidden>Настройки аналитики</button>';
    if ($page === 'privacy') {
        $body = '<section class="metrika-details" id="site-analytics"><h2>Аналитика сайта</h2>'
            . '<p>С вашего разрешения Яндекс Метрика использует файлы cookie для статистики посещений. '
            . 'Запись сеансов (Вебвизор) отключена. Выбор можно изменить кнопкой «Настройки аналитики».</p></section>' . $body;
    }
    return str_replace(['</head>', '</body>'], [$head . '</head>', $body . '</body>'], $updated);
}
