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

class BotTrafficHandler
{
    public const BOT_KEYWORDS = array(
        'bot', 'crawl', 'spider', 'slurp', 'fetch', 'scanner', 'scraper', 'curl', 'wget', 'python-requests', 'headless',
    );

    public const RESPONSE_CODES = array(403, 429, 410);

    private const DEFAULT_RETRY_AFTER = 3600;

    private $module;

    public function __construct(\Module $module)
    {
        $this->module = $module;
    }

    /**
     * Runs before the front controller is built: the language context may not be available yet.
     */
    public function handle(array $params)
    {
        if (!(bool) \Configuration::get('BTM_ENABLED')) {
            return;
        }

        $ip = ClientIp::get();
        $userAgent = isset($_SERVER['HTTP_USER_AGENT']) ? trim((string) $_SERVER['HTTP_USER_AGENT']) : '';

        Statistics::countRequest();

        $result = RuleManager::check($ip, $userAgent);
        $rule = $result['rule'];
        if ($rule === null && !$result['ip_allowed']) {
            $rule = $this->applyRateLimit($ip);
        }

        if ($rule !== null) {
            RuleManager::recordHit($rule['id']);
            $this->logVisit($ip, $userAgent, (int) $rule['id']);
            $alerts = new AlertManager($this->module);
            $alerts->checkAndSend();
            $this->purgeSometimes();
            $this->respond($rule);
        }

        if ($this->isBot($userAgent)) {
            $this->logVisit($ip, $userAgent, 0);
            $alerts = new AlertManager($this->module);
            $alerts->checkAndSend();
        }

        $this->purgeSometimes();
    }

    private function applyRateLimit($ip)
    {
        $limit = (int) \Configuration::get('BTM_RATE_LIMIT');
        if ($limit < 1 || RateLimiter::hit($ip) <= $limit) {
            return null;
        }

        return RuleManager::blockTemporarily($ip, max(1, (int) \Configuration::get('BTM_AUTO_BLOCK_MINUTES')));
    }

    private function respond(array $rule)
    {
        $code = (int) \Configuration::get('BTM_RESPONSE_CODE');
        if (!in_array($code, self::RESPONSE_CODES, true)) {
            $code = 403;
        }

        $path = (string) parse_url(isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '', PHP_URL_PATH);
        $headers = array(
            'Content-Type: text/plain; charset=utf-8',
            'X-Content-Type-Options: nosniff',
            'Cache-Control: no-store',
        );

        if ((bool) \Configuration::get('BTM_ROBOTS_DISALLOW') && preg_match('~/robots\.txt$~i', $path) === 1) {
            $code = 200;
            $body = "User-agent: *\nDisallow: /\n";
        } else {
            $message = (string) \Configuration::get('BTM_RESPONSE_MESSAGE');
            $body = $message !== '' ? $message : 'Access denied.';
            if ($code === 429) {
                $retry = $rule['expire'] > time() ? $rule['expire'] - time() : self::DEFAULT_RETRY_AFTER;
                $headers[] = 'Retry-After: ' . (int) $retry;
            }
        }

        if (!headers_sent()) {
            http_response_code($code);
            foreach ($headers as $header) {
                header($header);
            }
        }

        exit($body);
    }

    private function isBot($userAgent)
    {
        $pattern = '/' . implode('|', array_map(function ($keyword) {
            return preg_quote($keyword, '/');
        }, self::BOT_KEYWORDS)) . '/i';

        return $userAgent !== '' && preg_match($pattern, $userAgent) === 1;
    }

    private function logVisit($ip, $userAgent, $idRule)
    {
        $uri = isset($_SERVER['REQUEST_URI']) ? (string) $_SERVER['REQUEST_URI'] : '';
        $method = isset($_SERVER['REQUEST_METHOD']) ? (string) $_SERVER['REQUEST_METHOD'] : 'GET';

        \Db::getInstance()->insert('bottrafficmonitor_log', array(
            'ip_address' => pSQL($ip),
            'user_agent' => pSQL(\Tools::substr($userAgent, 0, 512), true),
            'request_uri' => pSQL(\Tools::substr($uri, 0, 2048), true),
            'method' => pSQL(\Tools::substr($method, 0, 8)),
            'blocked' => $idRule > 0 ? 1 : 0,
            'id_bottrafficmonitor_rule' => $idRule,
            'date_add' => date('Y-m-d H:i:s'),
        ));
    }

    private function purgeSometimes()
    {
        if (mt_rand(1, 100) !== 1) {
            return;
        }

        $retention = max(1, (int) \Configuration::get('BTM_RETENTION_DAYS'));
        \Db::getInstance()->delete(
            'bottrafficmonitor_log',
            '`date_add` < DATE_SUB(NOW(), INTERVAL ' . (int) $retention . ' DAY)'
        );
        Statistics::purge($retention);
        RuleManager::purgeExpiredAutomaticRules();
        RateLimiter::cleanup();
    }
}
