{* GjallarBlog - Copyright (C) 2024-2026 Rikard Malmborg / CONRAM.IT. License: GPL version 2 or later. Authors, credits and contact: see main.inc.php. *}
<h2>GjallarBlog · {'Entries'|translate}</h2>
<div class="gjallarblog-admin gb-theme-{$GB_ADMIN_THEME}">
{include file=$GB_ICON_TEMPLATE}  {include file=$GB_INTRO_TEMPLATE}
  {if $GB_NOTICE}<p class="gb-notice" role="status">{$GB_NOTICE|escape}</p>{/if}
  {if $GB_ERRORS}<div class="gb-error-summary" role="alert" tabindex="-1"><p>{'Please correct the highlighted fields. Your text has been kept.'|translate}</p><ul>{foreach from=$GB_ERRORS item=error}<li>{$error|escape}</li>{/foreach}</ul></div>{/if}
  <details class="gb-new-entry" id="new-entry" {if $GB_NEW_OPEN}open{/if}>
    <summary><span class="icon-plus-circled icon-blue gb-round-icon" aria-hidden="true"></span>{'New journal entry'|translate}</summary>
    <form method="post" action="{$GB_ADMIN|escape}" data-gb-form {if $GB_UNSAVED=='new'}data-gb-unsaved{/if} data-upload-url="{$GB_ADMIN|escape}">
      <input type="hidden" name="pwg_token" value="{$PWG_TOKEN|escape}">
        {include file=$GB_EDITOR_TEMPLATE editor=$GB_NEW editor_id=0 title_name='post_header' body_name='post_textarea' date_name='post_date' time_name='post_time' submit_label='Publish entry'|translate}
    </form>
  </details>
  {if $GB_PREVIEW}<section class="gb-preview" id="gb-preview" tabindex="-1"><h3>{'Preview — not published'|translate}</h3><p>{'Content preview; the gallery theme supplies the final page styling.'|translate}</p><iframe title="{'Entry preview'|translate|escape}" sandbox="" referrerpolicy="no-referrer" srcdoc="{$GB_PREVIEW|escape:'html':'UTF-8'}"></iframe></section>{/if}
  <h3 id="published-entries" tabindex="-1"><span class="icon-book icon-purple gb-round-icon" aria-hidden="true"></span>{'Published entries'|translate}</h3>
  <p class="gb-help">{'Times use the gallery server timezone:'|translate} {$GB_TIMEZONE|escape}</p>
  {foreach from=$GB_POSTS item=entry}
    <details class="gjallarblog-edit" id="entry-{$entry.id}" {if $GB_OPEN_ID==$entry.id}open{/if}>
      <summary><span class="gb-edit-cue">{'Edit'|translate}</span> {$entry.header|escape:'html':'UTF-8'} <small> · {$entry.display_date|escape}</small></summary>
      <form method="post" action="{$GB_ADMIN|escape}" data-gb-form {if $GB_UNSAVED==$entry.id}data-gb-unsaved{/if} data-upload-url="{$GB_ADMIN|escape}">
        <input type="hidden" name="pwg_token" value="{$PWG_TOKEN|escape}">
        <input type="hidden" name="edit_post_id" value="{$entry.id}">
        {include file=$GB_EDITOR_TEMPLATE editor=$entry editor_id=$entry.id title_name='edit_post_header' body_name='edit_post_text' date_name='edit_post_date' time_name='edit_post_time' submit_label='Save changes'|translate}
      </form>
      <form class="gb-delete-form" method="post" action="{$GB_ADMIN|escape}" data-confirm="{$entry.delete_confirm|escape:'html':'UTF-8'}">
        <input type="hidden" name="pwg_token" value="{$PWG_TOKEN|escape}">
        <input type="hidden" name="del" value="{$entry.id}">
        {* The browser asks before deleting. Without JavaScript it cannot, so a tick box takes its place. *}
        <noscript><label><input type="checkbox" required name="confirm_delete" value="1"> {'I understand that deletion is permanent.'|translate}</label></noscript>
        <button class="gb-danger" type="submit">{'Delete entry permanently'|translate}</button>
      </form>
    </details>
  {foreachelse}<p>{'No entries yet.'|translate}</p>{/foreach}
  {if $GB_PAGE_COUNT>1}<nav class="gjallarblog-pagination" aria-label="{'Entry list pages'|translate|escape}">{foreach from=$GB_PAGES item=p}{if $p===null}<span class="gb-page-gap">…</span>{elseif $p==$GB_PAGE}<span aria-current="page" aria-label="{'Page'|translate|escape} {$p}">{$p}</span>{else}<a href="{$GB_ADMIN|regex_replace:'/&npage=[0-9]+/':''|escape}&amp;npage={$p}#published-entries" aria-label="{'Page'|translate|escape} {$p}">{$p}</a>{/if}{/foreach}</nav>{/if}
</div>
