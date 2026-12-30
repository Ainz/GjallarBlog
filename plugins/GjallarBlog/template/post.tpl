{* GjallarBlog - Copyright (C) 2024-2026 Rikard Malmborg / CONRAM.IT. License: GPL version 2 or later. Authors, credits and contact: see main.inc.php. *}
<article class="gjallarblog-journal gjallarblog-post gjallarblog-single">
  {if $GB_EDIT_LINK}{include file=$GB_EDIT_LINK_TEMPLATE}{/if}
  {if $show_date}<div class="gjallarblog-meta">{$row.date|escape:'html':'UTF-8'}</div>{/if}
  <h1 dir="auto">{$row.header|escape:'html':'UTF-8'}</h1>
  <div class="post_description" dir="auto">{$row.text}</div>
  <nav class="gjallarblog-entry-navigation" aria-label="{'Entry navigation'|translate|escape}">
    {if $older}<a rel="prev" href="{$ROOT_URL}?/blog/id/{$older.id}"><span class="gb-arrow">←</span> {'Previous entry'|translate}</a>{else}<span></span>{/if}
    <a class="gjallarblog-back" href="{$ROOT_URL}?/blog/{$npage}">{$GB_BACK_LABEL|escape:'html':'UTF-8'}</a>
    {if $newer}<a rel="next" href="{$ROOT_URL}?/blog/id/{$newer.id}">{'Next entry'|translate} <span class="gb-arrow">→</span></a>{else}<span></span>{/if}
  </nav>
</article>
