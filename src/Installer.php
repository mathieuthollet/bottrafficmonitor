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

class Installer
{
    public const HOOK = 'actionDispatcherBefore';

    // SEO crawlers, AI scrapers and attack tools; search engines are deliberately excluded.
    private const DEFAULT_BLOCKED_USER_AGENTS = array(
        'AhrefsBot', 'SemrushBot', 'MJ12bot', 'DotBot', 'BLEXBot', 'PetalBot', 'DataForSeoBot', 'Barkrowler',
        'serpstatbot', 'GPTBot', 'ChatGPT-User', 'CCBot', 'ClaudeBot', 'anthropic-ai', 'Bytespider', 'Amazonbot',
        'PerplexityBot', 'ImagesiftBot', 'Scrapy', 'python-requests', 'Go-http-client', 'sqlmap', 'nikto',
        'masscan', 'zgrab',
    );

    private const DEFAULT_ALLOWED_USER_AGENTS = array('Googlebot', 'bingbot', 'DuckDuckBot', 'Applebot');

    private const LEGACY_RULES = array(
        'BTM_BLOCKED_IPS' => array(RuleManager::TARGET_IP, true),
        'BTM_BLOCKED_USER_AGENTS' => array(RuleManager::TARGET_USER_AGENT, true),
        'BTM_DISABLED_IPS' => array(RuleManager::TARGET_IP, false),
        'BTM_DISABLED_USER_AGENTS' => array(RuleManager::TARGET_USER_AGENT, false),
    );

    private const CONFIGURATION = array(
        'BTM_ENABLED' => 1,
        'BTM_RETENTION_DAYS' => 30,
        'BTM_IP_HEADER' => '',
        'BTM_RESPONSE_CODE' => 403,
        'BTM_ROBOTS_DISALLOW' => 1,
        'BTM_RATE_LIMIT' => 0,
        'BTM_AUTO_BLOCK_MINUTES' => 60,
        'BTM_ALERT_ENABLED' => 0,
        'BTM_ALERT_EMAIL' => '',
        'BTM_ALERT_THRESHOLD' => 100,
        'BTM_LAST_ALERT' => 0,
    );

    /**
     * Idempotent: used by the installation and by the upgrade scripts.
     */
    public static function install(\Module $module)
    {
        $result = self::createTables()
            && self::migrateLogTable()
            && $module->registerHook(self::HOOK);

        foreach (self::CONFIGURATION as $key => $value) {
            if (\Configuration::get($key) === false) {
                $result = $result && \Configuration::updateValue($key, $value);
            }
        }
        if (\Configuration::get('BTM_MINUTE_STATS_SINCE') === false) {
            $coverageStart = date('Y-m-d H:i:00', (int) ((floor(time() / 60) + 1) * 60));
            $result = $result && \Configuration::updateValue('BTM_MINUTE_STATS_SINCE', $coverageStart);
        }
        if (\Configuration::get('BTM_RESPONSE_MESSAGE') === false) {
            $result = $result && \Configuration::updateValue(
                'BTM_RESPONSE_MESSAGE',
                $module->l('Access denied.', 'Installer')
            );
        }

        self::migrateLegacyRules();
        self::flagDefaultRules();
        self::installDefaultRules();
        RuleManager::flushCache();

        return $result;
    }

    public static function uninstall()
    {
        $db = \Db::getInstance();
        $result = $db->execute('DROP TABLE IF EXISTS `' . _DB_PREFIX_ . 'bottrafficmonitor_log`')
            && $db->execute('DROP TABLE IF EXISTS `' . _DB_PREFIX_ . 'bottrafficmonitor_rule`')
            && $db->execute('DROP TABLE IF EXISTS `' . _DB_PREFIX_ . 'bottrafficmonitor_stat`')
            && $db->execute('DROP TABLE IF EXISTS `' . _DB_PREFIX_ . 'bottrafficmonitor_stat_minute`');

        $keys = array_merge(
            array_keys(self::CONFIGURATION),
            array_keys(self::LEGACY_RULES),
            array('BTM_RESPONSE_MESSAGE', 'BTM_DEFAULTS_INSTALLED', 'BTM_MINUTE_STATS_SINCE')
        );
        foreach ($keys as $key) {
            $result = $result && \Configuration::deleteByName($key);
        }

        RuleManager::flushCache();
        RateLimiter::flush();

        return $result;
    }

