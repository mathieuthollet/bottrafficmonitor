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

{function name=btm_top_table}
    <table class="table">
        <thead>
            <tr>
                <th>{$title|escape:'html':'UTF-8'}</th>
                <th>{l s='Visits' mod='bottrafficmonitor'}</th>
                <th>{l s='Blocked requests' mod='bottrafficmonitor'}</th>
                <th class="text-right">{l s='Actions' mod='bottrafficmonitor'}</th>
            </tr>
        </thead>
        <tbody>
            {foreach from=$rows item=row}
                <tr>
                    <td class="btm-wrap">{$row.value|escape:'html':'UTF-8'}</td>
                    <td><span class="badge">{$row.hits|intval}</span></td>
                    <td>{$row.blocked|intval}</td>
                    <td class="text-right btm-actions">
                        {if $row.is_blocked}
                            <span class="label label-danger btm-blocked" data-rule-type="{$rule_type|escape:'html':'UTF-8'}" data-rule-value="{$row.value|escape:'html':'UTF-8'}"><i class="icon-ban"></i> {l s='Blocked' mod='bottrafficmonitor'}</span>
                        {else}
                            <button type="button" class="btn btn-default btn-xs btm-block" data-rule-type="{$rule_type|escape:'html':'UTF-8'}" data-rule-value="{$row.value|escape:'html':'UTF-8'}" data-blocked-label="{l s='Blocked' mod='bottrafficmonitor'}" data-confirm="{l s='Are you sure you want to block this?' mod='bottrafficmonitor'}">
                                <i class="icon-ban"></i> {l s='Block' mod='bottrafficmonitor'}
                            </button>
                        {/if}
                    </td>
                </tr>
            {foreachelse}
                <tr><td colspan="4">{l s='No bot visits have been recorded.' mod='bottrafficmonitor'}</td></tr>
            {/foreach}
        </tbody>
    </table>
{/function}

