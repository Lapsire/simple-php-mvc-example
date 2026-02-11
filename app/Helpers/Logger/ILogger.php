<?php 

namespace App\Helpers\Logger;

interface ILogger
{
    public static function logMsg(string $message) : void;

    public static function logError(string $message) : void;

    public static function logInfo(string $message) : void;

    public static function logWarning(string $message) : void;
}

?>