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

class LogSearch
{
    private $filters;

    public function __construct(array $filters)
    {
        $this->filters = $filters;
    }

    public static function isValid(array $filters)
    {
        foreach ($filters as $value) {
            if (strpos($value, "\0") !== false) {
                return false;
            }
        }
        if (\Tools::substr($filters['btm_ip'], 0, 45) !== $filters['btm_ip']
            || \Tools::substr($filters['btm_ua'], 0, 512) !== $filters['btm_ua']) {
            return false;
        }
        foreach (array('btm_from', 'btm_to') as $key) {
            if ($filters[$key] !== '') {
                $date = \DateTime::createFromFormat('!Y-m-d', $filters[$key]);
                if (!$date || $date->format('Y-m-d') !== $filters[$key] || (int) $date->format('Y') < 1000) {
                    return false;
                }
            }
        }

        return ($filters['btm_from'] === '' || $filters['btm_to'] === '' || $filters['btm_from'] <= $filters['btm_to'])
            && in_array($filters['btm_status'], array('', 'detected', 'blocked'), true)
            && ($filters['btm_rule'] === '' || (ctype_digit($filters['btm_rule'])
                && (float) $filters['btm_rule'] >= 1 && (float) $filters['btm_rule'] <= 4294967295));
    }

    private function where()
    {
        $parts = array('1');
        if ($this->filters['btm_from'] !== '') {
            $parts[] = '`date_add` >= \'' . pSQL($this->filters['btm_from']) . ' 00:00:00\'';
        }
        if ($this->filters['btm_to'] !== '') {
            $parts[] = '`date_add` <= \'' . pSQL($this->filters['btm_to']) . ' 23:59:59\'';
        }
        foreach (array('btm_ip' => 'ip_address', 'btm_ua' => 'user_agent') as $key => $column) {
            if ($this->filters[$key] !== '') {
                $value = str_replace(array('!', '%', '_'), array('!!', '!%', '!_'), $this->filters[$key]);
                $parts[] = '`' . $column . '` LIKE \'%' . pSQL($value, true) . '%\' ESCAPE \'!\'';
            }
        }
        if ($this->filters['btm_status'] !== '') {
            $parts[] = '`blocked` = ' . ($this->filters['btm_status'] === 'blocked' ? '1' : '0');
        }
        if ($this->filters['btm_rule'] !== '') {
            $parts[] = '`id_bottrafficmonitor_rule` = ' . (int) $this->filters['btm_rule'];
        }

        return ' WHERE ' . implode(' AND ', $parts);
    }

    public function count($view)
    {
        $columns = array('raw' => '*', 'ip' => 'DISTINCT `ip_address`', 'ua' => 'DISTINCT `user_agent`');
        $result = \Db::getInstance()->getValue(
            'SELECT COUNT(' . $columns[$view] . ') FROM `' . _DB_PREFIX_ . 'bottrafficmonitor_log`' . $this->where()
        );

        return $result === false ? false : (int) $result;
    }

    public function rows($view, $offset, $limit)
    {
        $table = '`' . _DB_PREFIX_ . 'bottrafficmonitor_log`';
        if ($view === 'raw') {
            $sql = 'SELECT * FROM ' . $table . $this->where()
                . ' ORDER BY `date_add` DESC, `id_bottrafficmonitor_log` DESC';
        } else {
            $group = $view === 'ip' ? 'ip_address' : 'user_agent';
            $other = $view === 'ip' ? 'user_agent' : 'ip_address';
            $sql = 'SELECT `' . $group . '`, COUNT(*) AS `hits`, SUM(`blocked`) AS `blocked_hits`,
                MIN(`date_add`) AS `first_seen`, MAX(`date_add`) AS `last_seen`,
                COUNT(DISTINCT `' . $other . '`) AS `distinct_count` FROM ' . $table . $this->where()
                . ' GROUP BY `' . $group . '` ORDER BY `hits` DESC, `last_seen` DESC, `' . $group . '` ASC';
        }

        return \Db::getInstance()->executeS($sql . ' LIMIT ' . (int) $offset . ', ' . (int) $limit);
    }
}
