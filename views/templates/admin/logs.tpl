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

{assign var='btm_base_url' value="`$current_index`&token=`$token`&btm_tab=logs"}
{if $log_filter_query}{assign var='btm_base_url' value="`$btm_base_url`&`$log_filter_query`"}{/if}
{assign var='btm_view_url' value="`$btm_base_url`&btm_view=`$log_view`"}

{function name=btm_block_button}
    {if $blocked}
        <span class="label label-danger btm-blocked" data-rule-type="{$rule_type|escape:'html':'UTF-8'}" data-rule-value="{$rule_value|escape:'html':'UTF-8'}"><i class="icon-ban"></i> {l s='Blocked' mod='bottrafficmonitor'}</span>
    {else}
        <button type="button" class="btn btn-default btn-xs btm-block" data-rule-type="{$rule_type|escape:'html':'UTF-8'}" data-rule-value="{$rule_value|escape:'html':'UTF-8'}" data-blocked-label="{l s='Blocked' mod='bottrafficmonitor'}" data-confirm="{l s='Are you sure you want to block this?' mod='bottrafficmonitor'}">
            <i class="icon-ban"></i> {$label|escape:'html':'UTF-8'}
        </button>
    {/if}
{/function}

{capture name='btm_label_ip'}{l s='Block IP' mod='bottrafficmonitor'}{/capture}
{capture name='btm_label_ua'}{l s='Block User-Agent' mod='bottrafficmonitor'}{/capture}

