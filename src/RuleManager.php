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

class RuleManager
{
    public const TARGET_IP = 'ip';

    public const TARGET_USER_AGENT = 'ua';

    public const ACTION_BLOCK = 'block';

    public const ACTION_ALLOW = 'allow';

    public const MATCH_CONTAINS = 'contains';

    public const MATCH_REGEX = 'regex';

    public const SOURCE_MANUAL = 'manual';

    public const SOURCE_DEFAULT = 'default';

    public const SOURCE_AUTO = 'auto';

    public const MAX_VALUE_LENGTH = 512;

    private const CACHE_FILE = 'bottrafficmonitor_rules.php';

    private static $compiled;

    public static function isValidTarget($target)
    {
        return $target === self::TARGET_IP || $target === self::TARGET_USER_AGENT;
    }

    public static function isValidAction($action)
    {
        return $action === self::ACTION_BLOCK || $action === self::ACTION_ALLOW;
    }

    public static function normalize($target, $value)
    {
        $value = trim(preg_replace('/[\r\n]+/', ' ', (string) $value));

        return $target === self::TARGET_IP ? $value : \Tools::substr($value, 0, self::MAX_VALUE_LENGTH);
    }

    /**
     * Returns the match type matching the value, or null when the value is not valid for the target.
     */
    public static function detectMatchType($target, $value, $requestedType = self::MATCH_CONTAINS)
    {
        if ($value === '') {
            return null;
        }
        if ($target === self::TARGET_IP) {
            return IpMatcher::detectType($value);
        }
        if ($requestedType === self::MATCH_REGEX) {
            return self::compileRegex($value) !== null ? self::MATCH_REGEX : null;
        }

        return self::MATCH_CONTAINS;
    }

    public static function find($action, $target, $value)
    {
        $row = \Db::getInstance()->getRow(
            'SELECT * FROM `' . _DB_PREFIX_ . 'bottrafficmonitor_rule`
            WHERE `action` = \'' . pSQL($action) . '\' AND `target` = \'' . pSQL($target) . '\'
            AND `value` = \'' . pSQL($value, true) . '\''
        );

        return $row ?: null;
    }

    public static function get($idRule)
    {
        $row = \Db::getInstance()->getRow(
            'SELECT * FROM `' . _DB_PREFIX_ . 'bottrafficmonitor_rule`
            WHERE `id_bottrafficmonitor_rule` = ' . (int) $idRule
        );

        return $row ?: null;
    }

    public static function getAll($action)
    {
        $rows = \Db::getInstance()->executeS(
            'SELECT * FROM `' . _DB_PREFIX_ . 'bottrafficmonitor_rule`
            WHERE `action` = \'' . pSQL($action) . '\'
            ORDER BY `target` ASC, `enabled` DESC, `source` ASC, `value` ASC'
        );

        $rows = is_array($rows) ? $rows : array();
        foreach ($rows as &$row) {
            $row['status'] = self::getStatus($row);
        }
        unset($row);

        return $rows;
    }

    public static function getStatus(array $row)
    {
        if (self::isExpired($row)) {
            return 'expired';
        }

        return (int) $row['enabled'] === 1 ? 'active' : 'inactive';
    }

    public static function isActive(array $row)
    {
        return self::getStatus($row) === 'active';
    }

    public static function add($action, $target, $value, $matchType, $expire = 0, $source = self::SOURCE_MANUAL, $enabled = true)
    {
        $inserted = \Db::getInstance()->insert('bottrafficmonitor_rule', array(
            'action' => pSQL($action),
            'target' => pSQL($target),
            'match_type' => pSQL($matchType),
            'value' => pSQL($value, true),
            'enabled' => $enabled ? 1 : 0,
            'source' => pSQL($source),
            'hits' => 0,
            'date_add' => date('Y-m-d H:i:s'),
            'date_expire' => $expire > 0 ? date('Y-m-d H:i:s', (int) $expire) : null,
        ), true);
        if (!$inserted) {
            return 0;
        }

        $idRule = (int) \Db::getInstance()->Insert_ID();
        self::flushCache();

        return $idRule;
    }

