{*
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
*  @author    AWebVision
*  @copyright 2007-2026 PrestaShop
*  @license   http://opensource.org/licenses/afl-3.0.php Academic Free License (AFL 3.0)
*}

<div class="panel">
    <div class="panel-heading"><i class="icon-question-sign"></i> {l s='How bots are detected' mod='bottrafficmonitor'}</div>
    <ol class="btm-steps">
        <li>{l s='On every front-office page request, the module reads the visitor IP address and the User-Agent header sent by the browser or the robot.' mod='bottrafficmonitor'}</li>
        <li>{l s='The User-Agent is compared, ignoring case, with the keywords listed below. If it contains at least one of them, the visit is considered as a bot visit and recorded in the logs (date, IP, method, URL and User-Agent).' mod='bottrafficmonitor'}</li>
        <li>{l s='Independently of detection, every request is checked against your rules. A whitelisted IP address is never blocked. Otherwise, the visitor is blocked if the IP address matches a blocking rule (exact address, CIDR range or IP range) or if the User-Agent matches a blocking rule (text or regular expression), unless a whitelisted User-Agent matches.' mod='bottrafficmonitor'}</li>
        <li>{l s='Blocked requests are logged even when the User-Agent contains no keyword, and counted on each rule. Rules can have an expiration date.' mod='bottrafficmonitor'}</li>
        <li>{l s='If a maximum number of requests per minute is configured, an IP exceeding it is blocked temporarily by an automatic rule.' mod='bottrafficmonitor'}</li>
        <li>{l s='When an IP or User-Agent reaches the threshold of logged requests over 10 minutes, an e-mail alert is sent. Each IP or User-Agent is alerted at most once per hour.' mod='bottrafficmonitor'} {l s='Whitelisted User-Agents do not trigger User-Agent alerts, but their requests still count towards IP alerts.' mod='bottrafficmonitor'}</li>
    </ol>
    <h4>{l s='Keywords searched in the User-Agent' mod='bottrafficmonitor'}</h4>
    <p>
        {foreach from=$bot_keywords item=keyword}
            <span class="label label-default btm-keyword">{$keyword|escape:'html':'UTF-8'}</span>
        {/foreach}
    </p>
    <h4>{l s='Good to know' mod='bottrafficmonitor'}</h4>
    <ul>
        <li>{l s='Detection relies on the User-Agent, which can be faked: a malicious robot may pretend to be a regular browser. Use the IP address grouping to spot suspicious behaviour.' mod='bottrafficmonitor'}</li>
        <li>{l s='Useful robots such as search engine crawlers are also detected and logged. Do not block them unless you want to disappear from search results.' mod='bottrafficmonitor'}</li>
        <li>{l s='Requests without any User-Agent are not considered as bots.' mod='bottrafficmonitor'}</li>
        <li>{l s='Whitelisted User-Agents only protect from User-Agent rules, because a User-Agent can be faked. Use the IP whitelist for trusted addresses.' mod='bottrafficmonitor'}</li>
        <li>{l s='Only front-office pages are monitored, not the back office.' mod='bottrafficmonitor'}</li>
        <li>{l s='A User-Agent rule blocks every User-Agent containing the text.' mod='bottrafficmonitor'}</li>
    </ul>
</div>
