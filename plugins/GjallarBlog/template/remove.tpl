{* GjallarBlog - Copyright (C) 2024-2026 Rikard Malmborg / CONRAM.IT. License: GPL version 2 or later. Authors, credits and contact: see main.inc.php. *}
<h2>GjallarBlog · {'Remove plugin'|translate}</h2>
<form method="post" action="{$GB_ADMIN|escape}" class="gjallarblog-admin gb-theme-{$GB_ADMIN_THEME}">
  <input type="hidden" name="pwg_token" value="{$PWG_TOKEN|escape}">
  <input type="hidden" name="entry_count" value="{$GB_POST_COUNT}">
  {include file=$GB_INTRO_TEMPLATE}
  {if $GB_ERRORS}<div class="gb-error-summary" role="alert"><ul>{foreach from=$GB_ERRORS item=error}<li>{$error|escape}</li>{/foreach}</ul></div>{/if}
  <fieldset id="before" tabindex="-1"><legend><span class="icon-info-circled-1 icon-blue gb-round-icon" aria-hidden="true"></span>{'Before you remove'|translate}</legend>
    <p>{'Piwigo Restore uninstalls and reactivates the plugin without deleting its folder. GjallarBlog preserves entries, images and settings during Restore. Remove plugin below deletes the plugin folder; choose whether to keep or permanently erase that data.'|translate}</p>
    <p>{'Stored entries:'|translate} <strong>{$GB_POST_COUNT}</strong>.</p>
    <p>{'Stored journal images:'|translate} <strong>{$GB_MEDIA_COUNT}</strong>.</p>
    <p>{'Removing the plugin disables the journal and deletes its plugin folder. Gallery photos, albums and site branding are not removed.'|translate}</p>
  </fieldset>
  <fieldset id="your-data" tabindex="-1"><legend><span class="icon-database icon-purple gb-round-icon" aria-hidden="true"></span>{'Entries, images and settings'|translate}</legend>
    <label class="gb-check"><input type="radio" name="data_action" value="keep" {if $GB_DATA_ACTION!='erase'}checked{/if}> {'Keep journal entries, images and settings for reinstalling (recommended)'|translate}</label>
    <label class="gb-check"><input type="radio" name="data_action" value="erase" {if $GB_DATA_ACTION=='erase'}checked{/if}> {'Permanently erase journal entries, images and settings'|translate}</label>
    <p class="gb-help" id="gb-erase-help">{'Permanent erasure cannot be undone. Back up the journal first. The data is erased only after the plugin folder has been removed successfully.'|translate}</p>
    <label for="gb-erase-name">{'If erasing data, type GjallarBlog'|translate}</label>
    <input type="text" id="gb-erase-name" name="erase_name" autocomplete="off" aria-describedby="gb-erase-help">
    <label class="gb-check"><input type="checkbox" name="remove_leftovers" value="1" {if $GB_CLEANUP}checked{/if} aria-describedby="gb-leftovers-help"> {'Also remove the journal\'s entry in Piwigo\'s menu order and the empty folder _data/GjallarBlog'|translate}</label>
    <p class="gb-help" id="gb-leftovers-help">{'Applies only when erasing. If you leave it unticked, both stay behind; they are harmless and hold no journal content.'|translate}</p>
  </fieldset>
  <fieldset id="remove" tabindex="-1"><legend><span class="icon-trash-1 icon-red gb-round-icon" aria-hidden="true"></span>{'Remove plugin'|translate}</legend>
    <label class="gb-check"><input type="checkbox" name="confirm_remove" value="1" required> {'I have reviewed the entry count and data choice and want to remove this plugin.'|translate}</label>
    <div class="gb-actions"><button type="submit" class="gb-danger">{'Remove plugin'|translate}</button><a href="{$GB_SETTINGS_URL|escape}">{'Cancel and return to settings'|translate}</a></div>
  </fieldset>
</form>