    private static function createTables()
    {
        $engine = _MYSQL_ENGINE_;
        $db = \Db::getInstance();

        return $db->execute('CREATE TABLE IF NOT EXISTS `' . _DB_PREFIX_ . 'bottrafficmonitor_log` (
            `id_bottrafficmonitor_log` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `ip_address` VARCHAR(45) NOT NULL,
            `user_agent` VARCHAR(512) NOT NULL,
            `request_uri` VARCHAR(2048) NOT NULL,
            `method` VARCHAR(8) NOT NULL,
            `blocked` TINYINT(1) UNSIGNED NOT NULL DEFAULT 0,
            `id_bottrafficmonitor_rule` INT UNSIGNED NOT NULL DEFAULT 0,
            `date_add` DATETIME NOT NULL,
            PRIMARY KEY (`id_bottrafficmonitor_log`),
            KEY `date_add` (`date_add`),
            KEY `ip_address` (`ip_address`),
            KEY `user_agent` (`user_agent`(100))
        ) ENGINE=' . $engine . ' DEFAULT CHARSET=utf8')
            && $db->execute('CREATE TABLE IF NOT EXISTS `' . _DB_PREFIX_ . 'bottrafficmonitor_rule` (
            `id_bottrafficmonitor_rule` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `action` VARCHAR(5) NOT NULL,
            `target` VARCHAR(2) NOT NULL,
            `match_type` VARCHAR(8) NOT NULL,
            `value` VARCHAR(512) NOT NULL,
            `enabled` TINYINT(1) UNSIGNED NOT NULL DEFAULT 1,
            `source` VARCHAR(8) NOT NULL DEFAULT \'manual\',
            `hits` INT UNSIGNED NOT NULL DEFAULT 0,
            `last_hit` DATETIME DEFAULT NULL,
            `date_add` DATETIME NOT NULL,
            `date_expire` DATETIME DEFAULT NULL,
            PRIMARY KEY (`id_bottrafficmonitor_rule`),
            KEY `action_target` (`action`, `target`)
        ) ENGINE=' . $engine . ' DEFAULT CHARSET=utf8')
            && $db->execute('CREATE TABLE IF NOT EXISTS `' . _DB_PREFIX_ . 'bottrafficmonitor_stat` (
            `date_day` DATE NOT NULL,
            `requests` INT UNSIGNED NOT NULL DEFAULT 0,
            PRIMARY KEY (`date_day`)
        ) ENGINE=' . $engine . ' DEFAULT CHARSET=utf8')
            && $db->execute('CREATE TABLE IF NOT EXISTS `' . _DB_PREFIX_ . 'bottrafficmonitor_stat_minute` (
            `date_minute` DATETIME NOT NULL,
            `requests` INT UNSIGNED NOT NULL DEFAULT 0,
            PRIMARY KEY (`date_minute`)
        ) ENGINE=' . $engine . ' DEFAULT CHARSET=utf8');
    }

    private static function migrateLogTable()
    {
        $db = \Db::getInstance();
        $table = _DB_PREFIX_ . 'bottrafficmonitor_log';
        $result = true;

        if (!$db->executeS('SHOW COLUMNS FROM `' . $table . '` LIKE \'blocked\'')) {
            $result = $db->execute('ALTER TABLE `' . $table . '`
                ADD COLUMN `blocked` TINYINT(1) UNSIGNED NOT NULL DEFAULT 0 AFTER `method`,
                ADD COLUMN `id_bottrafficmonitor_rule` INT UNSIGNED NOT NULL DEFAULT 0 AFTER `blocked`');
        }
        if ($result && !$db->executeS('SHOW INDEX FROM `' . $table . '` WHERE `Key_name` = \'user_agent\'')) {
            $result = $db->execute('ALTER TABLE `' . $table . '` ADD KEY `user_agent` (`user_agent`(100))');
        }

        return $result;
    }

    private static function migrateLegacyRules()
    {
        foreach (self::LEGACY_RULES as $key => $definition) {
            list($target, $enabled) = $definition;
            $lines = preg_split('/\r\n|\r|\n/', (string) \Configuration::get($key));
            foreach (array_filter(array_map('trim', $lines), 'strlen') as $value) {
                $matchType = RuleManager::detectMatchType($target, $value);
                if ($matchType !== null && RuleManager::find(RuleManager::ACTION_BLOCK, $target, $value) === null) {
                    RuleManager::add(RuleManager::ACTION_BLOCK, $target, $value, $matchType, 0, RuleManager::SOURCE_MANUAL, $enabled);
                }
            }
            \Configuration::deleteByName($key);
        }
    }

    /**
     * Rules migrated from 1.0.x that are identical to a suggested rule are flagged as suggested.
     */
    private static function flagDefaultRules()
    {
        $values = array();
        foreach (self::DEFAULT_BLOCKED_USER_AGENTS as $userAgent) {
            $values[] = '\'' . pSQL($userAgent, true) . '\'';
        }

        \Db::getInstance()->execute(
            'UPDATE `' . _DB_PREFIX_ . 'bottrafficmonitor_rule`
            SET `source` = \'' . pSQL(RuleManager::SOURCE_DEFAULT) . '\'
            WHERE `source` = \'' . pSQL(RuleManager::SOURCE_MANUAL) . '\'
            AND `action` = \'' . pSQL(RuleManager::ACTION_BLOCK) . '\'
            AND `target` = \'' . pSQL(RuleManager::TARGET_USER_AGENT) . '\'
            AND `value` IN (' . implode(',', $values) . ')'
        );
        RuleManager::flushCache();
    }

    private static function installDefaultRules()
    {
        if ((int) \Configuration::get('BTM_DEFAULTS_INSTALLED') === 1) {
            return;
        }

        $addresses = array('127.0.0.1', '::1');
        if (!empty($_SERVER['SERVER_ADDR'])) {
            $addresses[] = (string) $_SERVER['SERVER_ADDR'];
        }
        foreach (array_unique($addresses) as $address) {
            self::addDefault(RuleManager::ACTION_ALLOW, RuleManager::TARGET_IP, $address, false);
        }
        foreach (self::DEFAULT_ALLOWED_USER_AGENTS as $userAgent) {
            self::addDefault(RuleManager::ACTION_ALLOW, RuleManager::TARGET_USER_AGENT, $userAgent, false);
        }
        foreach (self::DEFAULT_BLOCKED_USER_AGENTS as $userAgent) {
            self::addDefault(RuleManager::ACTION_BLOCK, RuleManager::TARGET_USER_AGENT, $userAgent, false);
        }

        \Configuration::updateValue('BTM_DEFAULTS_INSTALLED', 1);
    }

    private static function addDefault($action, $target, $value, $enabled)
    {
        $matchType = RuleManager::detectMatchType($target, $value);
        if ($matchType !== null && RuleManager::find($action, $target, $value) === null) {
            RuleManager::add($action, $target, $value, $matchType, 0, RuleManager::SOURCE_DEFAULT, $enabled);
        }
    }
}