    /**
     * Enables a rule again; an expired expiration date is removed, otherwise it is kept or replaced by $expire.
     */
    public static function setEnabled($idRule, $enabled, $expire = 0)
    {
        $row = self::get($idRule);
        if (!$row) {
            return false;
        }

        $expireDate = $row['date_expire'];
        if ($enabled && ($expire > 0 || self::isExpired($row))) {
            $expireDate = $expire > 0 ? date('Y-m-d H:i:s', (int) $expire) : null;
        }

        $result = \Db::getInstance()->update('bottrafficmonitor_rule', array(
            'enabled' => $enabled ? 1 : 0,
            'date_expire' => $expireDate,
        ), '`id_bottrafficmonitor_rule` = ' . (int) $idRule, 0, true);
        self::flushCache();

        return $result;
    }

    public static function delete($idRule)
    {
        $result = \Db::getInstance()->delete(
            'bottrafficmonitor_rule',
            '`id_bottrafficmonitor_rule` = ' . (int) $idRule
        );
        self::flushCache();

        return $result;
    }

    /**
     * Blocks an IP for a limited time. Returns the compiled rule, or null if an administrator rule already exists.
     */
    public static function blockTemporarily($ip, $minutes)
    {
        $expire = time() + max(1, (int) $minutes) * 60;
        $existing = self::find(self::ACTION_BLOCK, self::TARGET_IP, $ip);
        if ($existing && $existing['source'] !== self::SOURCE_AUTO) {
            return null;
        }

        if ($existing) {
            $idRule = (int) $existing['id_bottrafficmonitor_rule'];
            \Db::getInstance()->update('bottrafficmonitor_rule', array(
                'enabled' => 1,
                'date_expire' => date('Y-m-d H:i:s', $expire),
            ), '`id_bottrafficmonitor_rule` = ' . $idRule);
            self::flushCache();
        } else {
            $idRule = self::add(
                self::ACTION_BLOCK,
                self::TARGET_IP,
                $ip,
                IpMatcher::TYPE_EXACT,
                $expire,
                self::SOURCE_AUTO
            );
        }

        return $idRule ? array('id' => $idRule, 'expire' => $expire, 'source' => self::SOURCE_AUTO) : null;
    }

    public static function recordHit($idRule)
    {
        \Db::getInstance()->execute(
            'UPDATE `' . _DB_PREFIX_ . 'bottrafficmonitor_rule`
            SET `hits` = `hits` + 1, `last_hit` = \'' . pSQL(date('Y-m-d H:i:s')) . '\'
            WHERE `id_bottrafficmonitor_rule` = ' . (int) $idRule
        );
    }

    public static function purgeExpiredAutomaticRules()
    {
        \Db::getInstance()->delete(
            'bottrafficmonitor_rule',
            '`source` = \'' . pSQL(self::SOURCE_AUTO) . '\' AND `date_expire` IS NOT NULL
            AND `date_expire` < \'' . pSQL(date('Y-m-d H:i:s', time() - 86400)) . '\''
        );
        if (\Db::getInstance()->Affected_Rows() > 0) {
            self::flushCache();
        }
    }

    /**
     * Evaluates the rules (whitelist first) from the cached rule set, without any database access.
     *
     * @return array ip_allowed: IP whitelisted, rule: blocking rule or null
     */
    public static function check($ip, $userAgent)
    {
        $rules = self::getCompiledRules();
        $now = time();

        if (self::firstMatch($rules['allow_ip'], $ip, $now) !== null) {
            return array('ip_allowed' => true, 'rule' => null);
        }

        $rule = self::firstMatch($rules['block_ip'], $ip, $now);
        if ($rule === null && self::firstMatch($rules['allow_ua'], $userAgent, $now) === null) {
            $rule = self::firstMatch($rules['block_ua'], $userAgent, $now);
        }

        return array('ip_allowed' => false, 'rule' => $rule);
    }

