{* GjallarBlog - Copyright (C) 2024-2026 Rikard Malmborg / CONRAM.IT. License: GPL version 2 or later. Authors, credits and contact: see main.inc.php. *}
<p class="gb-intro">{$GB_INTRO|escape}</p>
<nav class="gb-sections" aria-label="{'On this page'|translate|escape}">{foreach from=$GB_SECTIONS key=address item=label name=sections}<span><a href="{$address|escape}">{$label|escape}</a>{if !$smarty.foreach.sections.last}<span class="gb-pipe" aria-hidden="true">|</span>{/if}</span>{/foreach}</nav>
