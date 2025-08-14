<?php

namespace PhpFit\File;

class FileSystem
{
    public static function cleanUp(string $path): bool
    {
        if (!is_dir($path)) {
            return true;
        }
        $files = self::scan($path);
        if ($files) {
            return true;
        }
        $parent = dirname($path);
        self::rmdir($path);
        return self::cleanUp($parent);
    }

    public static function copy(string $source, string $target): bool
    {
        $target_dir = dirname($target);
        self::mkdir($target_dir);
        return copy($source, $target);
    }

    public static function mkdir(string $path): bool
    {
        if (is_dir($path)) {
            return true;
        }
        return mkdir($path, 0777, true);
    }

    public static function rmdir(string $path): bool
    {
        $files = self::scan($path);
        if ($files) {
            foreach ($files as $file) {
                $file_abs = $path . '/' . $file;
                if (is_dir($file_abs)) {
                    self::rmdir($file_abs);
                } else {
                    unlink($file_abs);
                }
            }
        }

        return rmdir($path);
    }

    public static function scan(string $path): array
    {
        if (!is_dir($path)) {
            return [];
        }

        $files = scandir($path);
        $files = array_diff($files, ['.', '..']);
        return array_values($files);
    }

    public static function write(string $path, string $text, string $mode = 'w'): bool
    {
        $fname = basename($path);
        $dname = dirname($path);
        if (!self::mkdir($dname)) {
            return false;
        }

        if (false === ($f = fopen($path, $mode))) {
            return false;
        }
        fwrite($f, $text);
        return fclose($f);
    }
}
