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
 * Resolves the visitor IP, optionally from a header set by a CDN or reverse proxy.
 */
class ClientIp
{
    /** Configuration value => $_SERVER key */
    public const HEADERS = array(
        'cf' => 'HTTP_CF_CONNECTING_IP',
        'true_client' => 'HTTP_TRUE_CLIENT_IP',
        'real_ip' => 'HTTP_X_REAL_IP',
        'forwarded_for' => 'HTTP_X_FORWARDED_FOR',
    );

    public static function get()
    {
        $option = (string) \Configuration::get('BTM_IP_HEADER');
        if ($option !== '' && isset(self::HEADERS[$option], $_SERVER[self::HEADERS[$option]])) {
            $ip = self::extract((string) $_SERVER[self::HEADERS[$option]]);
            if ($ip !== null) {
                return $ip;
            }
        }

        return isset($_SERVER['REMOTE_ADDR']) ? (string) $_SERVER['REMOTE_ADDR'] : '';
    }

    /**
     * Takes the first valid address of a (possibly comma separated) header value.
     */
    private static function extract($value)
    {
        foreach (explode(',', $value) as $candidate) {
            $candidate = trim($candidate);
            if (filter_var($candidate, FILTER_VALIDATE_IP) !== false) {
                return $candidate;
            }
        }

        return null;
    }
}
