{* GjallarBlog - Copyright (C) 2024-2027 Rikard Malmborg / CONRAM.IT. License: GPL version 2 or later. Authors, credits and contact: see main.inc.php. *}
  <div class="gb-editor" data-gb-editor data-upload-limit="{$GB_UPLOAD_LIMIT}"
    data-image-action-label="{'Edit image %s'|translate|escape}"
    data-image-edit-message="{'Editing image %s.'|translate|escape}"
    data-uploading-message="{'Uploading and inserting image…'|translate|escape}"
    data-image-inserted-message="{'Image inserted. Select it under Images in this entry to add a caption or change its layout.'|translate|escape}"
    data-updating-message="{'Updating image layout…'|translate|escape}"
    data-update-image-label="{'Save image layout'|translate|escape}"
    data-limit-message="{'Use no more than %s characters.'|translate|escape}"
    data-message-too-large="{'This image is larger than this server accepts. The limit is %s MB.'|translate|escape}"
    data-message-shrinking="{'Large image: making a smaller copy before uploading…'|translate|escape}"
    data-message-shrunk="{'It was reduced to %s pixels because the original was too large for the journal.'|translate|escape}"
    data-message-bad-response="{'The server did not accept the upload. You may have been signed out. Copy your text, reload the page and try again.'|translate|escape}"
    data-message-changed="{'The entry changed while the image was uploading. The image was uploaded but not inserted; choose it again to insert it.'|translate|escape}"
    data-message-over-limit="{'This image would exceed the entry character limit. Shorten the content and try again.'|translate|escape}"
    data-message-missing="{'That image is no longer in the entry.'|translate|escape}"
    data-message-failed="{'The image could not be inserted.'|translate|escape}">
  <label for="gb-title-{$editor_id}">{'Title'|translate}</label>
  <input dir="auto" id="gb-title-{$editor_id}" type="text" name="{$title_name}" value="{$editor.header|escape:'html':'UTF-8'}" required data-max="{$GB_TITLE_LIMIT}" aria-describedby="gb-title-count-{$editor_id}{if isset($GB_ERRORS[$title_name]) && (!$editor_id || $GB_OPEN_ID==$editor_id)} gb-title-error-{$editor_id}{/if}" {if isset($GB_ERRORS[$title_name]) && (!$editor_id || $GB_OPEN_ID==$editor_id)}aria-invalid="true"{/if}>
  <span id="gb-title-count-{$editor_id}" class="gb-counter" data-count-for="gb-title-{$editor_id}">{$editor.header|count_characters:true} / {$GB_TITLE_LIMIT}</span>
  {if isset($GB_ERRORS[$title_name]) && (!$editor_id || $GB_OPEN_ID==$editor_id)}<p id="gb-title-error-{$editor_id}" class="gb-error">{$GB_ERRORS[$title_name]|escape}</p>{/if}
  <p class="gb-help">{'Entry titles are plain text. HTML formatting is removed; the active theme styles the title.'|translate}</p>
  {assign var=show_errors value=(!$editor_id || $GB_OPEN_ID==$editor_id)}
  <div class="gb-date-time">
    <div>
      <label for="gb-date-{$editor_id}">{'Publication date'|translate}</label>
      <input id="gb-date-{$editor_id}" type="date" name="{$date_name}" value="{$editor.input_date|escape:'html':'UTF-8'}" max="{$GB_TODAY|escape}" required aria-describedby="gb-date-help-{$editor_id}{if $show_errors && isset($GB_ERRORS[$date_name])} gb-date-error-{$editor_id}{/if}" {if $show_errors && isset($GB_ERRORS[$date_name])}aria-invalid="true"{/if}>
    </div>
    <div>
      <label for="gb-time-{$editor_id}">{'Publication time'|translate}</label>
      <input id="gb-time-{$editor_id}" type="text" name="{$time_name}" value="{$editor.input_time|escape:'html':'UTF-8'}" placeholder="{$GB_TIME_EXAMPLE|escape}" autocomplete="off" required aria-describedby="gb-date-help-{$editor_id}{if $show_errors && isset($GB_ERRORS[$time_name])} gb-time-error-{$editor_id}{/if}" {if $show_errors && isset($GB_ERRORS[$time_name])}aria-invalid="true"{/if}>
    </div>
  </div>
  {if $show_errors && isset($GB_ERRORS[$date_name])}<p id="gb-date-error-{$editor_id}" class="gb-error">{$GB_ERRORS[$date_name]|escape}</p>{/if}
  {if $show_errors && isset($GB_ERRORS[$time_name])}<p id="gb-time-error-{$editor_id}" class="gb-error">{$GB_ERRORS[$time_name]|escape}</p>{/if}
  <p id="gb-date-help-{$editor_id}" class="gb-help">{'Type the time, for example %s. Gallery timezone:'|translate:$GB_TIME_EXAMPLE} {$GB_TIMEZONE|escape}. {'Choose a past date to republish older news; future dates are not supported.'|translate}</p>
  <label id="gb-body-label-{$editor_id}" for="gb-body-{$editor_id}">{'Content'|translate}</label>
  <p class="gb-help">{'Piwigo itself comes without a text editor, so GjallarBlog brings its own small one. It offers only what a journal entry can keep, and opening an entry never changes it.'|translate}</p>
  <div class="gb-writer">
  <div class="gb-toolbox">
  <div class="gb-format-tools" role="group" aria-label="{'Insert formatting'|translate|escape}" hidden>
    <span class="gb-tool-group">
      <button type="button" data-format="undo" aria-label="{'Undo'|translate|escape}" title="{'Undo'|translate|escape}" data-visual-only><svg aria-hidden="true"><use href="#gb-icon-undo"></use></svg></button>
      <button type="button" data-format="redo" aria-label="{'Redo'|translate|escape}" title="{'Redo'|translate|escape}" data-visual-only><svg aria-hidden="true"><use href="#gb-icon-redo"></use></svg></button>
    </span>
    <span class="gb-tool-group">
      <select data-style aria-label="{'Text style'|translate|escape}" title="{'Text style'|translate|escape}"><option value="p">{'Paragraph'|translate}</option><option value="h2">{'Heading'|translate}</option><option value="h3">{'Subheading'|translate}</option><option value="h4">{'Small heading'|translate}</option><option value="pre">{'Code block'|translate}</option></select>
    </span>
    <span class="gb-tool-group">
      <button type="button" data-format="strong" aria-label="{'Bold'|translate|escape}" title="{'Bold'|translate|escape}"><svg aria-hidden="true"><use href="#gb-icon-bold"></use></svg></button>
      <button type="button" data-format="em" aria-label="{'Italic'|translate|escape}" title="{'Italic'|translate|escape}"><svg aria-hidden="true"><use href="#gb-icon-italic"></use></svg></button>
      <button type="button" data-format="u" aria-label="{'Underline'|translate|escape}" title="{'Underline'|translate|escape}"><svg aria-hidden="true"><use href="#gb-icon-underline"></use></svg></button>
      <button type="button" data-format="s" aria-label="{'Strikethrough'|translate|escape}" title="{'Strikethrough'|translate|escape}"><svg aria-hidden="true"><use href="#gb-icon-strike"></use></svg></button>
      <button type="button" data-format="code" aria-label="{'Inline code'|translate|escape}" title="{'Inline code'|translate|escape}"><svg aria-hidden="true"><use href="#gb-icon-code"></use></svg></button>
    </span>
    <span class="gb-tool-group">
      <button type="button" data-format="a" aria-label="{'Link'|translate|escape}" title="{'Link'|translate|escape}"><svg aria-hidden="true"><use href="#gb-icon-link"></use></svg></button>
      <button type="button" data-image-open aria-label="{'Insert image'|translate|escape}" title="{'Insert image'|translate|escape}"><svg aria-hidden="true"><use href="#gb-icon-image"></use></svg></button>
      <button type="button" data-format="table" aria-label="{'Table'|translate|escape}" title="{'Table'|translate|escape}"><svg aria-hidden="true"><use href="#gb-icon-table"></use></svg></button>
      <button type="button" data-format="blockquote" aria-label="{'Quote'|translate|escape}" title="{'Quote'|translate|escape}"><svg aria-hidden="true"><use href="#gb-icon-quote"></use></svg></button>
    </span>
    <span class="gb-tool-group">
      <button type="button" data-format="align-left" aria-label="{'Align left'|translate|escape}" title="{'Align left'|translate|escape}" data-visual-only><svg aria-hidden="true"><use href="#gb-icon-align-left"></use></svg></button>
      <button type="button" data-format="align-center" aria-label="{'Align centre'|translate|escape}" title="{'Align centre'|translate|escape}" data-visual-only><svg aria-hidden="true"><use href="#gb-icon-align-center"></use></svg></button>
      <button type="button" data-format="align-right" aria-label="{'Align right'|translate|escape}" title="{'Align right'|translate|escape}" data-visual-only><svg aria-hidden="true"><use href="#gb-icon-align-right"></use></svg></button>
    </span>
    <span class="gb-tool-group">
      <button type="button" data-format="ul" aria-label="{'List'|translate|escape}" title="{'List'|translate|escape}"><svg aria-hidden="true"><use href="#gb-icon-ul"></use></svg></button>
      <button type="button" data-format="ol" aria-label="{'Numbered list'|translate|escape}" title="{'Numbered list'|translate|escape}"><svg aria-hidden="true"><use href="#gb-icon-ol"></use></svg></button>
      <button type="button" data-format="hr" aria-label="{'Horizontal line'|translate|escape}" title="{'Horizontal line'|translate|escape}"><svg aria-hidden="true"><use href="#gb-icon-hr"></use></svg></button>
    </span>
    <span class="gb-tool-group">
      <button type="button" data-format="clear" aria-label="{'Remove formatting'|translate|escape}" title="{'Remove formatting'|translate|escape}" data-visual-only><svg aria-hidden="true"><use href="#gb-icon-clear"></use></svg></button>
    </span>
    <button type="button" class="gb-html-switch" data-html-switch aria-pressed="false">{'Edit HTML'|translate}</button>
  </div>
  <div class="gb-tool-panel" data-link-panel hidden>
    <label>{'Link address (https://… or a gallery path)'|translate}<input type="text" data-link-address autocomplete="off" spellcheck="false" dir="ltr"></label>
    <button type="button" data-link-apply>{'Apply link'|translate}</button>
    <button type="button" data-link-remove>{'Remove link'|translate}</button>
    <button type="button" data-link-cancel>{'Cancel'|translate}</button>
  </div>
  <div class="gb-tool-panel" data-image-panel role="group" aria-label="{'Image layout'|translate|escape}" hidden>
    <button type="button" data-image-edit>{'Image layout'|translate}</button>
    <button type="button" class="gb-danger" data-image-delete>{'Remove image'|translate}</button>
  </div>
  <div class="gb-tool-panel" data-table-panel role="group" aria-label="{'Table'|translate|escape}" hidden>
    <button type="button" data-format="row-add">{'Add row'|translate}</button>
    <button type="button" data-format="column-add">{'Add column'|translate}</button>
    <button type="button" data-format="row-delete">{'Delete row'|translate}</button>
    <button type="button" data-format="column-delete">{'Delete column'|translate}</button>
  </div>
  </div>
  <input type="file" accept="image/png,image/jpeg,image/webp" data-image-file hidden>
  <dialog class="gb-image-tools" data-image-tools aria-label="{'Image layout controls'|translate|escape}" aria-describedby="gb-image-dialog-help-{$editor_id}">
    <div class="gb-image-dialog-heading"><strong>{'Image layout'|translate}</strong><button type="button" class="gb-image-close" data-image-cancel aria-label="{'Close image layout controls'|translate|escape}">&times;</button></div>
    <p id="gb-image-dialog-help-{$editor_id}" class="gb-help">{'The image is already in the entry. Adjust its alternative text, caption, placement or width here.'|translate}</p>
    <p class="gb-help">{'Images are separate blocks by default so text does not wrap unexpectedly. Inline images are opt-in.'|translate}</p>
    <img class="gb-image-preview" data-image-preview alt="" hidden>
    <label>{'Alternative text'|translate}<input type="text" data-image-alt maxlength="255"></label>
    <label>{'Caption (optional)'|translate}<input type="text" data-image-caption maxlength="255"></label>
    <label>{'Link address (https://… or a gallery path)'|translate}<input type="text" data-image-link autocomplete="off" spellcheck="false" dir="ltr"></label>
    <label>{'Placement'|translate}<select data-image-layout><option value="center">{'Own row · centred'|translate}</option><option value="left">{'Own row · left'|translate}</option><option value="right">{'Own row · right'|translate}</option><option value="inline">{'Inline with text'|translate}</option></select></label>
    <label data-image-size-label>{'Image width'|translate}<select data-image-size><option value="small">{'Small'|translate}</option><option value="medium" selected>{'Medium'|translate}</option><option value="full">{'Full width'|translate}</option></select></label>
    <div class="gb-actions"><button type="button" class="buttonLike" data-image-insert>{'Save image layout'|translate}</button><button type="button" class="gb-danger" data-image-remove>{'Remove image'|translate}</button><button type="button" data-image-cancel>{'Cancel'|translate}</button></div>
    <p class="gb-image-status" data-image-status role="status" aria-live="polite"></p>
  </dialog>
  <div class="gjallarblog-post gb-visual-frame" data-visual-frame hidden><div class="post_description gb-visual" data-visual contenteditable="true" role="textbox" aria-multiline="true" dir="auto" aria-labelledby="gb-body-label-{$editor_id}" aria-describedby="gb-body-count-{$editor_id} gb-body-help-{$editor_id}"></div></div>
  <textarea dir="auto" id="gb-body-{$editor_id}" name="{$body_name}" rows="10" required data-max="{$GB_BODY_LIMIT}" aria-describedby="gb-body-count-{$editor_id} gb-body-help-{$editor_id}{if isset($GB_ERRORS[$body_name]) && (!$editor_id || $GB_OPEN_ID==$editor_id)} gb-body-error-{$editor_id}{/if}" {if isset($GB_ERRORS[$body_name]) && (!$editor_id || $GB_OPEN_ID==$editor_id)}aria-invalid="true"{/if}>{$editor.text|escape:'html':'UTF-8'}</textarea>
  </div>
  <p class="gb-error" data-body-message role="alert" hidden></p>
  <p class="gb-removed-note" data-removed-note data-message="{'The journal does not support this and removes it when you save: %s'|translate|escape}" role="status" hidden></p>
  <span id="gb-body-count-{$editor_id}" class="gb-counter" data-count-for="gb-body-{$editor_id}">{$editor.text|count_characters:true} / {$GB_BODY_LIMIT}</span>
  {if isset($GB_ERRORS[$body_name]) && (!$editor_id || $GB_OPEN_ID==$editor_id)}<p id="gb-body-error-{$editor_id}" class="gb-error">{$GB_ERRORS[$body_name]|escape}</p>{/if}
  <p id="gb-body-help-{$editor_id}" class="gb-help">{'Characters include HTML markup. Scripts, embedded frames and unsupported markup are removed.'|translate}</p>
  <div class="gb-existing-images" data-existing-images hidden><strong>{'Images in this entry'|translate}</strong><p class="gb-help">{'Images are inserted immediately with a centred, medium-width layout. Select an image below to add a caption or change its layout.'|translate}</p><div data-image-list></div></div>
  <p class="gb-image-insert-status gb-help" data-image-insert-status role="status" aria-live="polite"></p>
  <details class="gb-help" data-html-only><summary>{'Formatting help'|translate}</summary>
    <p>{'Use the buttons or HTML. Headings use h2–h4; the journal page title is h1. Inside code samples, write angle brackets as HTML entities so tags display as literal text. Preview shows filtered content without saving it. Publishing a new entry or saving edits makes the entry public immediately.'|translate}</p>
    <pre>&lt;h2&gt;{'Section heading'|translate}&lt;/h2&gt;
