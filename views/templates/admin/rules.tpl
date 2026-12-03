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

{assign var='btm_rules_url' value="`$current_index`&token=`$token`&btm_tab=rules"}

<div class="alert alert-info">
    {l s='Blocked visitors receive the configured error response. Whitelisted IP addresses are never blocked. Whitelisted User-Agents are never blocked by a User-Agent rule. You can also add rules directly from the logs.' mod='bottrafficmonitor'}
    {l s='Suggested rules (whitelist, SEO crawlers, AI scrapers, attack tools) are provided but inactive: enable only the ones you want.' mod='bottrafficmonitor'}
</div>

<div class="panel">
    <div class="panel-heading"><i class="icon-plus-sign"></i> {l s='Add a rule' mod='bottrafficmonitor'}</div>
    <form method="post" action="{$btm_rules_url|escape:'html':'UTF-8'}" class="form-inline btm-add-form" data-list="1">
        <select name="btm_rule_action" class="form-control">
            <option value="block">{l s='Block' mod='bottrafficmonitor'}</option>
            <option value="allow">{l s='Whitelist' mod='bottrafficmonitor'}</option>
        </select>
        <select name="btm_rule_type" class="form-control">
            <option value="ip">{l s='IP address, CIDR or range' mod='bottrafficmonitor'}</option>
            <option value="ua">User-Agent</option>
        </select>
        <input type="text" name="btm_rule_value" class="form-control btm-value-input" maxlength="512" required
            data-placeholder-ip="{l s='203.0.113.5, 203.0.113.0/24 or 203.0.113.1-203.0.113.50' mod='bottrafficmonitor'}"
            data-placeholder-ua="{l s='Text contained in the User-Agent, for example AhrefsBot' mod='bottrafficmonitor'}">
        <label class="btm-regex-label">
            <input type="checkbox" name="btm_rule_regex" value="1"> {l s='Regular expression (User-Agent)' mod='bottrafficmonitor'}
        </label>
        <select name="btm_rule_duration" class="form-control">
            {foreach from=$durations item=duration}
                <option value="{$duration|intval}">
                    {if $duration == 0}{l s='Permanent' mod='bottrafficmonitor'}
                    {elseif $duration == 60}{l s='1 hour' mod='bottrafficmonitor'}
                    {elseif $duration == 1440}{l s='24 hours' mod='bottrafficmonitor'}
                    {elseif $duration == 10080}{l s='7 days' mod='bottrafficmonitor'}
                    {else}{l s='30 days' mod='bottrafficmonitor'}{/if}
                </option>
            {/foreach}
        </select>
        <button type="submit" class="btn btn-primary">
            <i class="icon-plus"></i> {l s='Add' mod='bottrafficmonitor'}
        </button>
    </form>
</div>

<div id="btm-rules-lists">{$rules_list nofilter}</div>
