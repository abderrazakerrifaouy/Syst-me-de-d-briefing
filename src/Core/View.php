<?php

namespace Core;

use eftec\bladeone\BladeOne;

class View
{
    private static BladeOne $blade;

    private static function init(): void
    {
        if (!isset(self::$blade)) {
            $views = __DIR__ . '/../views';
            $cache = __DIR__ . '/../cache';

            self::$blade = new BladeOne($views, $cache);
        }
    }

    public static function render(string $view, array $data = []): void
    {
        self::init();
        echo self::$blade->run($view, $data);
    }
}
