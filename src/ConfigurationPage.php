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

class ConfigurationPage
{
    private const TRANSLATION_SOURCE = 'ConfigurationPage';

    private const TABS = array('dashboard', 'logs', 'rules', 'settings', 'detection');

    private const LOG_VIEWS = array('raw', 'ip', 'ua');

    private const PERIODS = array(7, 14, 30);

    private const DURATIONS = array(0, 60, 1440, 10080, 43200);

    private const PAGE_SIZE = 50;

    private $module;

    private $context;

    private $messages = '';

    public function __construct(\Module $module)
    {
        $this->module = $module;
        $this->context = \Context::getContext();
    }

    private function l($string)
    {
        return $this->module->l($string, self::TRANSLATION_SOURCE);
    }

    public function render()
    {
        if (\Tools::getValue('btm_ajax')) {
            $this->handleAjax();
        }
        if (\Tools::isSubmit('btm_export')) {
            $this->exportLogs();
        }

        if (\Tools::isSubmit('submitBotTrafficMonitor')) {
            $this->processSaveConfig();
        }
        if (\Tools::isSubmit('submitBotTrafficMonitorClear')) {
            \Db::getInstance()->execute('TRUNCATE TABLE `' . _DB_PREFIX_ . 'bottrafficmonitor_log`');
            $this->setMessage($this->l('The log has been cleared.'), 'success');
        }

        $tab = \Tools::getValue('btm_tab');
        $tab = in_array($tab, self::TABS, true) ? $tab : 'dashboard';
        $this->context->controller->addCSS($this->module->getPathUri() . 'views/css/admin.css');
        $this->context->controller->addJS($this->module->getPathUri() . 'views/js/admin.js');
        $this->context->smarty->assign(array(
            'module_dir' => $this->module->getPathUri(),
            'support_url' => 'https://www.awebvision.fr/contact-demande-devis/',
            'current_index' => $this->getCurrentIndex(),
            'token' => \Tools::getAdminTokenLite('AdminModules'),
            'active_tab' => $tab,
            'tabs' => self::TABS,
        ));

        $content = $this->renderTab($tab);

        return $this->messages
            . $this->context->smarty->fetch($this->getTemplatePath('tabs.tpl'))
            . $content
            . $this->context->smarty->fetch($this->getTemplatePath('support.tpl'));
    }

