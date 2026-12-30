{* GjallarBlog - Copyright (C) 2024-2026 Rikard Malmborg / CONRAM.IT. License: GPL version 2 or later. Authors, credits and contact: see main.inc.php. *}
<h2>GjallarBlog · {'Options'|translate}</h2>
<form method="post" action="{$GB_ADMIN|escape}" class="gjallarblog-admin gb-with-savebar gb-theme-{$GB_ADMIN_THEME}" data-gb-form {if $GB_UNSAVED}data-gb-unsaved{/if} data-limit-message="{'Use no more than %s characters.'|translate|escape}">
  <input type="hidden" name="pwg_token" value="{$PWG_TOKEN|escape}">
  {include file=$GB_INTRO_TEMPLATE}
  {if $GB_NOTICE}<p class="gb-notice" role="status">{$GB_NOTICE|escape}</p>{/if}
  {if $GB_ERRORS}<div class="gb-error-summary" role="alert" tabindex="-1"><p>{'Please correct the highlighted fields. Your text has been kept.'|translate}</p><ul>{foreach from=$GB_ERRORS item=error}<li>{$error|escape}</li>{/foreach}</ul></div>{/if}
  <fieldset id="identity" tabindex="-1"><legend><span class="icon-tags icon-purple gb-round-icon" aria-hidden="true"></span>{'Journal name and description'|translate}</legend>
    <label for="gb-blog_name">{'Journal name'|translate}</label>
    <input type="text" id="gb-blog_name" name="blog_name" value="{$GB_SETTINGS.blog_name|escape:'html':'UTF-8'}" data-max="255" required aria-describedby="gb-help-blog_name{if isset($GB_ERRORS.blog_name)} gb-error-blog_name{/if}" {if isset($GB_ERRORS.blog_name)}aria-invalid="true"{/if}>
    {if isset($GB_ERRORS.blog_name)}<p id="gb-error-blog_name" class="gb-error">{$GB_ERRORS.blog_name|escape}</p>{/if}
    <p id="gb-help-blog_name" class="gb-help">{'Used for the menu link, journal heading and return links. Up to 255 plain-text characters; HTML formatting is removed and the active theme styles it.'|translate}</p>
    <label for="gb-blog_description">{'Description'|translate}</label>
    <input type="text" id="gb-blog_description" name="blog_description" value="{$GB_SETTINGS.blog_description|escape:'html':'UTF-8'}" data-max="255"  aria-describedby="gb-help-blog_description{if isset($GB_ERRORS.blog_description)} gb-error-blog_description{/if}" {if isset($GB_ERRORS.blog_description)}aria-invalid="true"{/if}>
    {if isset($GB_ERRORS.blog_description)}<p id="gb-error-blog_description" class="gb-error">{$GB_ERRORS.blog_description|escape}</p>{/if}
    <p id="gb-help-blog_description" class="gb-help">{'Shown below the journal title. Up to 255 characters.'|translate}</p>
  </fieldset>
  <fieldset id="menu-link" tabindex="-1"><legend><span class="icon-menu icon-blue gb-round-icon" aria-hidden="true"></span>{'Menu link'|translate}</legend>
    <label class="gb-check"><input type="checkbox" name="show_menu" aria-describedby="gb-help-show_menu" {if $GB_SETTINGS.show_menu}checked{/if}> {'Show journal link'|translate}</label>
    <p id="gb-help-show_menu" class="gb-help">{'Show the journal menu block. Hiding it does not make entries private or disable the journal address.'|translate}</p>
    <p class="gb-help">{'The theme controls the appearance of the link. Piwigo menu visibility settings also apply.'|translate}</p>
    <p><a href="{$GB_MENU_SETTINGS|escape}">{'Position the journal link in Configuration → Menus.'|translate}</a></p>
  </fieldset>
  <fieldset id="languages" tabindex="-1"><legend><span class="icon-language icon-green gb-round-icon" aria-hidden="true"></span>{'Languages'|translate}</legend>
    <p>{'The journal and its administration follow Piwigo\'s language. Signed-in users get the language in their profile; visitors get their browser\'s language if it is active in Piwigo, otherwise the gallery\'s default language.'|translate}</p>
    <p>{'Available in: %s.'|translate:$GB_LANGUAGES}</p>
    <p class="gb-help">{'In any other language the journal appears in English.'|translate}</p>
  </fieldset>
  <div class="savebar-footer">
    <div class="savebar-footer-start"></div>
    <div class="savebar-footer-end">
      <div class="savebar-footer-block"><button class="buttonLike" type="submit" name="submit_config" value="1"><i class="icon-floppy" aria-hidden="true"></i> {'Save settings'|translate}</button></div>
    </div>
  </div>
</form>
