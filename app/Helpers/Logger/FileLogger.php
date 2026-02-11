<?php 

namespace App\Helpers\Logger;

use App\Helpers\Logger\ILogger;

class FileLogger implements ILogger
{

    public const DEFAULT_LOG_PATH = "files/logs/logs.txt";

    public static function logMsg(string $message): void
    {
        $file = fopen(defined('LOG_FILE') ? LOG_FILE : self::DEFAULT_LOG_PATH, "a");

        if ($file === false) {
            die("FileLogger : impossible to open or create file at path : " . (defined('LOG_FILE') ? LOG_FILE : self::DEFAULT_LOG_PATH));
        }

        if (fwrite($file, $message) === false) {
            die("FileLogger : impossible to write on file at path : " . (defined('LOG_FILE') ? LOG_FILE : self::DEFAULT_LOG_PATH));
        }

        fclose($file);
    }

    public static function logError(string $message): void
    {
        FileLogger::logMsg("[ERROR] " . date('Y-m-d H:i:s') . " : $message\n");
    }

    public static function logInfo(string $message): void
    {
        FileLogger::logMsg("[INFO] " . date('Y-m-d H:i:s') . " : $message\n");
    }

    public static function logWarning(string $message): void
    {
        FileLogger::logMsg("[WARNING] " . date('Y-m-d H:i:s') . " : $message\n");
    }
}

?>