<?php

namespace App\Helper;

use Monolog\Level;
use Monolog\Logger as Monologger;
use Monolog\Handler\StreamHandler;
use Monolog\Handler\FilterHandler;

class Logger {
    private static ?Monologger $monologger = null;

    public static function log(): Monologger {
        if (self::$monologger === null) {
            self::$monologger = new Monologger('rf-logger');
            self::$monologger->pushHandler(new FilterHandler(new StreamHandler(__DIR__.'/../../log/debug.log'), Level::Debug, Level::Debug));
            self::$monologger->pushHandler(new FilterHandler(new StreamHandler(__DIR__.'/../../log/info.log'), Level::Info, Level::Info));
            self::$monologger->pushHandler(new FilterHandler(new StreamHandler(__DIR__.'/../../log/warning.log'), Level::Warning, Level::Warning));
            self::$monologger->pushHandler(new FilterHandler(new StreamHandler(__DIR__.'/../../log/error.log'), Level::Error, Level::Error));
        }
        return self::$monologger;
    }
}