<div id="btm-dashboard">
<div class="panel">
    <div class="panel-heading"><i class="icon-bar-chart"></i> {l s='Dashboard' mod='bottrafficmonitor'}</div>
    <ul class="nav nav-pills btm-period">
        <li{if $granularity == 'minute'} class="active"{/if}><a data-granularity="minute" data-days="{$period|intval}" href="{$current_index|escape:'html':'UTF-8'}&amp;token={$token|escape:'html':'UTF-8'}&amp;btm_tab=dashboard&amp;btm_granularity=minute&amp;btm_days={$period|intval}">{l s='By minute' mod='bottrafficmonitor'}</a></li>
        <li{if $granularity == 'hour'} class="active"{/if}><a data-granularity="hour" data-days="{$period|intval}" href="{$current_index|escape:'html':'UTF-8'}&amp;token={$token|escape:'html':'UTF-8'}&amp;btm_tab=dashboard&amp;btm_granularity=hour&amp;btm_days={$period|intval}">{l s='By hour' mod='bottrafficmonitor'}</a></li>
        <li{if $granularity == 'day'} class="active"{/if}><a data-granularity="day" data-days="{$period|intval}" href="{$current_index|escape:'html':'UTF-8'}&amp;token={$token|escape:'html':'UTF-8'}&amp;btm_tab=dashboard&amp;btm_granularity=day&amp;btm_days={$period|intval}">{l s='By day' mod='bottrafficmonitor'}</a></li>
        <li{if $granularity == 'month'} class="active"{/if}><a data-granularity="month" data-days="{$period|intval}" href="{$current_index|escape:'html':'UTF-8'}&amp;token={$token|escape:'html':'UTF-8'}&amp;btm_tab=dashboard&amp;btm_granularity=month&amp;btm_days={$period|intval}">{l s='By month' mod='bottrafficmonitor'}</a></li>
    </ul>
    {if $granularity == 'day'}
    <ul class="nav nav-pills btm-period">
        {foreach from=$periods item=days}
            <li{if $days == $period} class="active"{/if}>
                <a data-granularity="day" data-days="{$days|intval}" href="{$current_index|escape:'html':'UTF-8'}&amp;token={$token|escape:'html':'UTF-8'}&amp;btm_tab=dashboard&amp;btm_days={$days|intval}">{$days|intval} {l s='days' mod='bottrafficmonitor'}</a>
            </li>
        {/foreach}
    </ul>
    {elseif $granularity == 'minute'}
        <p>{l s='Last 60 minutes, including the current minute.' mod='bottrafficmonitor'}</p>
    {elseif $granularity == 'hour'}
        <p>{l s='Last 24 hours, including the current hour.' mod='bottrafficmonitor'}</p>
    {else}
        <p>{l s='Last 12 months, including the current month.' mod='bottrafficmonitor'}</p>
    {/if}
    <p>{l s='Data is limited by the configured log retention period (days):' mod='bottrafficmonitor'} {$retention_days|intval}</p>

    <div class="row btm-kpis">
        <div class="col-sm-3">
            <div class="btm-kpi"><span class="btm-kpi-value">{if $dashboard.totals.requests === null}n/a{else}{$dashboard.totals.requests|intval}{/if}</span>{l s='Front-office requests' mod='bottrafficmonitor'}</div>
        </div>
        <div class="col-sm-3">
            <div class="btm-kpi"><span class="btm-kpi-value">{$dashboard.totals.bots|intval}</span>{l s='Bot visits logged' mod='bottrafficmonitor'}</div>
        </div>
        <div class="col-sm-3">
            <div class="btm-kpi btm-kpi-danger"><span class="btm-kpi-value">{$dashboard.totals.blocked|intval}</span>{l s='Blocked requests' mod='bottrafficmonitor'}</div>
        </div>
        <div class="col-sm-3">
            <div class="btm-kpi"><span class="btm-kpi-value">{if $dashboard.totals.share === null}n/a{else}{$dashboard.totals.share|floatval} %{/if}</span>{l s='Bot traffic share' mod='bottrafficmonitor'}</div>
        </div>
    </div>

    <h4>{l s='Bot visits' mod='bottrafficmonitor'}</h4>
    <p class="btm-legend">
        <span class="btm-legend-item btm-legend-bot"></span> {l s='Detected' mod='bottrafficmonitor'}
        <span class="btm-legend-item btm-legend-blocked"></span> {l s='Blocked' mod='bottrafficmonitor'}
    </p>
    <div class="btm-chart-container">
    <div class="btm-chart btm-chart-{$granularity|escape:'html':'UTF-8'}">
        {foreach from=$dashboard.days item=day name=btm_chart}
            <div class="btm-chart-col" title="{$day.day|escape:'html':'UTF-8'} : {$day.detected|intval} / {$day.blocked|intval}">
                <div class="btm-chart-bars">
                    <div class="btm-bar btm-bar-blocked" style="height: {$day.blocked_pct|intval}%"></div>
                    <div class="btm-bar btm-bar-bot" style="height: {$day.detected_pct|intval}%"></div>
                </div>
                {if $granularity != 'minute' || $smarty.foreach.btm_chart.index % 5 == 0}
                    <span class="btm-chart-label">{$day.label|escape:'html':'UTF-8'}</span>
                {/if}
            </div>
        {/foreach}
    </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="panel">
            <div class="panel-heading"><i class="icon-globe"></i> {l s='Top IP addresses' mod='bottrafficmonitor'}</div>
            {capture name='btm_title_ip'}{l s='IP address' mod='bottrafficmonitor'}{/capture}
            {btm_top_table rows=$dashboard.top_ips title=$smarty.capture.btm_title_ip rule_type='ip'}
        </div>
    </div>
    <div class="col-md-6">
        <div class="panel">
            <div class="panel-heading"><i class="icon-desktop"></i> {l s='Top User-Agents' mod='bottrafficmonitor'}</div>
            {btm_top_table rows=$dashboard.top_user_agents title='User-Agent' rule_type='ua'}
        </div>
    </div>
</div>
</div>