<div class="panel">
    <div class="panel-heading"><i class="icon-list"></i> {l s='Bot visit logs' mod='bottrafficmonitor'}</div>
    <div class="btm-toolbar">
        <ul class="nav nav-pills">
            <li{if $log_view == 'raw'} class="active"{/if}><a href="{$btm_base_url|escape:'html':'UTF-8'}&amp;btm_view=raw">{l s='Raw logs' mod='bottrafficmonitor'}</a></li>
            <li{if $log_view == 'ip'} class="active"{/if}><a href="{$btm_base_url|escape:'html':'UTF-8'}&amp;btm_view=ip">{l s='Grouped by IP address' mod='bottrafficmonitor'}</a></li>
            <li{if $log_view == 'ua'} class="active"{/if}><a href="{$btm_base_url|escape:'html':'UTF-8'}&amp;btm_view=ua">{l s='Grouped by User-Agent' mod='bottrafficmonitor'}</a></li>
        </ul>
        <form method="post" action="{$btm_view_url|escape:'html':'UTF-8'}">
            <button type="submit" name="submitBotTrafficMonitorClear" class="btn btn-default btm-confirm" data-confirm="{l s='Are you sure you want to clear all logs?' mod='bottrafficmonitor'}">
                <i class="icon-trash"></i> {l s='Clear logs' mod='bottrafficmonitor'}
            </button>
        </form>
    </div>
    <form method="post" action="{$current_index|escape:'html':'UTF-8'}&amp;token={$token|escape:'html':'UTF-8'}&amp;btm_tab=logs&amp;btm_view={$log_view|escape:'html':'UTF-8'}" class="btm-log-filters">
        <div class="row">
            <div class="col-sm-3">
                <label for="btm-from">{l s='From' mod='bottrafficmonitor'}</label>
                <input id="btm-from" type="date" name="btm_from" class="form-control" value="{$log_filters.btm_from|escape:'html':'UTF-8'}">
            </div>
            <div class="col-sm-3">
                <label for="btm-to">{l s='To' mod='bottrafficmonitor'}</label>
                <input id="btm-to" type="date" name="btm_to" class="form-control" value="{$log_filters.btm_to|escape:'html':'UTF-8'}">
            </div>
            <div class="col-sm-3">
                <label for="btm-ip">{l s='IP address' mod='bottrafficmonitor'}</label>
                <input id="btm-ip" type="text" name="btm_ip" class="form-control" maxlength="45" value="{$log_filters.btm_ip|escape:'html':'UTF-8'}">
            </div>
            <div class="col-sm-3">
                <label for="btm-ua">User-Agent</label>
                <input id="btm-ua" type="text" name="btm_ua" class="form-control" maxlength="512" value="{$log_filters.btm_ua|escape:'html':'UTF-8'}">
            </div>
        </div>
        <div class="row">
            <div class="col-sm-3">
                <label for="btm-status">{l s='Status' mod='bottrafficmonitor'}</label>
                <select id="btm-status" name="btm_status" class="form-control">
                    <option value="">{l s='All' mod='bottrafficmonitor'}</option>
                    <option value="detected"{if $log_filters.btm_status == 'detected'} selected{/if}>{l s='Detected' mod='bottrafficmonitor'}</option>
                    <option value="blocked"{if $log_filters.btm_status == 'blocked'} selected{/if}>{l s='Blocked' mod='bottrafficmonitor'}</option>
                </select>
            </div>
            <div class="col-sm-3">
                <label for="btm-rule">{l s='Rule ID' mod='bottrafficmonitor'}</label>
                <input id="btm-rule" type="number" name="btm_rule" class="form-control" min="1" max="4294967295" step="1" list="btm-rule-options" value="{$log_filters.btm_rule|escape:'html':'UTF-8'}">
                <datalist id="btm-rule-options">
                    {foreach from=$log_rules item=rule}
                        <option value="{$rule.id_bottrafficmonitor_rule|intval}" label="{$rule.target|escape:'html':'UTF-8'}: {$rule.value|escape:'html':'UTF-8'}"></option>
                    {/foreach}
                </datalist>
            </div>
        </div>
        <button type="submit" class="btn btn-primary"><i class="icon-search"></i> {l s='Filter' mod='bottrafficmonitor'}</button>
        <a class="btn btn-default" href="{$current_index|escape:'html':'UTF-8'}&amp;token={$token|escape:'html':'UTF-8'}&amp;btm_tab=logs&amp;btm_view={$log_view|escape:'html':'UTF-8'}">{l s='Reset' mod='bottrafficmonitor'}</a>
        {if $log_filters_valid}
            <a class="btn btn-default" href="{$btm_view_url|escape:'html':'UTF-8'}&amp;btm_export=1"><i class="icon-download"></i> {l s='Export CSV' mod='bottrafficmonitor'}</a>
        {/if}
    </form>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    {if $log_view == 'raw'}
                        <th>{l s='Date' mod='bottrafficmonitor'}</th>
                        <th>{l s='IP address' mod='bottrafficmonitor'}</th>
                        <th>{l s='Method' mod='bottrafficmonitor'}</th>
                        <th>{l s='URL' mod='bottrafficmonitor'}</th>
                        <th>User-Agent</th>
                        <th>{l s='Status' mod='bottrafficmonitor'}</th>
                        <th>{l s='Rule ID' mod='bottrafficmonitor'}</th>
                    {elseif $log_view == 'ip'}
                        <th>{l s='IP address' mod='bottrafficmonitor'}</th>
                        <th>{l s='Visits' mod='bottrafficmonitor'}</th>
                        <th>{l s='Blocked requests' mod='bottrafficmonitor'}</th>
                        <th>{l s='User-Agents' mod='bottrafficmonitor'}</th>
                        <th>{l s='First visit' mod='bottrafficmonitor'}</th>
                        <th>{l s='Last visit' mod='bottrafficmonitor'}</th>
                    {else}
                        <th>User-Agent</th>
                        <th>{l s='Visits' mod='bottrafficmonitor'}</th>
                        <th>{l s='Blocked requests' mod='bottrafficmonitor'}</th>
                        <th>{l s='IP addresses' mod='bottrafficmonitor'}</th>
                        <th>{l s='First visit' mod='bottrafficmonitor'}</th>
                        <th>{l s='Last visit' mod='bottrafficmonitor'}</th>
                    {/if}
                    <th class="text-right">{l s='Actions' mod='bottrafficmonitor'}</th>
                </tr>
            </thead>
            <tbody>
                {if !$logs}
                    <tr><td colspan="8">{l s='No bot visits have been recorded.' mod='bottrafficmonitor'}</td></tr>
                {else}
                    {foreach from=$logs item=log}
                        <tr>
                            {if $log_view == 'raw'}
                                <td>{$log.date_add|escape:'html':'UTF-8'}</td>
                                <td>{$log.ip_address|escape:'html':'UTF-8'}</td>
                                <td>{$log.method|escape:'html':'UTF-8'}</td>
                                <td class="btm-wrap">{$log.request_uri|escape:'html':'UTF-8'}</td>
                                <td class="btm-wrap">{$log.user_agent|escape:'html':'UTF-8'}</td>
                                <td>{if $log.blocked}<span class="label label-danger">{l s='Blocked' mod='bottrafficmonitor'}</span>{else}<span class="label label-default">{l s='Detected' mod='bottrafficmonitor'}</span>{/if}</td>
                                <td>{if $log.id_bottrafficmonitor_rule}{$log.id_bottrafficmonitor_rule|intval}{else}-{/if}</td>
                                <td class="text-right btm-actions">
                                    {btm_block_button rule_type='ip' rule_value=$log.ip_address blocked=$log.ip_blocked label=$smarty.capture.btm_label_ip}
                                    {btm_block_button rule_type='ua' rule_value=$log.user_agent blocked=$log.ua_blocked label=$smarty.capture.btm_label_ua}
                                </td>
                            {elseif $log_view == 'ip'}
                                <td>{$log.ip_address|escape:'html':'UTF-8'}</td>
                                <td><span class="badge">{$log.hits|intval}</span></td>
                                <td>{$log.blocked_hits|intval}</td>
                                <td>{$log.distinct_count|intval}</td>
                                <td>{$log.first_seen|escape:'html':'UTF-8'}</td>
                                <td>{$log.last_seen|escape:'html':'UTF-8'}</td>
                                <td class="text-right btm-actions">
                                    {btm_block_button rule_type='ip' rule_value=$log.ip_address blocked=$log.ip_blocked label=$smarty.capture.btm_label_ip}
                                </td>
                            {else}
                                <td class="btm-wrap">{$log.user_agent|escape:'html':'UTF-8'}</td>
                                <td><span class="badge">{$log.hits|intval}</span></td>
                                <td>{$log.blocked_hits|intval}</td>
                                <td>{$log.distinct_count|intval}</td>
                                <td>{$log.first_seen|escape:'html':'UTF-8'}</td>
                                <td>{$log.last_seen|escape:'html':'UTF-8'}</td>
                                <td class="text-right btm-actions">
                                    {btm_block_button rule_type='ua' rule_value=$log.user_agent blocked=$log.ua_blocked label=$smarty.capture.btm_label_ua}
                                </td>
                            {/if}
                        </tr>
                    {/foreach}
                {/if}
            </tbody>
        </table>
    </div>
    {if $page_count > 1}
        <nav class="pagination">
            {if $page > 1}
                <a class="btn btn-default" href="{$btm_view_url|escape:'html':'UTF-8'}&amp;btm_page={$previous_page|intval}">{l s='Previous' mod='bottrafficmonitor'}</a>
            {/if}
            <span class="btn btn-default disabled">{l s='Page' mod='bottrafficmonitor'} {$page|intval} / {$page_count|intval}</span>
            {if $page < $page_count}
                <a class="btn btn-default" href="{$btm_view_url|escape:'html':'UTF-8'}&amp;btm_page={$next_page|intval}">{l s='Next' mod='bottrafficmonitor'}</a>
            {/if}
        </nav>
    {/if}
</div>
