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

class IpMatcher
{
    public const TYPE_EXACT = 'exact';

    public const TYPE_CIDR = 'cidr';

    public const TYPE_RANGE = 'range';

    /**
     * Returns the match type of an IP rule (single address, CIDR block or "start-end" range), or null if invalid.
     */
    public static function detectType($rule)
    {
        $rule = trim((string) $rule);
        if (self::toBinary($rule) !== false) {
            return self::TYPE_EXACT;
        }

        if (strpos($rule, '/') !== false) {
            list($network, $bits) = explode('/', $rule, 2);
            $binary = self::toBinary(trim($network));
            if ($binary !== false && ctype_digit($bits) && (int) $bits <= strlen($binary) * 8) {
                return self::TYPE_CIDR;
            }

            return null;
        }

        if (strpos($rule, '-') !== false) {
            list($start, $end) = array_map('trim', explode('-', $rule, 2));
            $startBinary = self::toBinary($start);
            $endBinary = self::toBinary($end);
            if ($startBinary !== false && $endBinary !== false
                && strlen($startBinary) === strlen($endBinary) && strcmp($startBinary, $endBinary) <= 0) {
                return self::TYPE_RANGE;
            }
        }

        return null;
    }

    public static function matches($ip, $rule, $type)
    {
        $ipBinary = self::toBinary($ip);
        if ($ipBinary === false) {
            return false;
        }

        switch ($type) {
            case self::TYPE_EXACT:
                return self::toBinary($rule) === $ipBinary;
            case self::TYPE_CIDR:
                return self::matchesCidr($ipBinary, $rule);
            case self::TYPE_RANGE:
                return self::matchesRange($ipBinary, $rule);
        }

        return false;
    }

    private static function matchesCidr($ipBinary, $rule)
    {
        list($network, $bits) = array_pad(explode('/', $rule, 2), 2, '');
        $networkBinary = self::toBinary(trim($network));
        if ($networkBinary === false || strlen($networkBinary) !== strlen($ipBinary) || !ctype_digit($bits)) {
            return false;
        }

        $bits = (int) $bits;
        $bytes = intdiv($bits, 8);
        if (substr($ipBinary, 0, $bytes) !== substr($networkBinary, 0, $bytes)) {
            return false;
        }

        $remaining = $bits % 8;
        if ($remaining === 0) {
            return true;
        }

        $mask = (0xFF << (8 - $remaining)) & 0xFF;

        return (ord($ipBinary[$bytes]) & $mask) === (ord($networkBinary[$bytes]) & $mask);
    }

    private static function matchesRange($ipBinary, $rule)
    {
        list($start, $end) = array_pad(array_map('trim', explode('-', $rule, 2)), 2, '');
        $startBinary = self::toBinary($start);
        $endBinary = self::toBinary($end);

        return $startBinary !== false && $endBinary !== false
            && strlen($startBinary) === strlen($ipBinary) && strlen($endBinary) === strlen($ipBinary)
            && strcmp($ipBinary, $startBinary) >= 0 && strcmp($ipBinary, $endBinary) <= 0;
    }

    private static function toBinary($ip)
    {
        if (filter_var($ip, FILTER_VALIDATE_IP) === false) {
            return false;
        }

        return inet_pton($ip);
    }
}
