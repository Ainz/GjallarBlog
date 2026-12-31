/*
 * GjallarBlog - Copyright (C) 2024-2026 Rikard Malmborg / CONRAM.IT
 * License: GPL version 2 or later. Authors, credits and contact: see main.inc.php.
 */
/* GjallarBlog: the entry form with its toolbar, image tools and character counters. */
(() => {
    'use strict';
    const length = (value) => Array.from(value.replace(/\r\n?/g, '\n')).length;
    const escapeAttribute = (value) => value.replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;');
    const escapeText = (value) => value.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    // Text around the cursor inside an open paragraph goes into its own paragraph, because a figure cannot be inside one.
    const insertBlock = (content, start, end, block) => {
        let before = content.slice(0, start),
            after = content.slice(end),
            split = '',
            line = null;
        const paragraph = before.match(/<p(?:\s[^>]*)?>(?![^]*<p[\s>])([^]*)$/i);
        if (paragraph && !/<\/p>/i.test(paragraph[1]) && /<\/p>/i.test(after)) {
            // Formatting that is open at the cursor, such as bold, is closed before the block and reopened after it.
            const open = [];
            for (const [tag, slash, name] of paragraph[1].matchAll(/<(\/?)([a-z][a-z0-9]*)\b[^>]*>/gi)) {
                if (slash) {
                    open.pop();
                } else if (!/^(?:br|img|wbr)$/i.test(name)) {
                    open.push({ tag, name });
                }
            }
            const closing = open
                .map(({ name }) => `</${name}>`)
                .reverse()
                .join('');
            const opening = open.map(({ tag }) => tag).join('');
            const paragraphTag = paragraph[0].slice(0, paragraph[0].length - paragraph[1].length);
            const emptyEnd = /^(?:\s|&nbsp;|<br\b[^>]*>|<\/[a-z][a-z0-9]*>)*?<\/p>/i;
            const hasStart = /<img\b/i.test(paragraph[1]) || paragraph[1].replace(/<[^>]*>|&nbsp;/g, '').trim() !== '';
            const hasEnd = !emptyEnd.test(after);
            before = hasStart ? `${before}${closing}</p>\n` : before.slice(0, paragraph.index);
            after = hasEnd ? `\n${paragraphTag}${opening}${after}` : after.replace(emptyEnd, '');
            split = (hasStart ? 'before' : '') + (hasEnd ? 'after' : '');
            line = { className: split ? '' : paragraphTag.match(/\bclass="([^"]*)"/)?.[1] || '' };
        }
        return { content: before + block + after, cursor: before.length + block.length, split, line };
    };
    // Remembers, for this browser tab, the text around an image that split a paragraph.
    // Choosing "Inline with text" later puts the image back into that text, but only if the text is unchanged.
    // The sides are "before", "after" or both: where the paragraph had text or another image.
    const splitKey = (image) =>
        `gjallarblog-split-${image.getAttribute('src').match(/[a-f0-9]{32}/)?.[0] || image.getAttribute('src')}`;
    const splitContext = (figure, sides) => {
        const near = [
            sides.includes('before') && [figure.previousElementSibling, figure.previousSibling],
            sides.includes('after') && [figure.nextElementSibling, figure.nextSibling],
        ].filter(Boolean);
        const intact = near.every(
            ([paragraph, node]) =>
                paragraph?.tagName === 'P' && !(node.nodeType === Node.TEXT_NODE && node.data.trim()),
        );
        if (!near.length || !intact) {
            return null;
        }
        const texts = near.map(([paragraph], index) =>
            paragraph.textContent.trim().slice(...(sides.startsWith('before') && index === 0 ? [-40] : [0, 40])),
        );
        const images = near.map(([paragraph]) => paragraph.querySelectorAll('img').length);
        return [sides, ...texts, ...images].join('|');
    };
    const rememberSplit = (image, figure, sides) => {
        const context = splitContext(figure, sides);
        // Browsers can block sessionStorage; the image then simply stays in a paragraph of its own.
        try {
            if (context) {
                sessionStorage.setItem(splitKey(image), context);
            }
        } catch (error) {
            /* not remembered */
        }
    };
    // Returns the sides on which the text can be joined again, or an empty text.
    const splitSides = (image, figure) => {
        try {
            const context = sessionStorage.getItem(splitKey(image)) || '';
            const sides = context.split('|')[0];
            return sides && splitContext(figure, sides) === context ? sides : '';
        } catch (error) {
            return '';
        }
    };
    // Remembers in the same way the line an image replaced or the place in the heading it was inserted at.
    const lineKey = (image) => splitKey(image).replace('split', 'line');
    const rememberLine = (image, line) => {
        try {
            sessionStorage.setItem(lineKey(image), JSON.stringify(line || {}));
        } catch (error) {
            /* not remembered */
        }
    };
    const rememberedLine = (image) => {
        try {
            return JSON.parse(sessionStorage.getItem(lineKey(image))) || {};
        } catch (error) {
            return {};
        }
    };
    const insertInText = (element, offset, unit) => {
        const walker = element.ownerDocument.createTreeWalker(element, NodeFilter.SHOW_TEXT);
        let left = offset;
        while (walker.nextNode()) {
            const text = walker.currentNode;
            if (left <= text.length) {
                text.splitText(left).before(unit);
                return;
            }
            left -= text.length;
        }
        element.append(unit);
    };
    const imageMarkup = (url, alt, caption, layout, size) => {
        const src = escapeAttribute(url);
        const description = escapeAttribute(alt.trim());
        if (layout === 'inline') {
            return `<img class="gb-image--inline" src="${src}" alt="${description}">`;
        }
        const note = caption.trim() ? `<figcaption>${escapeText(caption.trim())}</figcaption>` : '';
        return `<figure class="gb-image gb-image--${layout} gb-image--${size}"><img src="${src}" alt="${description}">${note}</figure>`;
    };
    let submitting = false;
    const forms = [...document.querySelectorAll('[data-gb-form]')];
    // A form shown again after a preview or an error holds text that was never saved.
    const original = new Map(
        forms.map((form) => [
            form,
            'gbUnsaved' in form.dataset ? null : new URLSearchParams(new FormData(form)).toString(),
        ]),
    );
    document.querySelectorAll('[data-max]').forEach((field) => {
        const limit = Number(field.dataset.max);
        const counter = document.querySelector(`[data-count-for="${field.id}"]`);
        const update = () => {
            const count = length(field.value);
            const message =
                field.closest('[data-gb-editor]')?.dataset.limitMessage ||
                field.closest('form')?.dataset.limitMessage ||
                'Use no more than %s characters.';
            field.setCustomValidity(count > limit ? message.replace('%s', String(limit)) : '');
            if (counter) {
                counter.textContent = `${count.toLocaleString()} / ${limit.toLocaleString()}`;
                counter.classList.toggle('gb-over-limit', count > limit);
            }
        };
        field.addEventListener('input', update);
        update();
    });
    document.querySelectorAll('[data-gb-editor]').forEach((editor) => {
        const textarea = editor.querySelector('textarea');
        const toolbar = editor.querySelector('.gb-format-tools');
        const form = editor.closest('form');
        const fileInput = editor.querySelector('[data-image-file]');
        const imageTools = editor.querySelector('[data-image-tools]');
        const imageList = editor.querySelector('[data-image-list]');
        const imageListWrap = editor.querySelector('[data-existing-images]');
        const status = editor.querySelector('[data-image-status]');
        const insertStatus = editor.querySelector('[data-image-insert-status]');
        const imageLinkInput = editor.querySelector('[data-image-link]');
        const altInput = editor.querySelector('[data-image-alt]');
        const captionInput = editor.querySelector('[data-image-caption]');
        const layoutInput = editor.querySelector('[data-image-layout]');
        const sizeInput = editor.querySelector('[data-image-size]');
        const sizeLabel = editor.querySelector('[data-image-size-label]');
        const insertImageButton = editor.querySelector('[data-image-insert]');
        let pendingImage = null;
        const styleInput = toolbar.querySelector('[data-style]');
        const htmlSwitch = toolbar.querySelector('[data-html-switch]');
        const linkPanel = editor.querySelector('[data-link-panel]');
        const linkInput = editor.querySelector('[data-link-address]');
        const tablePanel = editor.querySelector('[data-table-panel]');
        const imagePanel = editor.querySelector('[data-image-panel]');
        const area = editor.querySelector('[data-visual]');
        const areaFrame = editor.querySelector('[data-visual-frame]');
        const bodyMessage = editor.querySelector('[data-body-message]');
        let visualMode = false,
            writingFromArea = false;
        const announce = () => textarea.dispatchEvent(new Event('input', { bubbles: true }));
        const visual = window.gjallarblogVisualEditor(
            area,
            textarea,
            () => {
                writingFromArea = true;
                announce();
                writingFromArea = false;
                updateToolbar();
            },
            () => updateToolbar(),
        );
        const updateToolbar = () => {
            const pressed = {
                strong: 'strong,b',
                em: 'em,i',
                u: 'u',
                s: 's,strike',
                code: 'code',
                a: 'a',
                blockquote: 'blockquote',
                ul: 'ul',
                ol: 'ol',
            };
            const inCode = visualMode && visual.closest('pre');
            const heading = visualMode && visual.closest('h2,h3,h4');
            const chosen = visualMode && visual.chosenImage();
            toolbar.querySelectorAll('button[data-format]').forEach((button) => {
                const name = button.dataset.format;
                if (pressed[name]) {
                    let active = visualMode && Boolean(visual.closest(pressed[name]));
                    if (name === 'ul' || name === 'ol') {
                        active = visualMode && visual.closest('ul,ol')?.localName === name;
                    }
                    button.setAttribute('aria-pressed', String(active));
                }
                if (name.startsWith('align-')) {
                    const side = visualMode && visual.alignment();
                    button.setAttribute('aria-pressed', String(name === `align-${side}`));
                    button.disabled = !side;
                } else if (name === 'undo' || name === 'redo') {
                    button.disabled = name === 'undo' ? !visual.canUndo() : !visual.canRedo();
                } else {
                    button.disabled = Boolean(
                        (chosen && !['a', 'table', 'hr'].includes(name)) ||
                        (inCode && name !== 'hr') ||
                        (heading && ['strong', 'ul', 'ol'].includes(name)) ||
                        (visualMode && name === 'code' && !visual.closest('code') && !visual.hasSelection()),
                    );
                }
            });
            const block = visualMode && visual.closest('p,h2,h3,h4,pre');
            styleInput.value = block ? block.localName : 'p';
            styleInput.disabled = Boolean(chosen || (visualMode && !block && visual.closest('li,td,th')));
            imagePanel.hidden = !chosen;
            const table = visualMode && visual.closest('table');
            tablePanel.hidden = !table;
            // Merged cells would end up in the wrong column.
            const merged = Boolean(table && table.querySelector('[colspan],[rowspan]'));
            tablePanel.querySelectorAll('button').forEach((button) => {
                button.disabled = merged;
            });
        };
        const setMode = (useVisual, focus) => {
            const caret = focus && useVisual ? textarea.selectionStart : null;
            const place = focus && !useVisual && visualMode ? visual.insertionPoint().end : null;
            visualMode = useVisual;
            areaFrame.hidden = !useVisual;
            textarea.hidden = useVisual;
            linkPanel.hidden = true;
            htmlSwitch.setAttribute('aria-pressed', String(!useVisual));
            toolbar.querySelectorAll('[data-visual-only]').forEach((button) => {
                button.hidden = !useVisual;
            });
            editor.querySelector('[data-html-only]').hidden = useVisual;
            if (useVisual) {
                visual.open(textarea.value, caret, focus);
            } else if (focus) {
                textarea.focus();
                textarea.setSelectionRange(place, place);
            }
            updateToolbar();
        };
        const insertTags = (tag, address) => {
            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;
            const selected = textarea.value.slice(start, end);
            const row = (cell) => `<tr>${cell.repeat(3)}</tr>`;
            const markup = {
                ul: ['<ul>\n<li>', '</li>\n</ul>'],
                ol: ['<ol>\n<li>', '</li>\n</ol>'],
                pre: ['<pre><code>', '</code></pre>'],
                hr: ['', '\n<hr>\n'],
                a: [`<a href="${escapeAttribute(address || '')}">`, '</a>'],
                table: [
                    '',
                    `\n<table>\n<thead>${row('<th scope="col"></th>')}</thead>\n<tbody>\n${row('<td></td>')}\n${row('<td></td>')}\n</tbody>\n</table>\n`,
                ],
            };
            const [before, after] = markup[tag] || [`<${tag}>`, `</${tag}>`];
            textarea.setRangeText(before + selected + after, start, end, 'preserve');
            textarea.focus();
            textarea.setSelectionRange(start + before.length, start + before.length + selected.length);
            announce();
        };
        const openLinkPanel = () => {
            const link = visualMode && visual.closest('a');
            linkInput.value = link ? link.getAttribute('href') : 'https://';
            linkPanel.querySelector('[data-link-remove]').hidden = !link;
            linkPanel.hidden = false;
            linkInput.focus();
            linkInput.select();
        };
        const closeLinkPanel = () => {
            linkPanel.hidden = true;
            (visualMode ? area : textarea).focus();
        };
        const applyLink = () => {
            const address = linkInput.value.trim();
            // Server sanitation is authoritative; do not generate active URL schemes here.
            const refused = /^[a-z][a-z\d+.-]*:/i.test(address) && !/^(?:https?|mailto):/i.test(address);
            if (!address || address === 'https://' || refused) {
                linkInput.focus();
                return;
            }
            linkPanel.hidden = true;
            if (visualMode) {
                visual.setLink(address);
            } else {
                insertTags('a', address);
            }
        };
        toolbar.hidden = false;
        // Pressing a button must not take the selection away from the text.
        [toolbar, tablePanel, imagePanel].forEach((bar) => {
            bar.addEventListener('mousedown', (event) => {
                if (event.target.closest('button')) {
                    event.preventDefault();
                }
            });
            bar.addEventListener('click', (event) => {
                const button = event.target.closest('button[data-format]');
                if (!button || textarea.readOnly) {
                    return;
                }
                if (button.dataset.format === 'a' && visualMode && visual.chosenImage()) {
                    editChosenImage();
                } else if (button.dataset.format === 'a') {
                    openLinkPanel();
                } else if (visualMode) {
                    visual.run(button.dataset.format);
                    updateToolbar();
                } else {
                    insertTags(button.dataset.format);
                }
            });
        });
        styleInput.addEventListener('change', () => {
            if (visualMode) {
                visual.setStyle(styleInput.value);
                area.focus();
                updateToolbar();
            } else {
                insertTags(styleInput.value);
                styleInput.value = 'p';
            }
        });
        htmlSwitch.addEventListener('click', () => {
            setMode(!visualMode, true);
            // Browsers can block localStorage; the next page then simply opens in the visual editor.
            try {
                localStorage.setItem('gjallarblog-editor', visualMode ? 'visual' : 'html');
            } catch (error) {
                /* not remembered */
            }
        });
        linkPanel.querySelector('[data-link-apply]').addEventListener('click', applyLink);
        linkPanel.querySelector('[data-link-cancel]').addEventListener('click', closeLinkPanel);
        linkPanel.querySelector('[data-link-remove]').addEventListener('click', () => {
            linkPanel.hidden = true;
            visual.removeLink();
        });
        linkInput.addEventListener('keydown', (event) => {
            if (event.key === 'Enter') {
                event.preventDefault();
                applyLink();
            } else if (event.key === 'Escape') {
                closeLinkPanel();
            }
        });
        area.addEventListener('keydown', (event) => {
            if ((event.ctrlKey || event.metaKey) && !event.altKey && event.key.toLowerCase() === 'k') {
                event.preventDefault();
                openLinkPanel();
            }
        });
        document.addEventListener('selectionchange', () => {
            if (visualMode && area.contains(document.getSelection().anchorNode)) {
                updateToolbar();
            }
        });
        // The browser cannot point at a hidden field, so its message is shown below the visual area.
        textarea.addEventListener('invalid', (event) => {
            if (visualMode) {
                event.preventDefault();
                bodyMessage.textContent = textarea.validationMessage;
                bodyMessage.hidden = false;
                area.focus();
            }
        });
        textarea.addEventListener('input', () => {
            bodyMessage.hidden = true;
        });
        const closeImageTools = () => {
            if (pendingImage?.objectUrl) {
                URL.revokeObjectURL(pendingImage.objectUrl);
            }
            pendingImage = null;
            if (imageTools.open) {
                imageTools.close();
            }
            fileInput.value = '';
            const preview = editor.querySelector('[data-image-preview]');
            preview.hidden = true;
            preview.removeAttribute('src');
        };
        const parseBody = () => new DOMParser().parseFromString(textarea.value, 'text/html');
        const entryImages = (body) => [...body.querySelectorAll('img')];
        // An image can have a link of its own; a longer link with an image in it belongs to the text.
        const imageLink = (image) => {
            const link = image.closest('a');
            return link && !link.textContent.trim() && link.querySelectorAll('img').length === 1 ? link : null;
        };
        const layoutOf = (image) => {
            const figure = image.closest('figure');
            const find = (values) => values.find((value) => figure?.classList.contains(`gb-image--${value}`));
            return {
                figure,
                layout: figure ? find(['left', 'center', 'right']) || 'center' : 'inline',
                size: find(['small', 'medium', 'full']) || 'medium',
            };
        };
        // The same spelling as the server uses, so an image change leaves the rest of the entry as it was.
        const toHtml = (body) => body.innerHTML.replace(/<((?:br|hr|img)\b(?:[^>"]|"[^"]*")*)>/g, '<$1 />');
        const removedNote = editor.querySelector('[data-removed-note]');
        const updateRemovedNote = () => {
            const names = visual.unsupported(textarea.value);
            const text = names.length ? removedNote.dataset.message.replace('%s', () => names.join(', ')) : '';
            // Writing the same words again would make a screen reader repeat them.
            if (removedNote.textContent !== text) {
                removedNote.textContent = text;
            }
            removedNote.hidden = !text;
        };
        const updateImageList = () => {
            const images = entryImages(parseBody().body);
            imageList.replaceChildren();
            imageListWrap.hidden = images.length === 0;
            images.forEach((image, index) => {
                const { layout, size } = layoutOf(image);
                const button = document.createElement('button');
                button.type = 'button';
                button.dataset.imageEditIndex = String(index);
                const editLabel = editor.dataset.imageActionLabel || 'Edit image %s';
                const optionText = (select, value) => select.querySelector(`option[value="${value}"]`).textContent;
                const details =
                    layout === 'inline'
                        ? [optionText(layoutInput, layout)]
                        : [optionText(layoutInput, layout), optionText(sizeInput, size)];
                button.textContent = [editLabel.replace('%s', String(index + 1)), ...details].join(' – ');
                imageList.append(button);
            });
        };
        const showImageTools = (imageIndex) => {
            if (pendingImage?.objectUrl) {
                URL.revokeObjectURL(pendingImage.objectUrl);
            }
            pendingImage = { imageIndex };
            const images = entryImages(parseBody().body);
            const image = images[imageIndex];
            if (!image) {
                return closeImageTools();
            }
            const preview = editor.querySelector('[data-image-preview]');
            preview.src = image.getAttribute('src');
            preview.hidden = false;
            const { figure, layout, size } = layoutOf(image);
            altInput.value = image.getAttribute('alt') || '';
            captionInput.value = figure?.querySelector('figcaption')?.textContent || '';
            imageLinkInput.value = imageLink(image)?.getAttribute('href') || '';
            layoutInput.value = layout;
            sizeInput.value = size;
            status.textContent = `${editor.dataset.imageEditMessage || 'Editing image %s.'}`.replace(
                '%s',
                String(imageIndex + 1),
            );
            insertImageButton.textContent = editor.dataset.updateImageLabel || 'Save image layout';
            const inline = layoutInput.value === 'inline';
            sizeLabel.hidden = inline;
            captionInput.disabled = inline;
            if (!imageTools.open) {
                imageTools.showModal();
            }
            altInput.focus();
        };
        const selection = () => ({ start: textarea.selectionStart, end: textarea.selectionEnd });
        const loadPicture = async (file) => {
            const picture = new Image();
            picture.src = URL.createObjectURL(file);
            try {
                await picture.decode();
                return picture;
            } catch (error) {
                return null;
            } finally {
                URL.revokeObjectURL(picture.src);
            }
        };
        // Files the server would refuse are redrawn smaller; all others are uploaded untouched.
        // Returns {file, size} with size only after shrinking, or null when nothing fits the limit.
        const fitForUpload = async (file, byteLimit) => {
            const picture = await loadPicture(file);
            if (!picture) {
                return file.size <= byteLimit ? { file } : null;
            }
            const width = picture.naturalWidth;
            const height = picture.naturalHeight;
            // The same dimension limits as gjallarblog_insert_media() in functions.inc.php.
            const acceptedDimensions = Math.max(width, height) <= 12000 && width * height <= 16000000;
            if (file.size <= byteLimit && acceptedDimensions) {
                return { file };
            }
            insertStatus.textContent = editor.dataset.messageShrinking;
            // WebP keeps transparency and is much smaller than PNG for photos.
            const formats = { 'image/jpeg': ['image/jpeg'], 'image/png': ['image/png', 'image/webp'] }[file.type] || [
                'image/webp',
                'image/png',
            ];
            for (const longestSide of [2560, 2048, 1600, 1200]) {
                const scale = Math.min(1, longestSide / Math.max(width, height));
                const canvas = document.createElement('canvas');
                canvas.width = Math.max(1, Math.round(width * scale));
                canvas.height = Math.max(1, Math.round(height * scale));
                const context = canvas.getContext('2d');
                context.imageSmoothingQuality = 'high';
                context.drawImage(picture, 0, 0, canvas.width, canvas.height);
                for (const format of formats) {
                    const blob = await new Promise((resolve) => canvas.toBlob(resolve, format, 0.9));
                    if (blob && blob.size <= byteLimit) {
                        return { file: blob, size: `${canvas.width} × ${canvas.height}` };
                    }
                }
            }
            return null;
        };
        const setBusy = (busy) => {
            textarea.readOnly = busy;
            area.contentEditable = String(!busy);
        };
        const uploadAndInsert = async (file) => {
            const savedSelection = visualMode ? visual.insertionPoint() : selection();
            const savedContent = visualMode ? savedSelection.html : textarea.value;
            const unchanged = textarea.value;
            const limit = Number(editor.dataset.uploadLimit);
            insertStatus.textContent = editor.dataset.uploadingMessage || 'Uploading and inserting image…';
            setBusy(true);
            try {
                const upload = await fitForUpload(file, limit);
                if (!upload) {
                    throw new Error(
                        editor.dataset.messageTooLarge.replace('%s', String(Math.floor(limit / 104857.6) / 10)),
                    );
                }
                insertStatus.textContent = editor.dataset.uploadingMessage || 'Uploading and inserting image…';
                const data = new FormData();
                data.append('pwg_token', form.querySelector('[name="pwg_token"]').value);
                data.append('upload_image', '1');
                data.append('image', upload.file, file.name || 'pasted-image');
                // Piwigo answers with an HTML page when the session has ended or PHP rejects the request.
                const result = await fetch(form.dataset.uploadUrl, {
                    method: 'POST',
                    body: data,
                    credentials: 'same-origin',
                })
                    .then((response) => response.json())
                    .catch(() => ({ error: editor.dataset.messageBadResponse }));
                if (!result.url) {
                    throw new Error(result.error || editor.dataset.messageBadResponse);
                }
                if (textarea.value !== unchanged) {
                    throw new Error(editor.dataset.messageChanged);
                }
                const markup = imageMarkup(result.url, '', '', 'center', 'medium');
                const inserted = insertBlock(savedContent, savedSelection.start, savedSelection.end, markup);
                if (length(inserted.content) > Number(textarea.dataset.max)) {
                    throw new Error(editor.dataset.messageOverLimit);
                }
                textarea.value = visual.withoutEmptyEnd(inserted.content);
                const image = entryImages(parseBody().body).find((item) => item.getAttribute('src') === result.url);
                const figure = image?.closest('figure');
                if (figure) {
                    rememberLine(image, savedSelection.heading ? { heading: savedSelection.heading } : inserted.line);
                    if (inserted.split) {
                        rememberSplit(image, figure, inserted.split);
                    }
                }
                textarea.setSelectionRange(inserted.cursor, inserted.cursor);
                setBusy(false);
                announce();
                insertStatus.textContent =
                    editor.dataset.imageInsertedMessage ||
                    'Image inserted. Select it under “Images in this entry” to add a caption or change its layout.';
                if (upload.size) {
                    insertStatus.textContent += ` ${editor.dataset.messageShrunk.replace('%s', upload.size)}`;
                }
                if (!visualMode) {
                    textarea.focus();
                }
            } catch (error) {
                insertStatus.textContent = error.message || editor.dataset.messageFailed;
            } finally {
                setBusy(false);
                fileInput.value = '';
            }
        };
        toolbar.addEventListener('click', (event) => {
            if (event.target.closest('[data-image-open]')) {
                fileInput.click();
            }
        });
        fileInput.addEventListener('change', () => {
            const file = fileInput.files?.[0];
            if (file) {
                uploadAndInsert(file);
            }
        });
        const pasteImage = (event) => {
            const imageItem = [...(event.clipboardData?.items || [])].find(
                (item) => item.kind === 'file' && /^image\/(png|jpeg|webp)$/i.test(item.type),
            );
            const file = imageItem?.getAsFile();
            if (!file) {
                return;
            }
            event.preventDefault();
            uploadAndInsert(file);
        };
        // The visual editor handles the rest of a paste, so images are taken out first.
        textarea.addEventListener('paste', pasteImage);
        area.addEventListener('paste', pasteImage, true);
        area.addEventListener('drop', (event) => {
            const file = [...event.dataTransfer.files].find((item) => /^image\/(png|jpeg|webp)$/i.test(item.type));
            if (event.dataTransfer.files.length) {
                event.preventDefault();
            }
            if (file) {
                uploadAndInsert(file);
            }
        });
        const editChosenImage = () => {
            const image = visual.chosenImage();
            if (image && !textarea.readOnly) {
                showImageTools(entryImages(area).indexOf(image));
            }
        };
        area.addEventListener('dblclick', editChosenImage);
        imagePanel.querySelector('[data-image-edit]').addEventListener('click', editChosenImage);
        imagePanel.querySelector('[data-image-delete]').addEventListener('click', () => {
            if (!textarea.readOnly) {
                visual.removeChosen();
            }
        });
        layoutInput.addEventListener('change', () => {
            const inline = layoutInput.value === 'inline';
            sizeLabel.hidden = inline;
            captionInput.disabled = inline;
        });
        editor
            .querySelectorAll('[data-image-cancel]')
            .forEach((button) => button.addEventListener('click', closeImageTools));
        editor.querySelector('[data-image-remove]').addEventListener('click', () => {
            const { body } = parseBody();
            const image = pendingImage && entryImages(body)[pendingImage.imageIndex];
            if (image) {
                (image.closest('figure') || imageLink(image) || image).remove();
                textarea.value = toHtml(body);
                announce();
            }
            closeImageTools();
        });
        imageTools.addEventListener('cancel', (event) => {
            event.preventDefault();
            closeImageTools();
        });
        imageList.addEventListener('click', (event) => {
            const button = event.target.closest('[data-image-edit-index]');
            if (button) {
                showImageTools(Number(button.dataset.imageEditIndex));
            }
        });
        insertImageButton.addEventListener('click', async () => {
            if (!pendingImage) {
                return;
            }
            status.textContent = editor.dataset.updatingMessage || 'Updating image layout…';
            insertImageButton.disabled = true;
            try {
                const doc = parseBody();
                const images = entryImages(doc.body);
                const image = images[pendingImage.imageIndex];
                if (!image) {
                    throw new Error(editor.dataset.messageMissing);
                }
                const address = imageLinkInput.value.trim();
                if (/^[a-z][a-z\d+.-]*:/i.test(address) && !/^(?:https?|mailto):/i.test(address)) {
                    imageLinkInput.focus();
                    status.textContent = '';
                    return;
                }
                image.setAttribute('alt', altInput.value);
                const oldLink = imageLink(image);
                if (oldLink && address) {
                    oldLink.setAttribute('href', address);
                } else if (oldLink) {
                    oldLink.replaceWith(image);
                } else if (address && !image.closest('a')) {
                    const link = doc.createElement('a');
                    link.setAttribute('href', address);
                    image.replaceWith(link);
                    link.append(image);
                }
                // The image moves together with its link.
                const unit = imageLink(image) || image;
                const currentFigure = image.closest('figure');
                if (layoutInput.value === 'inline') {
                    image.className = 'gb-image--inline';
                    const sides = currentFigure ? splitSides(image, currentFigure) : '';
                    const line = currentFigure ? rememberedLine(image) : {};
                    const above = currentFigure?.previousElementSibling;
                    if (line.heading && above?.matches('h2,h3,h4') && above.textContent === line.heading.text) {
                        insertInText(above, line.heading.offset, unit);
                        currentFigure.remove();
                    } else if (sides) {
                        const before = sides.startsWith('before') && currentFigure.previousElementSibling;
                        const after = sides.endsWith('after') && currentFigure.nextElementSibling;
                        // The line breaks that separated the blocks in the HTML go too.
                        [before && currentFigure.previousSibling, after && currentFigure.nextSibling]
                            .filter((node) => node && node.nodeType === Node.TEXT_NODE)
                            .forEach((node) => node.remove());
                        if (before) {
                            before.append(unit, ...(after ? after.childNodes : []));
                            if (after) {
                                after.remove();
                            }
                        } else {
                            after.prepend(unit);
                        }
                        currentFigure.remove();
                    } else if (currentFigure?.parentElement.matches('li,td,th')) {
                        currentFigure.replaceWith(unit);
                    } else if (currentFigure) {
                        const paragraph = doc.createElement('p');
                        currentFigure.replaceWith(paragraph);
                        paragraph.append(unit);
                        if (line.className) {
                            paragraph.className = line.className;
                        }
                    }
                } else {
                    image.removeAttribute('class');
                    const figure = currentFigure || doc.createElement('figure');
                    figure.className = `gb-image gb-image--${layoutInput.value} gb-image--${sizeInput.value}`;
                    if (!currentFigure) {
                        // A figure cannot be inside a paragraph: move the text after the image into a paragraph of its own.
                        const paragraph = image.closest('p');
                        const heading = image.closest('h2,h3,h4');
                        if (heading) {
                            const range = doc.createRange();
                            range.selectNodeContents(heading);
                            range.setEndBefore(unit);
                            const offset = range.toString().length;
                            heading.after(figure);
                            figure.append(unit);
                            rememberLine(image, { heading: { text: heading.textContent, offset } });
                            if (!heading.textContent.trim() && !heading.querySelector('img')) {
                                heading.remove();
                            }
                        } else if (paragraph) {
                            const range = doc.createRange();
                            range.setStartAfter(unit);
                            range.setEndAfter(paragraph.lastChild);
                            const rest = paragraph.cloneNode(false);
                            rest.append(range.extractContents());
                            paragraph.after(figure, rest);
                            figure.append(unit);
                            [paragraph, rest].forEach((part) => {
                                if (!part.textContent.trim() && !part.querySelector('img')) {
                                    part.remove();
                                }
                            });
                            const sides = (paragraph.isConnected ? 'before' : '') + (rest.isConnected ? 'after' : '');
                            rememberLine(image, { className: sides ? '' : paragraph.className });
                            if (sides) {
                                rememberSplit(image, figure, sides);
                            }
                        } else {
                            unit.before(figure);
                            figure.append(unit);
                        }
                    }
                    let caption = figure.querySelector('figcaption');
                    if (captionInput.value.trim()) {
                        if (!caption) {
                            caption = doc.createElement('figcaption');
                            figure.append(caption);
                        }
                        // An unchanged caption keeps its links.
                        if (caption.textContent.trim() !== captionInput.value.trim()) {
                            caption.textContent = captionInput.value.trim();
                        }
                    } else if (caption) {
                        caption.remove();
                    }
                }
                const index = entryImages(doc.body).indexOf(image);
                textarea.value = visual.withoutEmptyEnd(toHtml(doc.body));
                announce();
                closeImageTools();
                if (visualMode) {
                    visual.choose(entryImages(area)[index]);
                }
            } catch (error) {
                status.textContent = error.message || editor.dataset.messageFailed;
            } finally {
                insertImageButton.disabled = false;
            }
        });
        textarea.addEventListener('input', () => {
            updateImageList();
            updateRemovedNote();
            if (visualMode && !writingFromArea) {
                visual.open(textarea.value, textarea.selectionStart);
                updateToolbar();
            }
        });
        updateImageList();
        updateRemovedNote();
        let preferred = null;
        try {
            preferred = localStorage.getItem('gjallarblog-editor');
        } catch (error) {
            /* not remembered */
        }
        // Closed entries are filled in when they are opened, so a long list does not load every image.
        const details = editor.closest('details');
        if (preferred !== 'html') {
            if (!details || details.open) {
                setMode(true, false);
            } else {
                details.addEventListener('toggle', () => setMode(true, false), { once: true });
            }
        } else {
            setMode(false, false);
        }
    });
    forms.forEach((form) =>
        form.addEventListener('submit', () => {
            submitting = true;
        }),
    );
    document.querySelectorAll('[data-confirm]').forEach((form) =>
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm)) {
                event.preventDefault();
            } else {
                // The server deletes nothing without this field.
                if (!form.elements.confirm_delete) {
                    const field = document.createElement('input');
                    field.type = 'hidden';
                    field.name = 'confirm_delete';
                    field.value = '1';
                    form.append(field);
                }
                submitting = true;
            }
        }),
    );
    window.addEventListener('beforeunload', (event) => {
        if (
            !submitting &&
            forms.some((form) => new URLSearchParams(new FormData(form)).toString() !== original.get(form))
        ) {
            event.preventDefault();
            event.returnValue = '';
        }
    });
    const about = document.querySelector('[data-gb-about]');
    if (about) {
        // Closed until opened once; the browser remembers the last choice.
        try {
            about.open = localStorage.getItem('gjallarblog-about') === 'open';
            about.addEventListener('toggle', () => {
                try {
                    localStorage.setItem('gjallarblog-about', about.open ? 'open' : 'closed');
                } catch {}
            });
        } catch {}
    }
    document.body.classList.add('gb-admin-page');
    const preview = document.querySelector('.gb-preview');
    if (preview) {
        preview.focus();
        preview.scrollIntoView({ block: 'start' });
    }
    const errors = document.querySelector('.gb-error-summary');
    if (errors) {
        errors.focus();
    }
})();
