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

if (!defined('_PS_VERSION_')) {
    exit;
}

require_once __DIR__ . '/autoload.php';

class BotTrafficMonitor extends Module
{
    public function __construct()
    {
        $this->name = 'bottrafficmonitor';
        $this->tab = 'administration';
        $this->version = '1.1.1';
        $this->author = 'AWebVision';
        $this->need_instance = 0;
        $this->bootstrap = true;

        parent::__construct();

        $this->displayName = $this->l('Bot Traffic Monitor & IP / User-Agent Blocker');
        $this->description = $this->l('Monitor bot visits and block traffic by IP address or user agent.');
        $this->ps_versions_compliancy = array('min' => '1.7.7', 'max' => _PS_VERSION_);
    }

    public function install()
    {
        return parent::install()
            && \BotTrafficMonitor\Installer::install($this);
    }

    public function uninstall()
    {
        return \BotTrafficMonitor\Installer::uninstall()
            && parent::uninstall();
    }

    public function getContent()
    {
        $page = new \BotTrafficMonitor\ConfigurationPage($this);

        return $page->render();
    }

    public function hookActionDispatcherBefore($params)
    {
        if (!isset($params['controller_type'])
            || !in_array((int) $params['controller_type'], array(Dispatcher::FC_FRONT, Dispatcher::FC_MODULE), true)) {
            return;
        }

        $handler = new \BotTrafficMonitor\BotTrafficHandler($this);

        return $handler->handle($params);
    }
}
