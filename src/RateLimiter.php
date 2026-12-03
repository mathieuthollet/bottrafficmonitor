<?php
/**
 * 2007-2026 PrestaShop
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Academic Free License (AFL 3.0)
 * that is bundled with this package in the file LICENSE.txt.
 * It is also available through the world-wide-web at this URL:
 * http://opensource.org/licenses/afl-3.0.php
 * If you did not receive a copy of the license and are unable to
 * obtain it through the world-wide-web, please send an email
 * to license@prestashop.com so we can send you a copy immediately.
 *
 * DISCLAIMER
 *
 * Do not edit or add to this file if you wish to upgrade PrestaShop to newer
 * versions in the future. If you wish to customize PrestaShop for your
 * needs please refer to http://www.prestashop.com for more information.
 *
 * @author    AWebVision
 * @copyright 2007-2026 PrestaShop
 * @license   http://opensource.org/licenses/afl-3.0.php Academic Free License (AFL 3.0)
 */

namespace BotTrafficMonitor;

/**
 * Counts requests per IP and per minute without touching the database (APCu, or small files).
 */
class RateLimiter
{
    private const DIRECTORY = 'bottrafficmonitor/';

    public static function hit($ip)
    {
        $minute = (int) floor(time() / 60);
        $key = md5($ip);

        if (function_exists('apcu_inc') && function_exists('apcu_enabled') && apcu_enabled()) {
            $apcuKey = 'btm_rl_' . $key . '_' . $minute;
            apcu_add($apcuKey, 0, 120);
            $count = apcu_inc($apcuKey);
            if ($count !== false) {
                return (int) $count;
            }
        }

        return self::hitFile($key, $minute);
    }

    public static function cleanup()
    {
        $files = glob(self::getDirectory() . '*.rl');
        foreach (is_array($files) ? $files : array() as $file) {
            if (filemtime($file) < time() - 300) {
                @unlink($file);
            }
        }
    }

    public static function flush()
    {
        $files = glob(self::getDirectory() . '*');
        foreach (is_array($files) ? $files : array() as $file) {
            if (is_file($file)) {
                @unlink($file);
            }
        }
        @rmdir(self::getDirectory());
    }

    private static function hitFile($key, $minute)
    {
        $directory = self::getDirectory();
        if (!is_dir($directory) && !@mkdir($directory, 0775, true) && !is_dir($directory)) {
            return 0;
        }

        $handle = @fopen($directory . $key . '.rl', 'c+');
        if ($handle === false) {
            return 0;
        }

        $count = 1;
        if (flock($handle, LOCK_EX)) {
            $parts = explode(':', (string) stream_get_contents($handle));
            if (count($parts) === 2 && (int) $parts[0] === $minute) {
                $count = (int) $parts[1] + 1;
            }
            ftruncate($handle, 0);
            rewind($handle);
            fwrite($handle, $minute . ':' . $count);
            fflush($handle);
            flock($handle, LOCK_UN);
        }
        fclose($handle);

        return $count;
    }

    private static function getDirectory()
    {
        return _PS_CACHE_DIR_ . self::DIRECTORY;
    }
}
