{* GjallarBlog - Copyright (C) 2024-2026 Rikard Malmborg / CONRAM.IT. License: GPL version 2 or later. Authors, credits and contact: see main.inc.php. *}
<h2>GjallarBlog · {'Layout'|translate}</h2>
<form method="post" action="{$GB_ADMIN|escape}" class="gjallarblog-admin gb-with-savebar gb-theme-{$GB_ADMIN_THEME}" data-gb-form {if $GB_UNSAVED}data-gb-unsaved{/if} data-limit-message="{'Use no more than %s characters.'|translate|escape}">
  <input type="hidden" name="pwg_token" value="{$PWG_TOKEN|escape}">
  {include file=$GB_INTRO_TEMPLATE}
  {if $GB_NOTICE}<p class="gb-notice" role="status">{$GB_NOTICE|escape}</p>{/if}
  {if $GB_ERRORS}<div class="gb-error-summary" role="alert" tabindex="-1"><p>{'Please correct the highlighted fields. Your text has been kept.'|translate}</p><ul>{foreach from=$GB_ERRORS item=error}<li>{$error|escape}</li>{/foreach}</ul></div>{/if}
  <fieldset id="journal-page" tabindex="-1"><legend><span class="icon-book icon-blue gb-round-icon" aria-hidden="true"></span>{'Journal page'|translate}</legend>
    <p>{'The journal always has a page of its own, with page numbers when there are more entries than fit on one page.'|translate} <a href="{$GB_JOURNAL|escape}">{'Open the journal page'|translate}</a></p>
    <label for="gb-page-size">{'Entries per page'|translate}</label>
    <input type="number" id="gb-page-size" name="posts_per_page" min="1" max="999" value="{$GB_SETTINGS.posts_per_page|escape}" required aria-describedby="gb-help-page-size{if isset($GB_ERRORS.posts_per_page)} gb-error-page-size{/if}" {if isset($GB_ERRORS.posts_per_page)}aria-invalid="true"{/if}>
    {if isset($GB_ERRORS.posts_per_page)}<p class="gb-error" id="gb-error-page-size">{$GB_ERRORS.posts_per_page|escape}</p>{/if}
    <p class="gb-help" id="gb-help-page-size">{'Choose any number of entries for each page of the journal. Keep the length of the page and the layout of your site in mind.'|translate}</p>
    <p class="gb-help">{'Entries are at most about 620 to 660 pixels wide, depending on the theme\'s font. Full-width images fill the same column. On smaller screens, entries shrink to fit.'|translate}</p>
  </fieldset>
  <fieldset id="home-albums" tabindex="-1"><legend><span class="icon-home icon-green gb-round-icon" aria-hidden="true"></span>{'Home and album pages'|translate}</legend>
    <p>{'You can also show the latest entries on the home page and on album pages. The two choices are independent of each other. Choose Hidden for both to show entries on the journal page only.'|translate}</p>
    <label for="gb-home_display">{'Gallery home'|translate}</label>
    <select id="gb-home_display" name="home_display" aria-describedby="gb-help-home_display{if isset($GB_ERRORS.home_display)} gb-error-home_display{/if}" {if isset($GB_ERRORS.home_display)}aria-invalid="true"{/if}>
      {foreach from=['hidden'=>'Hidden','before'=>'Above the albums','after'=>'Below the albums'] key=value item=label}
      <option value="{$value}" {if $GB_SETTINGS.home_display==$value}selected{/if}>{$label|translate}</option>
      {/foreach}
    </select>
    {if isset($GB_ERRORS.home_display)}<p class="gb-error" id="gb-error-home_display">{$GB_ERRORS.home_display|escape}</p>{/if}
    <p class="gb-help" id="gb-help-home_display">{'Shows the latest entries above or below everything else on the home page.'|translate}</p>
    <label for="gb-album_display">{'Album pages'|translate}</label>
    <select id="gb-album_display" name="album_display" aria-describedby="gb-help-album_display{if isset($GB_ERRORS.album_display)} gb-error-album_display{/if}" {if isset($GB_ERRORS.album_display)}aria-invalid="true"{/if}>
      {foreach from=['hidden'=>'Hidden','before'=>'Above the albums','after'=>'Below the albums'] key=value item=label}
      <option value="{$value}" {if $GB_SETTINGS.album_display==$value}selected{/if}>{$label|translate}</option>
      {/foreach}
    </select>
    {if isset($GB_ERRORS.album_display)}<p class="gb-error" id="gb-error-album_display">{$GB_ERRORS.album_display|escape}</p>{/if}
    <p class="gb-help" id="gb-help-album_display">{'Shows the same latest entries on every album page, at every album level, above or below its albums and photos.'|translate}</p>
    <label for="gb-recent">{'Number of latest entries'|translate}</label>
    <input type="number" id="gb-recent" name="recent_entries" min="1" max="5" value="{$GB_SETTINGS.recent_entries|escape}" required aria-describedby="gb-help-recent{if isset($GB_ERRORS.recent_entries)} gb-error-recent{/if}" {if isset($GB_ERRORS.recent_entries)}aria-invalid="true"{/if}>
    {if isset($GB_ERRORS.recent_entries)}<p class="gb-error" id="gb-error-recent">{$GB_ERRORS.recent_entries|escape}</p>{/if}
    <p class="gb-help" id="gb-help-recent">{'For the home page and album pages: 1 to 5 entries. A link below them opens the journal page with all entries.'|translate}</p>
  </fieldset>
  <fieldset id="excerpts" tabindex="-1"><legend><span class="icon-docs icon-purple gb-round-icon" aria-hidden="true"></span>{'Excerpts'|translate}</legend>
    <label class="gb-check"><input type="checkbox" name="excerpts" aria-describedby="gb-help-excerpts" {if $GB_SETTINGS.excerpts}checked{/if}> {'Show an excerpt instead of the full entry'|translate}</label>
    <p id="gb-help-excerpts" class="gb-help">{'Applies wherever entries are listed: on the journal page, the home page and album pages. An excerpt has the first image and the first words of the entry. Entries with no more words than that are shown exactly as written.'|translate}</p>
    <label for="gb-excerpt_words">{'Number of words'|translate}</label>
    <input type="number" id="gb-excerpt_words" name="excerpt_words" min="10" max="500" value="{$GB_SETTINGS.excerpt_words|escape}" required aria-describedby="gb-help-excerpt_words{if isset($GB_ERRORS.excerpt_words)} gb-error-excerpt_words{/if}" {if isset($GB_ERRORS.excerpt_words)}aria-invalid="true"{/if}>
    {if isset($GB_ERRORS.excerpt_words)}<p class="gb-error" id="gb-error-excerpt_words">{$GB_ERRORS.excerpt_words|escape}</p>{/if}
    <p class="gb-help" id="gb-help-excerpt_words">{'From 10 to 500 words. Words in tables and captions count too.'|translate}</p>
    <label for="gb-more_label">{'Link text'|translate}</label>
    <input type="text" id="gb-more_label" name="more_label" value="{$GB_SETTINGS.more_label|escape:'html':'UTF-8'}" placeholder="{'Read more'|translate|escape}" data-max="60" aria-describedby="gb-help-more_label{if isset($GB_ERRORS.more_label)} gb-error-more_label{/if}" {if isset($GB_ERRORS.more_label)}aria-invalid="true"{/if}>
    {if isset($GB_ERRORS.more_label)}<p class="gb-error" id="gb-error-more_label">{$GB_ERRORS.more_label|escape}</p>{/if}
    <p class="gb-help" id="gb-help-more_label">{'Leave this empty to show "Read more" in each visitor\'s language. Your own text is shown to everyone as you write it. Up to 60 characters.'|translate}</p>
  </fieldset>
  <fieldset id="date-time" tabindex="-1"><legend><span class="icon-clock icon-yellow gb-round-icon" aria-hidden="true"></span>{'Date and time'|translate}</legend>
    <label class="gb-check"><input type="checkbox" name="show_date" aria-describedby="gb-help-show_date" {if $GB_SETTINGS.show_date}checked{/if}> {'Show dates'|translate}</label>
    <p id="gb-help-show_date" class="gb-help">{'Show the publication date alongside each entry on journal, home and album pages.'|translate}</p>
    <p id="gb-help-date_format" class="gb-help">{'These settings only choose how dates and times are written. The language follows Piwigo, and the time is that of the gallery server.'|translate}</p>
    <label for="gb-date_format">{'Date format'|translate}</label>
    <select id="gb-date_format" name="date_format" aria-describedby="gb-help-date_format{if isset($GB_ERRORS.date_format)} gb-error-date_format{/if}" {if isset($GB_ERRORS.date_format)}aria-invalid="true"{/if}>
      {foreach from=['j F Y'=>'Long month: 22 October 2026','j-M-Y'=>'Short month: 22-Oct-2026','Y-m-d'=>'ISO: 2026-10-22','d/m/Y'=>'Day/month/year: 22/10/2026'] key=value item=label}
      <option value="{$value}" {if $GB_SETTINGS.date_format==$value}selected{/if}>{$label|translate}</option>
      {/foreach}
    </select>
    {if isset($GB_ERRORS.date_format)}<p id="gb-error-date_format" class="gb-error">{$GB_ERRORS.date_format|escape}</p>{/if}
    <label for="gb-time_format">{'Time format'|translate}</label>
    <select id="gb-time_format" name="time_format" aria-describedby="gb-help-time_format gb-help-date_format{if isset($GB_ERRORS.time_format)} gb-error-time_format{/if}" {if isset($GB_ERRORS.time_format)}aria-invalid="true"{/if}>
      {foreach from=['24'=>'24-hour: 14:30','12'=>'12-hour: 2:30 PM'] key=value item=label}
      <option value="{$value}" {if $GB_SETTINGS.time_format==$value}selected{/if}>{$label|translate}</option>
      {/foreach}
    </select>
    {if isset($GB_ERRORS.time_format)}<p id="gb-error-time_format" class="gb-error">{$GB_ERRORS.time_format|escape}</p>{/if}
    <p id="gb-help-time_format" class="gb-help">{'Used when you write and manage entries. Public pages show the date only.'|translate}</p>
  </fieldset>
  <div class="savebar-footer">
    <div class="savebar-footer-start"></div>
    <div class="savebar-footer-end">
      <div class="savebar-footer-block"><button class="buttonLike" type="submit" name="submit_config" value="1"><i class="icon-floppy" aria-hidden="true"></i> {'Save settings'|translate}</button></div>
    </div>
  </div>
</form>
