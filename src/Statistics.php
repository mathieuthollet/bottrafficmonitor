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

class Statistics
{
    public const TOP_LIMIT = 10;

    public static function countRequest()
    {
        \Db::getInstance()->execute(
            'INSERT INTO `' . _DB_PREFIX_ . 'bottrafficmonitor_stat` (`date_day`, `requests`)
            VALUES (\'' . pSQL(date('Y-m-d')) . '\', 1) ON DUPLICATE KEY UPDATE `requests` = `requests` + 1'
        );
        \Db::getInstance()->execute(
            'INSERT INTO `' . _DB_PREFIX_ . 'bottrafficmonitor_stat_minute` (`date_minute`, `requests`)
            VALUES (\'' . pSQL(date('Y-m-d H:i:00')) . '\', 1)
            ON DUPLICATE KEY UPDATE `requests` = `requests` + 1'
        );
    }

    public static function purge($retentionDays)
    {
        \Db::getInstance()->delete(
            'bottrafficmonitor_stat',
            '`date_day` < \'' . pSQL(date('Y-m-d', time() - (int) $retentionDays * 86400)) . '\''
        );
        \Db::getInstance()->delete(
            'bottrafficmonitor_stat_minute',
            '`date_minute` < \'' . pSQL(date('Y-m-d H:i:s', time() - (int) $retentionDays * 86400)) . '\''
        );
    }

    public static function getDashboard($days, $granularity = 'day')
    {
        $days = max(1, (int) $days);
        $options = array(
            'minute' => array('count' => 60, 'format' => '%Y-%m-%d %H:%i', 'php_format' => 'Y-m-d H:i', 'label' => 'H:i', 'unit' => 'minute'),
            'hour' => array('count' => 24, 'format' => '%Y-%m-%d %H', 'php_format' => 'Y-m-d H', 'label' => 'd/m H\h', 'unit' => 'hour'),
            'day' => array('count' => $days, 'format' => '%Y-%m-%d', 'php_format' => 'Y-m-d', 'label' => 'd/m', 'unit' => 'day'),
            'month' => array('count' => 12, 'format' => '%Y-%m', 'php_format' => 'Y-m', 'label' => 'm/Y', 'unit' => 'month'),
        );
        if (!isset($options[$granularity])) {
            return false;
        }
        $option = $options[$granularity];
        // Log timestamps are stored as local wall time, without a timezone or UTC offset.
        $now = new \DateTimeImmutable(date('Y-m-d H:i:s'), new \DateTimeZone('UTC'));
        if ($granularity === 'minute') {
            $end = $now->setTime((int) $now->format('H'), (int) $now->format('i'))->modify('+1 minute');
        } elseif ($granularity === 'hour') {
            $end = $now->setTime((int) $now->format('H'), 0)->modify('+1 hour');
        } elseif ($granularity === 'month') {
            $end = $now->modify('first day of next month')->setTime(0, 0);
        } else {
            $end = $now->modify('tomorrow')->setTime(0, 0);
        }
        $start = $end->modify('-' . $option['count'] . ' ' . $option['unit']);
        $db = \Db::getInstance();
        $logTable = '`' . _DB_PREFIX_ . 'bottrafficmonitor_log`';
        $where = ' WHERE `date_add` >= \'' . pSQL($start->format('Y-m-d H:i:s')) . '\''
            . ' AND `date_add` < \'' . pSQL($end->format('Y-m-d H:i:s')) . '\'';

        $visits = array();
        $rows = $db->executeS(
            'SELECT DATE_FORMAT(`date_add`, \'' . $option['format'] . '\') AS `bucket`,
            COUNT(*) AS `total`, SUM(`blocked`) AS `blocked` FROM ' . $logTable
            . $where . ' GROUP BY `bucket`'
        );
        if ($rows === false) {
            return false;
        }
        foreach ($rows as $row) {
            $visits[$row['bucket']] = $row;
        }

        $requests = null;
        if ($granularity === 'day' || $granularity === 'month') {
            $requests = array();
            $rows = $db->executeS(
                'SELECT `date_day`, `requests` FROM `' . _DB_PREFIX_ . 'bottrafficmonitor_stat`
                WHERE `date_day` >= \'' . pSQL($start->format('Y-m-d')) . '\'
                AND `date_day` < \'' . pSQL($end->format('Y-m-d')) . '\''
            );
            if ($rows === false) {
                return false;
            }
            foreach ($rows as $row) {
                $key = $granularity === 'month' ? substr($row['date_day'], 0, 7) : $row['date_day'];
                if (!isset($requests[$key])) {
                    $requests[$key] = 0;
                }
                $requests[$key] += (int) $row['requests'];
            }
        } elseif ((string) \Configuration::get('BTM_MINUTE_STATS_SINCE') !== ''
            && $start->format('Y-m-d H:i:s') >= (string) \Configuration::get('BTM_MINUTE_STATS_SINCE')) {
            $requests = array();
            $rows = $db->executeS(
                'SELECT DATE_FORMAT(`date_minute`, \'' . $option['format'] . '\') AS `bucket`,
                SUM(`requests`) AS `requests` FROM `' . _DB_PREFIX_ . 'bottrafficmonitor_stat_minute`
                WHERE `date_minute` >= \'' . pSQL($start->format('Y-m-d H:i:s')) . '\'
                AND `date_minute` < \'' . pSQL($end->format('Y-m-d H:i:s')) . '\'
                GROUP BY `bucket`'
            );
            if ($rows === false) {
                return false;
            }
            foreach ($rows as $row) {
                $requests[$row['bucket']] = (int) $row['requests'];
            }
        }

        $chart = array();
        $totals = array('requests' => $requests === null ? null : 0, 'bots' => 0, 'blocked' => 0);
        $max = 1;
        $cursor = $start;
        for ($i = 0; $i < $option['count']; ++$i) {
            $bucket = $cursor->format($option['php_format']);
            $bots = isset($visits[$bucket]) ? (int) $visits[$bucket]['total'] : 0;
            $blocked = isset($visits[$bucket]) ? (int) $visits[$bucket]['blocked'] : 0;
            $chart[] = array(
                'day' => $bucket,
                'label' => $cursor->format($option['label']),
                'detected' => $bots - $blocked,
                'blocked' => $blocked,
            );
            if ($requests !== null) {
                $totals['requests'] += isset($requests[$bucket]) ? $requests[$bucket] : 0;
            }
            $totals['bots'] += $bots;
            $totals['blocked'] += $blocked;
            $max = max($max, $bots);
            $cursor = $cursor->modify('+1 ' . $option['unit']);
        }
        foreach ($chart as &$day) {
            $day['detected_pct'] = (int) round($day['detected'] * 100 / $max);
            $day['blocked_pct'] = (int) round($day['blocked'] * 100 / $max);
        }
        unset($day);

        $totals['share'] = $totals['requests'] !== null && $totals['requests'] > 0
            ? round(min(100, $totals['bots'] * 100 / $totals['requests']), 1) : null;

        $topIps = self::getTop($logTable, 'ip_address', $where);
        $topAgents = self::getTop($logTable, 'user_agent', $where);
        if ($topIps === false || $topAgents === false) {
            return false;
        }

        return array(
            'totals' => $totals,
            'days' => $chart,
            'max' => $max,
            'top_ips' => $topIps,
            'top_user_agents' => $topAgents,
        );
    }

    private static function getTop($table, $column, $where)
    {
        $rows = \Db::getInstance()->executeS(
            'SELECT `' . bqSQL($column) . '` AS `value`, COUNT(*) AS `hits`, SUM(`blocked`) AS `blocked` FROM ' . $table
            . $where . ' GROUP BY `' . bqSQL($column) . '` ORDER BY `hits` DESC LIMIT ' . (int) self::TOP_LIMIT
        );

        return $rows;
    }
}