&lt;h3&gt;{'Subheading'|translate}&lt;/h3&gt;
&lt;hr&gt;
&lt;blockquote&gt;{'A quoted passage.'|translate}&lt;/blockquote&gt;
&lt;p&gt;{'Inline code:'|translate} &lt;code&gt;safe_snippet()&lt;/code&gt;&lt;/p&gt;
&lt;pre&gt;&lt;code&gt;&amp;lt;strong&amp;gt;{'Literal code sample'|translate}&amp;lt;/strong&amp;gt;&lt;/code&gt;&lt;/pre&gt;
&lt;p&gt;{'A paragraph of text.'|translate}&lt;/p&gt;
&lt;p class="gb-text--center"&gt;{'A paragraph of text.'|translate}&lt;/p&gt;
&lt;a href="index.php?/categories"&gt;{'Browse albums'|translate}&lt;/a&gt;
&lt;img src="upload/example.jpg" alt="{'Describe the image'|translate}"&gt;</pre>
  </details>
  <div class="gb-actions">
    <button class="buttonLike" type="submit" name="submit_post" value="1">{$submit_label|escape}</button>
    <button type="submit" name="preview" value="1">{'Preview'|translate}</button>
    {if $editor_id}<a href="{$ROOT_URL}index.php?/blog/id/{$editor_id}">{'View published entry'|translate}</a>{/if}
  </div>
  <p class="gb-help">{'Publishing or saving makes these changes visible immediately.'|translate}</p>
</div>
