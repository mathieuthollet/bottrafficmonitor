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

class AlertManager
{
    public const WINDOW_MINUTES = 10;

    private const COOLDOWN_SECONDS = 3600;

    private const CHECK_INTERVAL = 60;

    private const STATE_FILE = 'bottrafficmonitor_alerts.json';

    private $module;

    public function __construct(\Module $module)
    {
        $this->module = $module;
    }

    public function checkAndSend()
    {
        $threshold = (int) \Configuration::get('BTM_ALERT_THRESHOLD');
        if (!(bool) \Configuration::get('BTM_ALERT_ENABLED') || $threshold < 1) {
            return;
        }

        $handle = @fopen(_PS_CACHE_DIR_ . self::STATE_FILE, 'c+');
        if ($handle === false) {
            \PrestaShopLogger::addLog('Bot Traffic Monitor: cannot open alert state file.', 3);

            return;
        }
        if (!flock($handle, LOCK_EX | LOCK_NB)) {
            fclose($handle);

            return;
        }
        try {
            $content = stream_get_contents($handle);
            $state = $content === '' ? array('last_check' => 0, 'sent' => array()) : json_decode($content, true);
            if (!is_array($state) || !isset($state['last_check'], $state['sent']) || !is_array($state['sent'])) {
                \PrestaShopLogger::addLog('Bot Traffic Monitor: invalid alert state file.', 3);

                return;
            }
            $now = time();
            if ($now - (int) $state['last_check'] < self::CHECK_INTERVAL) {
                return;
            }
            $state['last_check'] = $now;
            foreach ($state['sent'] as $key => $sentAt) {
                if ($now - (int) $sentAt >= self::COOLDOWN_SECONDS) {
                    unset($state['sent'][$key]);
                }
            }
            if (!$this->saveState($handle, $state)) {
                return;
            }

            $since = date('Y-m-d H:i:s', $now - self::WINDOW_MINUTES * 60);
            $ips = $this->getExceeding('ip_address', $since, $threshold, $state['sent']);
            $agents = $this->getExceeding('user_agent', $since, $threshold, $state['sent']);
            if ($ips === false || $agents === false || (!$ips && !$agents)) {
                return;
            }
            if ($this->send($ips, $agents, $threshold)) {
                foreach (array_merge($ips, $agents) as $entry) {
                    $state['sent'][$entry['key']] = time();
                }
                $this->saveState($handle, $state);
            }
        } finally {
            flock($handle, LOCK_UN);
            fclose($handle);
        }
    }

    public static function getRecipients()
    {
        $recipients = array();
        foreach (explode(',', (string) \Configuration::get('BTM_ALERT_EMAIL')) as $email) {
            $email = trim($email);
            if ($email !== '' && \Validate::isEmail($email)) {
                $recipients[] = $email;
            }
        }

        if (!$recipients && \Validate::isEmail((string) \Configuration::get('PS_SHOP_EMAIL'))) {
            $recipients[] = (string) \Configuration::get('PS_SHOP_EMAIL');
        }

        return $recipients;
    }

    private function saveState($handle, array $state)
    {
        $json = json_encode($state);
        rewind($handle);
        if ($json === false || !ftruncate($handle, 0) || fwrite($handle, $json) !== strlen($json) || !fflush($handle)) {
            \PrestaShopLogger::addLog('Bot Traffic Monitor: cannot save alert state.', 3);

            return false;
        }

        return true;
    }

    private function getExceeding($column, $since, $threshold, array $sent)
    {
        $rows = \Db::getInstance()->executeS(
            'SELECT BINARY `' . $column . '` AS `value`, COUNT(*) AS `hits`, SUM(`blocked`) AS `blocked`
            FROM `' . _DB_PREFIX_ . 'bottrafficmonitor_log`
            WHERE `date_add` >= \'' . pSQL($since) . '\' AND `' . $column . '` <> \'\'
            GROUP BY BINARY `' . $column . '` HAVING COUNT(*) >= ' . (int) $threshold . ' ORDER BY `hits` DESC'
        );
        if ($rows === false) {
            \PrestaShopLogger::addLog('Bot Traffic Monitor: alert query failed.', 3);

            return false;
        }
        $result = array();
        foreach ($rows as $row) {
            if ($column === 'user_agent' && RuleManager::allowsUserAgent($row['value'])) {
                continue;
            }
            $key = hash('sha256', $column . "\0" . $row['value']);
            if (!isset($sent[$key])) {
                $result[] = array('key' => $key, 'value' => $row['value'], 'hits' => (int) $row['hits'], 'blocked' => (int) $row['blocked']);
            }
        }

        return $result;
    }

    private function formatEntries(array $entries, $html)
    {
        $lines = array();
        foreach ($entries as $entry) {
            $value = preg_replace('/[\x00-\x1f\x7f]+/', ' ', $entry['value']);
            $lines[] = ($html ? htmlspecialchars($value, ENT_QUOTES, 'UTF-8') : $value)
                . ' (' . $entry['hits'] . ', ' . $entry['blocked'] . ')';
        }

        return implode($html ? '<br>' : "\n", $lines);
    }

    private function send(array $ips, array $agents, $threshold)
    {
        $recipients = self::getRecipients();
        if (!$recipients) {
            \PrestaShopLogger::addLog('Bot Traffic Monitor: no valid alert recipient.', 3);

            return false;
        }

        try {
            $sent = \Mail::Send(
                (int) \Configuration::get('PS_LANG_DEFAULT'),
                'btm_alert',
                $this->module->l('Bot traffic spike detected', 'AlertManager'),
                array(
                    '{shop_name}' => htmlspecialchars((string) \Configuration::get('PS_SHOP_NAME'), ENT_QUOTES, 'UTF-8'),
                    '{minutes}' => self::WINDOW_MINUTES,
                    '{threshold}' => (int) $threshold,
                    '{alert_ips_html}' => $this->formatEntries($ips, true),
                    '{alert_user_agents_html}' => $this->formatEntries($agents, true),
                    '{alert_ips_text}' => $this->formatEntries($ips, false),
                    '{alert_user_agents_text}' => $this->formatEntries($agents, false),
                ),
                $recipients,
                null,
                null,
                null,
                null,
                null,
                $this->module->getLocalPath() . 'mails/',
                false,
                (int) \Context::getContext()->shop->id
            );
        } catch (\Exception $exception) {
            \PrestaShopLogger::addLog('Bot Traffic Monitor: ' . $exception->getMessage(), 3);

            return false;
        }
        if (!$sent) {
            \PrestaShopLogger::addLog('Bot Traffic Monitor: alert email could not be sent.', 3);

            return false;
        }

        return true;
    }
}
