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

{foreach from=$rule_groups item=group}
    <div class="panel btm-rules">
        <div class="panel-heading">
            {if $group.action == 'block'}
                <i class="icon-ban"></i> {l s='Blocking rules' mod='bottrafficmonitor'}
            {else}
                <i class="icon-ok-circle"></i> {l s='Whitelist' mod='bottrafficmonitor'}
            {/if}
            <span class="badge">{$group.rules|count|intval}</span>
        </div>
        {if !$group.rules}
            <p class="btm-empty">{l s='No rule defined.' mod='bottrafficmonitor'}</p>
        {else}
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>{l s='Type' mod='bottrafficmonitor'}</th>
                            <th>{l s='Value' mod='bottrafficmonitor'}</th>
                            <th>{l s='Status' mod='bottrafficmonitor'}</th>
                            <th>{l s='Expires' mod='bottrafficmonitor'}</th>
                            {if $group.action == 'block'}
                                <th>{l s='Blocked requests' mod='bottrafficmonitor'}</th>
                                <th>{l s='Last block' mod='bottrafficmonitor'}</th>
                            {/if}
                            <th class="text-right">{l s='Actions' mod='bottrafficmonitor'}</th>
                        </tr>
                    </thead>
                    <tbody>
                        {foreach from=$group.rules item=rule}
                            <tr{if $rule.status != 'active'} class="btm-rule-disabled"{/if}>
                                <td>
                                    {if $rule.target == 'ip'}<i class="icon-globe"></i> IP{else}<i class="icon-desktop"></i> User-Agent{/if}
                                    {if $rule.match_type == 'cidr'}<span class="label label-default">CIDR</span>
                                    {elseif $rule.match_type == 'range'}<span class="label label-default">{l s='Range' mod='bottrafficmonitor'}</span>
                                    {elseif $rule.match_type == 'regex'}<span class="label label-default">Regex</span>{/if}
                                    {if $rule.source == 'default'}<span class="label label-info">{l s='Suggested' mod='bottrafficmonitor'}</span>
                                    {elseif $rule.source == 'auto'}<span class="label label-warning">{l s='Automatic' mod='bottrafficmonitor'}</span>{/if}
                                </td>
                                <td class="btm-wrap"><span class="text-muted">#{$rule.id_bottrafficmonitor_rule|intval}</span> <code>{$rule.value|escape:'html':'UTF-8'}</code></td>
                                <td>
                                    {if $rule.status == 'active'}<span class="label label-{if $group.action == 'block'}danger{else}success{/if}">{l s='Active' mod='bottrafficmonitor'}</span>
                                    {elseif $rule.status == 'expired'}<span class="label label-warning">{l s='Expired' mod='bottrafficmonitor'}</span>
                                    {else}<span class="label label-default">{l s='Inactive' mod='bottrafficmonitor'}</span>{/if}
                                </td>
                                <td>{if $rule.date_expire}{$rule.date_expire|escape:'html':'UTF-8'}{else}-{/if}</td>
                                {if $group.action == 'block'}
                                    <td><span class="badge">{$rule.hits|intval}</span></td>
                                    <td>{if $rule.last_hit}{$rule.last_hit|escape:'html':'UTF-8'}{else}-{/if}</td>
                                {/if}
                                <td class="text-right btm-actions">
                                    <button type="button" class="btn btn-default btn-xs btm-rule-action" data-action="toggle_rule" data-id="{$rule.id_bottrafficmonitor_rule|intval}">
                                        {if $rule.status == 'active'}<i class="icon-off"></i> {l s='Disable' mod='bottrafficmonitor'}{else}<i class="icon-check"></i> {l s='Enable' mod='bottrafficmonitor'}{/if}
                                    </button>
                                    <button type="button" class="btn btn-default btn-xs btm-rule-action" data-action="delete_rule" data-id="{$rule.id_bottrafficmonitor_rule|intval}" title="{l s='Delete' mod='bottrafficmonitor'}" data-confirm="{l s='Are you sure you want to delete this rule?' mod='bottrafficmonitor'}">
                                        <i class="icon-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        {/foreach}
                    </tbody>
                </table>
            </div>
        {/if}
    </div>
{/foreach}
