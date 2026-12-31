{* GjallarBlog - Copyright (C) 2024-2026 Rikard Malmborg / CONRAM.IT. License: GPL version 2 or later. Authors, credits and contact: see main.inc.php. *}
<section class="gjallarblog-journal" aria-label="{$GB_NAME|escape:'html':'UTF-8'}">
  <header class="gjallarblog-heading">
    <div>{if $GB_EMBEDDED}<h2>{$GB_NAME|escape:'html':'UTF-8'}</h2>{else}<h1>{$GB_NAME|escape:'html':'UTF-8'}</h1>{/if}
    {if $GB_DESCRIPTION!==''}<p>{$GB_DESCRIPTION|escape:'html':'UTF-8'}</p>{/if}</div>
    {if $GB_EDIT_LINK}{include file=$GB_EDIT_LINK_TEMPLATE}{/if}
  </header>
  <ul class="gjallarblog_posts">
  {foreach from=$row item=value}
    <li class="gjallarblog-post">
      {if $show_date}<div class="gjallarblog-meta">{$value.date|escape:'html':'UTF-8'}</div>{/if}
      {if $GB_EMBEDDED}<h3 dir="auto">{else}<h2 dir="auto">{/if}<a href="{$ROOT_URL}?/blog/id/{$value.id}">{$value.header|escape:'html':'UTF-8'}</a>{if $GB_EMBEDDED}</h3>{else}</h2>{/if}
      <div class="post_description" dir="auto">{$value.text}</div>
      {if $value.more!==''}<a class="gjallarblog-permalink" href="{$ROOT_URL}?/blog/id/{$value.id}" aria-label="{$value.more|escape:'html':'UTF-8'}: {$value.header|escape:'html':'UTF-8'}">{$value.more|escape:'html':'UTF-8'} <span class="gb-arrow">→</span></a>{/if}
    </li>
  {foreachelse}<li class="gjallarblog-post">{'No journal entries have been published yet.'|translate}</li>{/foreach}
  </ul>
  {if $GB_MORE}<p class="gjallarblog-all"><a href="{$ROOT_URL}?/blog">{'All entries'|translate}</a></p>{/if}
  {if $pages>1}<nav class="navigationBar gjallarblog-pagination" aria-label="{'Journal pages'|translate|escape}">{foreach from=$pagi item=v}{if $v===null}<span class="gb-page-gap">…</span>{elseif $v==$npage}<span class="pageNumberSelected" aria-current="page" aria-label="{'Page'|translate|escape} {$v}">{$v}</span>{else}<a href="{$ROOT_URL}?/blog/{$v}" aria-label="{'Page'|translate|escape} {$v}">{$v}</a>{/if}{/foreach}</nav>{/if}
</section>