    public static function blocksIp($ip)
    {
        $rules = self::getCompiledRules();
        $now = time();

        return self::firstMatch($rules['allow_ip'], $ip, $now) === null
            && self::firstMatch($rules['block_ip'], $ip, $now) !== null;
    }

    public static function blocksUserAgent($userAgent)
    {
        $rules = self::getCompiledRules();
        $now = time();

        return self::firstMatch($rules['allow_ua'], $userAgent, $now) === null
            && self::firstMatch($rules['block_ua'], $userAgent, $now) !== null;
    }

    public static function allowsUserAgent($userAgent)
    {
        $rules = self::getCompiledRules();

        return self::firstMatch($rules['allow_ua'], $userAgent, time()) !== null;
    }

    /**
     * @param array $rule keys target, match_type and value
     */
    public static function ruleMatches(array $rule, $subject)
    {
        if ($rule['target'] === self::TARGET_IP) {
            return IpMatcher::matches($subject, $rule['value'], $rule['match_type']);
        }
        if ($rule['match_type'] === self::MATCH_REGEX) {
            $pattern = self::compileRegex($rule['value']);

            return $pattern !== null && @preg_match($pattern, $subject) === 1;
        }

        return $rule['value'] !== '' && stripos($subject, $rule['value']) !== false;
    }

    public static function flushCache()
    {
        self::$compiled = null;
        $file = self::getCacheFile();
        if (is_file($file)) {
            @unlink($file);
        }
    }

    private static function isExpired(array $row)
    {
        return !empty($row['date_expire']) && strtotime($row['date_expire']) <= time();
    }

    private static function compileRegex($value)
    {
        $pattern = '~' . str_replace('~', '\~', $value) . '~i';

        return @preg_match($pattern, '') === false ? null : $pattern;
    }

    private static function firstMatch(array $rules, $subject, $now)
    {
        foreach ($rules as $rule) {
            if ($rule['expire'] > 0 && $rule['expire'] <= $now) {
                continue;
            }
            if (self::ruleMatches($rule, $subject)) {
                return $rule;
            }
        }

        return null;
    }

    private static function getCacheFile()
    {
        return _PS_CACHE_DIR_ . self::CACHE_FILE;
    }

    private static function getCompiledRules()
    {
        if (self::$compiled !== null) {
            return self::$compiled;
        }

        $file = self::getCacheFile();
        if (is_file($file)) {
            $data = include $file;
            if (is_array($data) && isset($data['block_ip'], $data['block_ua'], $data['allow_ip'], $data['allow_ua'])) {
                return self::$compiled = $data;
            }
        }

        self::$compiled = self::buildCompiledRules();
        $temporary = $file . '.' . uniqid('', true) . '.tmp';
        if (@file_put_contents($temporary, '<?php return ' . var_export(self::$compiled, true) . ';') !== false
            && !@rename($temporary, $file)) {
            @unlink($temporary);
        }

        return self::$compiled;
    }

    private static function buildCompiledRules()
    {
        $compiled = array('allow_ip' => array(), 'allow_ua' => array(), 'block_ip' => array(), 'block_ua' => array());
        $rows = \Db::getInstance()->executeS(
            'SELECT * FROM `' . _DB_PREFIX_ . 'bottrafficmonitor_rule` WHERE `enabled` = 1 ORDER BY `id_bottrafficmonitor_rule`'
        );
        foreach (is_array($rows) ? $rows : array() as $row) {
            $compiled[$row['action'] . '_' . $row['target']][] = array(
                'id' => (int) $row['id_bottrafficmonitor_rule'],
                'target' => $row['target'],
                'match_type' => $row['match_type'],
                'value' => $row['value'],
                'source' => $row['source'],
                'expire' => empty($row['date_expire']) ? 0 : (int) strtotime($row['date_expire']),
            );
        }

        return $compiled;
    }
}