    /**
     * Answers the rule actions in JSON and stops the request.
     */
    private function handleAjax()
    {
        if (!isset($_SERVER['REQUEST_METHOD']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->sendJson(array('success' => false, 'message' => $this->l('Invalid request.')));
        }

        switch (\Tools::getValue('btm_action')) {
            case 'add_rule':
                $response = $this->processAddRule();
                break;
            case 'toggle_rule':
                $response = $this->processToggleRule();
                break;
            case 'delete_rule':
                $response = $this->processDeleteRule();
                break;
            case 'dashboard':
                $html = $this->renderDashboard();
                $response = $html === false
                    ? $this->fail($this->l('Could not load dashboard statistics.'))
                    : array('success' => true, 'html' => $html);
                break;
            default:
                $response = $this->fail($this->l('Invalid request.'));
        }

        if (\Tools::getValue('btm_list')) {
            $response['html'] = $this->renderRuleLists();
        }

        $this->sendJson($response);
    }

    private function sendJson(array $data)
    {
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        header('Content-Type: application/json; charset=utf-8');
        die(json_encode($data));
    }

    private function fail($message)
    {
        return array('success' => false, 'message' => $message);
    }

    private function succeed($message)
    {
        return array('success' => true, 'message' => $message);
    }

    private function getCurrentIndex()
    {
        return $this->context->link->getAdminLink('AdminModules', false)
            . '&configure=' . $this->module->name . '&tab_module=' . $this->module->tab
            . '&module_name=' . $this->module->name;
    }

    private function getTemplatePath($template)
    {
        return $this->module->getLocalPath() . 'views/templates/admin/' . $template;
    }

    private function renderTab($tab)
    {
        switch ($tab) {
            case 'rules':
                return $this->renderRules();
            case 'settings':
                return $this->renderConfigForm();
            case 'logs':
                return $this->renderLogs();
            case 'detection':
                $this->context->smarty->assign(array(
                    'bot_keywords' => BotTrafficHandler::BOT_KEYWORDS,
                    'alert_window' => AlertManager::WINDOW_MINUTES,
                ));

                return $this->context->smarty->fetch($this->getTemplatePath('detection.tpl'));
            default:
                $dashboard = $this->renderDashboard();
                if ($dashboard === false) {
                    $this->setMessage($this->l('Could not load dashboard statistics.'), 'danger');

                    return '';
                }

                return $dashboard;
        }
    }

    private function renderDashboard()
    {
        $period = (int) \Tools::getValue('btm_days', self::PERIODS[0]);
        $period = in_array($period, self::PERIODS, true) ? $period : self::PERIODS[0];
        $granularity = \Tools::getValue('btm_granularity', 'day');
        $granularity = in_array($granularity, array('minute', 'hour', 'day', 'month'), true) ? $granularity : 'day';
        $dashboard = Statistics::getDashboard($period, $granularity);
        if ($dashboard === false) {
            return false;
        }
        foreach (array('top_ips' => RuleManager::TARGET_IP, 'top_user_agents' => RuleManager::TARGET_USER_AGENT) as $key => $target) {
            foreach ($dashboard[$key] as &$row) {
                $row['is_blocked'] = $target === RuleManager::TARGET_IP
                    ? RuleManager::blocksIp($row['value'])
                    : RuleManager::blocksUserAgent($row['value']);
            }
            unset($row);
        }

        $this->context->smarty->assign(array(
            'dashboard' => $dashboard,
            'periods' => self::PERIODS,
            'period' => $period,
            'granularity' => $granularity,
            'retention_days' => max(1, (int) \Configuration::get('BTM_RETENTION_DAYS')),
            'current_index' => $this->getCurrentIndex(),
            'token' => \Tools::getAdminTokenLite('AdminModules'),
        ));

        return $this->context->smarty->fetch($this->getTemplatePath('dashboard.tpl'));
    }

    private function renderConfigForm()
    {
        $helper = new \HelperForm();
        $helper->show_toolbar = false;
        $helper->module = $this->module;
        $helper->default_form_language = (int) $this->context->language->id;
        $helper->allow_employee_form_lang = \Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG', 0);
        $helper->identifier = 'id_module';
        $helper->submit_action = 'submitBotTrafficMonitor';
        $helper->currentIndex = $this->getCurrentIndex() . '&btm_tab=settings';
        $helper->token = \Tools::getAdminTokenLite('AdminModules');
        $helper->tpl_vars = array(
            'languages' => $this->context->controller->getLanguages(),
            'id_language' => $this->context->language->id,
        );
        $helper->fields_value = array(
            'btm_enabled' => (int) \Configuration::get('BTM_ENABLED'),
            'btm_retention_days' => (int) \Configuration::get('BTM_RETENTION_DAYS'),
            'btm_ip_header' => (string) \Configuration::get('BTM_IP_HEADER'),
            'btm_response_code' => (int) \Configuration::get('BTM_RESPONSE_CODE'),
            'btm_response_message' => (string) \Configuration::get('BTM_RESPONSE_MESSAGE'),
            'btm_robots_disallow' => (int) \Configuration::get('BTM_ROBOTS_DISALLOW'),
            'btm_rate_limit' => (int) \Configuration::get('BTM_RATE_LIMIT'),
            'btm_auto_block_minutes' => (int) \Configuration::get('BTM_AUTO_BLOCK_MINUTES'),
            'btm_alert_enabled' => (int) \Configuration::get('BTM_ALERT_ENABLED'),
            'btm_alert_email' => (string) \Configuration::get('BTM_ALERT_EMAIL'),
            'btm_alert_threshold' => (int) \Configuration::get('BTM_ALERT_THRESHOLD'),
        );

        return $helper->generateForm($this->getConfigForms());
    }

    private function getSwitch($name, $label, $desc = '')
    {
        return array(
            'name' => $name,
            'type' => 'switch',
            'label' => $label,
            'desc' => $desc,
            'is_bool' => true,
            'values' => array(
                array('id' => $name . '_on', 'value' => 1, 'label' => $this->l('Enabled')),
                array('id' => $name . '_off', 'value' => 0, 'label' => $this->l('Disabled')),
            ),
        );
    }

    private function getConfigForms()
    {
        $submit = array(
            'title' => $this->l('Save'),
            'icon' => 'process-icon-save',
        );
        $codes = array(
            array('id' => 403, 'name' => $this->l('403 Forbidden')),
            array('id' => 429, 'name' => $this->l('429 Too Many Requests')),
            array('id' => 410, 'name' => $this->l('410 Gone')),
        );

        $ipHeaders = array(
            array('id' => '', 'name' => $this->l('Direct connection (REMOTE_ADDR)')),
            array('id' => 'cf', 'name' => 'CF-Connecting-IP (Cloudflare)'),
            array('id' => 'true_client', 'name' => 'True-Client-IP (Akamai, Cloudflare Enterprise)'),
            array('id' => 'real_ip', 'name' => 'X-Real-IP (Nginx, proxies)'),
            array('id' => 'forwarded_for', 'name' => $this->l('X-Forwarded-For (first address)')),
        );

        return array(
            array('form' => array(
                'legend' => array('title' => $this->l('General'), 'icon' => 'icon-eye'),
                'input' => array(
                    $this->getSwitch('btm_enabled', $this->l('Enable monitoring and blocking')),
                    array(
                        'name' => 'btm_retention_days',
                        'type' => 'text',
                        'label' => $this->l('Log retention (days)'),
                        'required' => true,
                        'desc' => $this->l('Old logs are removed automatically.'),
                    ),
                    array(
                        'name' => 'btm_ip_header',
                        'type' => 'select',
                        'label' => $this->l('Visitor IP source'),
                        'options' => array('query' => $ipHeaders, 'id' => 'id', 'name' => 'name'),
                        'desc' => $this->l('Behind a CDN or reverse proxy, select the header carrying the real visitor IP, otherwise the CDN itself may be blocked. Only use a header that your CDN always overwrites, as any other value can be forged by visitors.'),
                    ),
                ),
                'submit' => $submit,
            )),
            array('form' => array(
                'legend' => array('title' => $this->l('Response sent to blocked visitors'), 'icon' => 'icon-ban'),
                'input' => array(
                    array(
                        'name' => 'btm_response_code',
                        'type' => 'select',
                        'label' => $this->l('HTTP status code'),
                        'options' => array('query' => $codes, 'id' => 'id', 'name' => 'name'),
                        'desc' => $this->l('429 also sends a Retry-After header. 410 tells search engines the page is gone.'),
                    ),
                    array(
                        'name' => 'btm_response_message',
                        'type' => 'text',
                        'label' => $this->l('Message'),
                        'desc' => $this->l('Plain text displayed to blocked visitors.'),
                    ),
                    $this->getSwitch(
                        'btm_robots_disallow',
                        $this->l('Answer robots.txt with Disallow'),
                        $this->l('Blocked robots requesting robots.txt receive a rule asking them to stop crawling the shop.')
                    ),
                ),
                'submit' => $submit,
            )),
            array('form' => array(
                'legend' => array('title' => $this->l('Automatic blocking'), 'icon' => 'icon-dashboard'),
                'input' => array(
                    array(
                        'name' => 'btm_rate_limit',
                        'type' => 'text',
                        'label' => $this->l('Maximum requests per minute and IP'),
                        'desc' => $this->l('Above this limit the IP is blocked temporarily. Enter 0 to disable.'),
                    ),
                    array(
                        'name' => 'btm_auto_block_minutes',
                        'type' => 'text',
                        'label' => $this->l('Automatic block duration (minutes)'),
                    ),
                ),
                'submit' => $submit,
            )),
            array('form' => array(
                'legend' => array('title' => $this->l('E-mail alerts'), 'icon' => 'icon-envelope'),
                'input' => array(
                    $this->getSwitch('btm_alert_enabled', $this->l('Send an alert on bot traffic spikes')),
                    array(
                        'name' => 'btm_alert_threshold',
                        'type' => 'text',
                        'label' => $this->l('Threshold per IP or User-Agent (logged requests in 10 minutes)'),
                        'desc' => $this->l('Detected bot visits and blocked requests are counted. Analysis runs at most once per minute when traffic is logged.'),
                    ),
                    array(
                        'name' => 'btm_alert_email',
                        'type' => 'text',
                        'label' => $this->l('Recipients'),
                        'desc' => $this->l('Separate addresses with commas. The shop e-mail is used when empty. Each IP or User-Agent is alerted at most once per hour.'),
                    ),
                ),
                'submit' => $submit,
            )),
        );
    }

    private function renderRules()
    {
        $this->context->smarty->assign(array(
            'rules_list' => $this->renderRuleLists(),
            'durations' => self::DURATIONS,
        ));

        return $this->context->smarty->fetch($this->getTemplatePath('rules.tpl'));
    }

    private function renderRuleLists()
    {
        $groups = array();
        foreach (array(RuleManager::ACTION_BLOCK, RuleManager::ACTION_ALLOW) as $action) {
            $groups[] = array('action' => $action, 'rules' => RuleManager::getAll($action));
        }
        $this->context->smarty->assign('rule_groups', $groups);

        return $this->context->smarty->fetch($this->getTemplatePath('rules-list.tpl'));
    }

    private function renderLogs()
    {
        $view = \Tools::getValue('btm_view');
        $view = in_array($view, self::LOG_VIEWS, true) ? $view : 'raw';
        $filters = $this->getLogFilters();
        $valid = LogSearch::isValid($filters);
        $search = new LogSearch($filters);
        $page = max(1, (int) \Tools::getValue('btm_page', 1));
        $count = $valid ? $search->count($view) : 0;
        if (!$valid) {
            $this->setMessage($this->l('Please enter valid filters and check the date range.'), 'danger');
        } elseif ($count === false) {
            $this->setMessage($this->l('Could not load the logs.'), 'danger');
            $count = 0;
            $valid = false;
        }
        $pageCount = max(1, (int) ceil($count / self::PAGE_SIZE));
        $page = min($page, $pageCount);
        $rows = $valid ? $search->rows($view, ($page - 1) * self::PAGE_SIZE, self::PAGE_SIZE) : array();
        if ($rows === false) {
            $this->setMessage($this->l('Could not load the logs.'), 'danger');
            $rows = array();
            $valid = false;
        }

        foreach ($rows as &$row) {
            if (isset($row['ip_address'])) {
                $row['ip_blocked'] = RuleManager::blocksIp($row['ip_address']);
            }
            if (isset($row['user_agent'])) {
                $row['ua_blocked'] = RuleManager::blocksUserAgent($row['user_agent']);
            }
        }
        unset($row);

        $this->context->smarty->assign(array(
            'logs' => $rows,
            'log_view' => $view,
            'log_filters' => $filters,
            'log_filter_query' => http_build_query(array_filter($filters, 'strlen'), '', '&'),
            'log_filters_valid' => $valid,
            'log_rules' => RuleManager::getAll(RuleManager::ACTION_BLOCK),
            'page' => $page,
            'page_count' => $pageCount,
            'previous_page' => max(1, $page - 1),
            'next_page' => $page + 1,
        ));

        return $this->context->smarty->fetch($this->getTemplatePath('logs.tpl'));
    }

    private function getLogFilters()
    {
        $filters = array();
        foreach (array('btm_from', 'btm_to', 'btm_ip', 'btm_ua', 'btm_status', 'btm_rule') as $key) {
            $value = \Tools::getValue($key, '');
            $filters[$key] = is_string($value) ? trim($value) : "\0";
        }

        return $filters;
    }

    private function exportLogs()
    {
        $filters = $this->getLogFilters();
        $view = \Tools::getValue('btm_view');
        $view = in_array($view, self::LOG_VIEWS, true) ? $view : 'raw';
        if (!LogSearch::isValid($filters)) {
            $this->setMessage($this->l('Please enter valid filters and check the date range.'), 'danger');

            return;
        }

        $search = new LogSearch($filters);
        $rows = $search->rows($view, 0, 500);
        if ($rows === false) {
            $this->setMessage($this->l('Could not load the logs.'), 'danger');

            return;
        }
        $columns = $view === 'raw'
            ? array('date_add', 'ip_address', 'method', 'request_uri', 'user_agent', 'blocked', 'id_bottrafficmonitor_rule')
            : array($view === 'ip' ? 'ip_address' : 'user_agent', 'hits', 'blocked_hits', 'distinct_count', 'first_seen', 'last_seen');
        if (headers_sent()) {
            $this->setMessage($this->l('Could not export the logs.'), 'danger');

            return;
        }
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="bottrafficmonitor-' . $view . '.csv"');
        header('X-Content-Type-Options: nosniff');
        $output = fopen('php://output', 'w');
        fwrite($output, "\xEF\xBB\xBF");
        $this->writeCsvRow($output, $columns);
        $offset = 0;
        do {
            foreach ($rows as $row) {
                $fields = array();
                foreach ($columns as $column) {
                    $value = (string) $row[$column];
                    if (preg_match('/^[\x00-\x20]*[=+\-@\t\r\n]/', $value)) {
                        $value = "'" . $value;
                    }
                    $fields[] = $value;
                }
                $this->writeCsvRow($output, $fields);
            }
            $offset += count($rows);
            if (count($rows) < 500) {
                break;
            }
            $rows = $search->rows($view, $offset, 500);
            if ($rows === false) {
                \PrestaShopLogger::addLog('Bot Traffic Monitor: CSV export database query failed.', 3);
                break;
            }
        } while ($rows);
        fclose($output);
        exit;
    }

    private function writeCsvRow($output, array $fields)
    {
        $quoted = array();
        foreach ($fields as $field) {
            $quoted[] = '"' . str_replace('"', '""', $field) . '"';
        }
        fwrite($output, implode(',', $quoted) . "\r\n");
    }

    private function processSaveConfig()
    {
        $retention = (int) \Tools::getValue('btm_retention_days');
        $blockMinutes = (int) \Tools::getValue('btm_auto_block_minutes');
        $threshold = (int) \Tools::getValue('btm_alert_threshold');
        $code = (int) \Tools::getValue('btm_response_code');
        if ($retention < 1 || $blockMinutes < 1 || $threshold < 1) {
            $this->setMessage($this->l('Retention, block duration and alert threshold must be at least 1.'), 'danger');

            return;
        }

        $emails = array();
        foreach (explode(',', (string) \Tools::getValue('btm_alert_email')) as $email) {
            $email = trim($email);
            if ($email === '') {
                continue;
            }
            if (!\Validate::isEmail($email)) {
                $this->setMessage($this->l('Please enter valid e-mail addresses.'), 'danger');

                return;
            }
            $emails[] = $email;
        }

        $enabled = (int) \Tools::getValue('btm_enabled');
        if ((bool) \Configuration::get('BTM_ENABLED') !== (bool) $enabled) {
            $coverageStart = date('Y-m-d H:i:00', (int) ((floor(time() / 60) + 1) * 60));
            \Configuration::updateValue('BTM_MINUTE_STATS_SINCE', $coverageStart);
        }
        \Configuration::updateValue('BTM_ENABLED', $enabled);
        \Configuration::updateValue('BTM_RETENTION_DAYS', $retention);
        $ipHeader = (string) \Tools::getValue('btm_ip_header');
        \Configuration::updateValue('BTM_IP_HEADER', isset(ClientIp::HEADERS[$ipHeader]) ? $ipHeader : '');
        \Configuration::updateValue('BTM_RESPONSE_CODE', in_array($code, BotTrafficHandler::RESPONSE_CODES, true) ? $code : 403);
        \Configuration::updateValue('BTM_RESPONSE_MESSAGE', \Tools::substr(strip_tags((string) \Tools::getValue('btm_response_message')), 0, 255));
        \Configuration::updateValue('BTM_ROBOTS_DISALLOW', (int) \Tools::getValue('btm_robots_disallow'));
        \Configuration::updateValue('BTM_RATE_LIMIT', max(0, (int) \Tools::getValue('btm_rate_limit')));
        \Configuration::updateValue('BTM_AUTO_BLOCK_MINUTES', $blockMinutes);
        \Configuration::updateValue('BTM_ALERT_ENABLED', (int) \Tools::getValue('btm_alert_enabled'));
        \Configuration::updateValue('BTM_ALERT_EMAIL', implode(',', $emails));
        \Configuration::updateValue('BTM_ALERT_THRESHOLD', $threshold);
        $this->setMessage($this->l('Settings updated.'), 'success');
    }

    private function processAddRule()
    {
        $target = (string) \Tools::getValue('btm_rule_type');
        $action = (string) \Tools::getValue('btm_rule_action', RuleManager::ACTION_BLOCK);
        if (!RuleManager::isValidTarget($target) || !RuleManager::isValidAction($action)) {
            return $this->fail($this->l('Invalid request.'));
        }

        $value = RuleManager::normalize($target, \Tools::getValue('btm_rule_value'));
        $requested = \Tools::getValue('btm_rule_regex') ? RuleManager::MATCH_REGEX : RuleManager::MATCH_CONTAINS;
        $matchType = RuleManager::detectMatchType($target, $value, $requested);
        if ($matchType === null) {
            return $this->fail($this->getInvalidValueMessage($target, $requested));
        }
        if ($action === RuleManager::ACTION_BLOCK && $this->wouldBlockCurrentEmployee($target, $matchType, $value)) {
            return $this->fail($this->l('This rule would block your own connection, so it was not added.'));
        }
        if (RuleManager::find($action, $target, $value) !== null) {
            return $this->fail($this->l('This rule already exists.'));
        }

        $minutes = (int) \Tools::getValue('btm_rule_duration');
        $expire = in_array($minutes, self::DURATIONS, true) && $minutes > 0 ? time() + $minutes * 60 : 0;
        RuleManager::add($action, $target, $value, $matchType, $expire);
        return $this->succeed($this->l('The rule has been added.'));
    }

    private function getInvalidValueMessage($target, $requested)
    {
        if ($target === RuleManager::TARGET_IP) {
            return $this->l('Please enter a valid IP address, CIDR range (192.168.0.0/24) or IP range (192.168.0.1-192.168.0.50).');
        }

        return $requested === RuleManager::MATCH_REGEX
            ? $this->l('Please enter a valid regular expression.')
            : $this->l('Please enter a user-agent pattern.');
    }

    private function processToggleRule()
    {
        $rule = RuleManager::get((int) \Tools::getValue('btm_rule_id'));
        if (!$rule) {
            return $this->fail($this->l('The rule does not exist.'));
        }

        $enable = !RuleManager::isActive($rule);
        if ($enable && $rule['action'] === RuleManager::ACTION_BLOCK
            && $this->wouldBlockCurrentEmployee($rule['target'], $rule['match_type'], $rule['value'])) {
            return $this->fail($this->l('This rule would block your own connection, so it was not enabled.'));
        }

        RuleManager::setEnabled((int) $rule['id_bottrafficmonitor_rule'], $enable);
        return $this->succeed($enable ? $this->l('The rule has been enabled.') : $this->l('The rule has been disabled.'));
    }

    private function processDeleteRule()
    {
        RuleManager::delete((int) \Tools::getValue('btm_rule_id'));
        return $this->succeed($this->l('The rule has been deleted.'));
    }

    private function wouldBlockCurrentEmployee($target, $matchType, $value)
    {
        $ip = ClientIp::get();
        $userAgent = isset($_SERVER['HTTP_USER_AGENT']) ? (string) $_SERVER['HTTP_USER_AGENT'] : '';
        $check = RuleManager::check($ip, $userAgent);
        if ($check['ip_allowed']) {
            return false;
        }

        return RuleManager::ruleMatches(
            array('target' => $target, 'match_type' => $matchType, 'value' => $value),
            $target === RuleManager::TARGET_IP ? $ip : $userAgent
        );
    }

    private function setMessage($message, $type)
    {
        $this->context->smarty->assign('message', $message);
        $template = $type === 'success' ? 'alert-success.tpl' : 'alert-danger.tpl';
        $this->messages .= $this->context->smarty->fetch($this->getTemplatePath($template));
    }
}
