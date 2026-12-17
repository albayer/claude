<?php
/**
 * Şablon motoru (düz PHP). Şablonlar templates/ altındadır.
 * Çıktılar şablonlarda e() ile kaçışlanır.
 */
final class View
{
    public static function render(string $template, array $data = [], ?string $layout = 'layout'): void
    {
        $content = self::capture($template, $data);
        if ($layout === null) {
            echo $content;
            return;
        }
        echo self::capture($layout, array_merge($data, ['content' => $content]));
    }

    public static function capture(string $template, array $data = []): string
    {
        $file = App::root('templates/' . $template . '.php');
        if (!is_file($file)) {
            throw new RuntimeException("Şablon bulunamadı: $template");
        }
        extract($data, EXTR_SKIP);
        ob_start();
        require $file;
        return (string) ob_get_clean();
    }

    public static function partial(string $template, array $data = []): void
    {
        echo self::capture('partials/' . $template, $data);
    }
}
