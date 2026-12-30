/*
 * GjallarBlog - Copyright (C) 2024-2026 Rikard Malmborg / CONRAM.IT
 * License: GPL version 2 or later. Authors, credits and contact: see main.inc.php.
 */
/*
 * GjallarBlog: visual editing on top of the HTML text field.
 * The text field stays the only thing that is saved. Opening an entry never writes to it; only an edit does.
 * Undo, the caret and the switch to HTML all use the same idea: the HTML text plus positions in it.
 */
window.gjallarblogVisualEditor = (area, textarea, onChange, onSelect) => {
    'use strict';
    // The same elements and attributes as gjallarblog_sanitize_html() in functions.inc.php, which has the last word.
    const allowed = {
        a: ['href', 'title'],
        img: ['src', 'alt', 'width', 'height', 'title', 'class'],
        figure: ['class'],
        th: ['colspan', 'rowspan', 'scope', 'class'],
        td: ['colspan', 'rowspan', 'class'],
        p: ['class'],
        h2: ['class'],
        h3: ['class'],
        h4: ['class'],
    };
    const plain = 'br,strong,b,em,i,u,s,ul,ol,li,blockquote,pre,code,hr,figcaption,table,caption,thead,tbody,tfoot,tr';
    plain.split(',').forEach((name) => {
        allowed[name] = [];
    });
    const allowedClass = (name) =>
        name === 'img' || name === 'figure' ? /^gb-image(?:--[a-z]+)?$/ : /^gb-text--(?:left|center|right)$/;
    const renamed = { h1: 'h2', h5: 'h4', h6: 'h4', strike: 's', del: 's' };
    const dropped = 'script,style,iframe,object,embed,svg,math,template,noscript,title,meta,link,select,textarea';
    const blockNames = 'p,h2,h3,h4,ul,ol,blockquote,pre,hr,figure,table';
    const textBlocks = 'p,h2,h3,h4,pre';
    const markers = ['\uE000', '\uE001'];
    const isText = (node) => node.nodeType === Node.TEXT_NODE;
    const isBlock = (node) => node.nodeType === Node.ELEMENT_NODE && node.matches(blockNames);
    const isEmpty = (node) => !node.textContent.trim() && !node.querySelector('img,hr,table');
    const emptyParagraph = () => {
        const paragraph = document.createElement('p');
        paragraph.append(document.createElement('br'));
        return paragraph;
    };
    const replacements = new WeakMap();
    const rename = (element, name) => {
        const replacement = element.ownerDocument.createElement(name);
        replacement.append(...element.childNodes);
        if (element.className) {
            replacement.className = element.className;
        }
        element.replaceWith(replacement);
        replacements.set(element, replacement);
        return replacement;
    };
    const unwrap = (element) => element.replaceWith(...element.childNodes);
    const safeAddress = (value) => !/^\s*[a-z][a-z\d+.-]*:/i.test(value) || /^\s*(?:https?|mailto):/i.test(value);

    // A document without a window: nothing in it runs or loads.
    const parse = (html) => {
        const body = document.implementation.createHTMLDocument('').body;
        body.innerHTML = html;
        return body;
    };
    const cleanElement = (element) => {
        let name = element.localName;
        if (renamed[name]) {
            element = rename(element, renamed[name]);
            name = element.localName;
        }
        if (name === 'div') {
            // Browsers make a div for some new lines, and pasted text is full of them.
            if ([...element.querySelectorAll('*')].some(isBlock) || !element.hasChildNodes()) {
                unwrap(element);
                return;
            }
            element = rename(element, 'p');
            name = 'p';
        }
        if (!Object.hasOwn(allowed, name)) {
            unwrap(element);
            return;
        }
        for (const { name: attribute, value } of [...element.attributes]) {
            const keep =
                allowed[name].includes(attribute) && (!['href', 'src'].includes(attribute) || safeAddress(value));
            if (!keep) {
                element.removeAttribute(attribute);
            }
        }
        if (element.hasAttribute('class')) {
            const classes = [...element.classList].filter((value) => allowedClass(name).test(value));
            if (classes.length !== element.classList.length) {
                element.className = classes.join(' ');
            }
            if (!classes.length) {
                element.removeAttribute('class');
            }
        }
        if (name === 'img' && !element.getAttribute('src')) {
            element.remove();
        }
        // Lists, tables and images cannot be inside a paragraph: split it around them.
        if ((name === 'p' || /^h\d$/.test(name)) && [...element.children].some(isBlock)) {
            let part = null;
            const parts = [];
            [...element.childNodes].forEach((node) => {
                if (isBlock(node)) {
                    part = null;
                    parts.push(node);
                    return;
                }
                if (!part) {
                    part = element.cloneNode(false);
                    parts.push(part);
                }
                part.append(node);
            });
            element.replaceWith(...parts.filter((node) => !node.matches('p,h2,h3,h4') || !isEmpty(node)));
        }
        // Pasted lists often put an inner list beside the item it belongs to.
        if ((name === 'ul' || name === 'ol') && element.parentElement?.matches('ul,ol')) {
            const item = element.previousElementSibling;
            if (item?.localName === 'li') {
                item.append(element);
            }
        }
    };
    const clean = (body) => {
        body.querySelectorAll(dropped).forEach((element) => element.remove());
        const comments = document.createTreeWalker(body, NodeFilter.SHOW_COMMENT);
        const found = [];
        while (comments.nextNode()) {
            found.push(comments.currentNode);
        }
        found.forEach((comment) => comment.remove());
        // Innermost first, so an element's children are already clean.
        [...body.querySelectorAll('*')].reverse().forEach(cleanElement);
        return body;
    };

    // Names of the elements and attributes that saving would remove, for a note to the author.
    const unsupported = (html) => {
        const found = new Set();
        parse(html)
            .querySelectorAll('*')
            .forEach((element) => {
                const name = element.localName;
                if (!Object.hasOwn(allowed, name)) {
                    found.add(`<${name}>`);
                    return;
                }
                for (const { name: attribute, value } of element.attributes) {
                    const refused =
                        !allowed[name].includes(attribute) ||
                        (['href', 'src'].includes(attribute) && !safeAddress(value)) ||
                        (attribute === 'class' &&
                            [...element.classList].some((item) => !allowedClass(name).test(item)));
                    if (refused) {
                        found.add(attribute);
                    }
                }
            });
        return [...found];
    };

    let known = new Set(),
        lastRange = null,
        chosen = null;
    const currentRange = () => {
        const selection = document.getSelection();
        if (selection.rangeCount) {
            const range = selection.getRangeAt(0);
            if (area.contains(range.startContainer) && area.contains(range.endContainer)) {
                return range;
            }
        }
        return lastRange && area.contains(lastRange.startContainer) && area.contains(lastRange.endContainer)
            ? lastRange
            : null;
    };
    const select = (range) => {
        const selection = document.getSelection();
        selection.removeAllRanges();
        selection.addRange(range);
        lastRange = range.cloneRange();
    };
    // The part of the entry that is selected, moved or removed together with an image.
    const imageUnit = (image) => image.closest('figure') || image;
    const choose = (image) => {
        area.querySelectorAll('[data-gb-chosen]').forEach((element) => element.removeAttribute('data-gb-chosen'));
        chosen = image;
        if (image) {
            const range = document.createRange();
            range.selectNode(imageUnit(image));
            // The server and the HTML view never see this mark; read() leaves it out.
            imageUnit(image).setAttribute('data-gb-chosen', '');
            area.focus({ preventScroll: true });
            select(range);
        }
        onSelect();
    };
    const caretIn = (node, atEnd = false) => {
        const range = document.createRange();
        range.selectNodeContents(node);
        range.collapse(!atEnd);
        select(range);
    };
    const elementAt = (range) =>
        range && (isText(range.startContainer) ? range.startContainer.parentElement : range.startContainer);
    const closest = (selector) => {
        const element = elementAt(currentRange())?.closest(selector);
        return element && element !== area && area.contains(element) ? element : null;
    };

    // Each block starts from the side of most of its letters, except the text that comes first: that decides for the entry.
    // The same rule as gjallarblog_add_directions() in functions.inc.php. The mark is not saved; clean() removes it.
    const directions = () => {
        const marked = new Map();
        const walker = document.createTreeWalker(area, NodeFilter.SHOW_TEXT);
        let first;
        while (walker.nextNode()) {
            const letters = walker.currentNode.data.match(/\p{L}/gu);
            if (!letters) {
                continue;
            }
            const fromRight = letters.filter((letter) =>
                /[\p{Script=Arabic}\p{Script=Hebrew}\p{Script=Syriac}\p{Script=Thaana}\p{Script=Nko}]/u.test(letter),
            );
            const parent = walker.currentNode.parentElement;
            const inside = (selector) => {
                const element = parent.closest(selector);
                return element && element !== area && area.contains(element) ? element : null;
            };
            let block = null;
            if (!inside('table,pre')) {
                block = inside('blockquote') || inside('li') || inside('p,h2,h3,h4,figcaption');
                while (block?.localName === 'blockquote' && area.contains(block.parentElement.closest('blockquote'))) {
                    block = block.parentElement.closest('blockquote');
                }
            }
            first ??= block || area;
            if (block && block !== first) {
                marked.set(block, (marked.get(block) || 0) + 2 * fromRight.length - letters.length);
            }
        }
        area.querySelectorAll('[dir]').forEach((element) => marked.has(element) || element.removeAttribute('dir'));
        marked.forEach((balance, element) => {
            const direction = balance > 0 ? 'rtl' : 'ltr';
            if (element.dir !== direction) {
                element.dir = direction;
            }
        });
    };

    // Returns the HTML of the visual area and where the selection lies in that text.
    const read = () => {
        const copy = document.implementation.createHTMLDocument('').importNode(area, true);
        const range = currentRange();
        const nodes = [...area.childNodes];
        const copies = [...copy.childNodes];
        if (range) {
            const place = (container, offset, marker) => {
                const path = [];
                for (let node = container; node !== area; node = node.parentNode) {
                    path.unshift([...node.parentNode.childNodes].indexOf(node));
                }
                const target = path.reduce((node, index) => node.childNodes[index], copy);
                if (isText(target)) {
                    target.insertData(offset, marker);
                } else {
                    target.insertBefore(target.ownerDocument.createTextNode(marker), target.childNodes[offset] || null);
                }
            };
            place(range.endContainer, range.endOffset, markers[1]);
            place(range.startContainer, range.startOffset, markers[0]);
        }
        // New blocks start on a line of their own in the HTML; the rest keeps the line breaks it had.
        nodes.forEach((node, index) => {
            const next = nodes[index + 1];
            if (next && isBlock(node) && isBlock(next) && !(known.has(node) && known.has(next))) {
                copies[index].after('\n');
            }
        });
        // The server stores <br /> and <img … />, so unchanged parts of a saved entry stay letter for letter the same.
        let html = clean(copy).innerHTML.replace(/<((?:br|hr|img)\b(?:[^>"]|"[^"]*")*)>/g, '<$1 />');
        const start = html.indexOf(markers[0]);
        html = html.replace(markers[0], '');
        const end = html.indexOf(markers[1]);
        html = html.replace(markers[1], '');
        return { html, start: start < 0 ? null : start, end: end < 0 ? null : end };
    };
    // A position inside a tag or an entity moves to just after it.
    const outsideTag = (html, position) => {
        const before = html.slice(0, position);
        const tag = before.lastIndexOf('<') > before.lastIndexOf('>');
        const entity = /&[a-z\d#]*$/i.test(before) && /^[a-z\d#]*;/i.test(html.slice(position));
        if (!tag && !entity) {
            return position;
        }
        const close = html.indexOf(tag ? '>' : ';', position);
        return close < 0 ? html.length : close + 1;
    };
    const show = ({ html, start = null, end = start }, focus = true) => {
        let source = html;
        if (start !== null) {
            const to = outsideTag(html, Math.max(start, end));
            const from = outsideTag(html, start);
            source = html.slice(0, from) + markers[0] + html.slice(from, to) + markers[1] + html.slice(to);
        }
        area.replaceChildren(...clean(parse(source)).childNodes);
        area.querySelectorAll('figure').forEach((figure) => {
            figure.contentEditable = 'false';
        });
        lastRange = null;
        chosen = null;
        const points = [];
        const walker = document.createTreeWalker(area, NodeFilter.SHOW_TEXT);
        const texts = [];
        while (walker.nextNode()) {
            texts.push(walker.currentNode);
        }
        markers.forEach((marker) => {
            const node = texts.find((text) => text.data.includes(marker));
            if (!node) {
                return;
            }
            const offset = node.data.indexOf(marker);
            node.deleteData(offset, 1);
            if (points[0]?.node === node && points[0].offset > offset) {
                points[0].offset -= 1;
            }
            points.push({ node, offset });
        });
        if (!area.hasChildNodes() || (area.textContent === '' && !area.children.length)) {
            area.replaceChildren(emptyParagraph());
            points.length = 0;
            if (start !== null) {
                points.push({ node: area.firstChild, offset: 0 });
            }
        }
        directions();
        // An empty text node at the top level means the position was between two blocks.
        const loose = points[0]?.node;
        if (loose && isText(loose) && !loose.previousElementSibling && loose.nextElementSibling?.matches('figure,hr')) {
            points.length = 0;
        } else if (loose && isText(loose) && loose.parentNode === area && !loose.data.trim()) {
            let next = loose.nextElementSibling;
            if (!next || next.matches('figure,hr')) {
                next = emptyParagraph();
                loose.after(next);
            } else {
                next = next.querySelector('p,h2,h3,h4,li,td,th,code') || next;
            }
            points.splice(0, 2, { node: next, offset: 0 });
        }
        const range = document.createRange();
        if (points.length) {
            const [from, to = from] = points;
            range.setStart(from.node, from.offset);
            range.setEnd(to.node, to.offset);
        }
        // Empty text nodes left by the markers confuse the browser's own editing; the range follows their removal.
        texts.filter((text) => !text.length).forEach((text) => text.remove());
        known = new Set(area.childNodes);
        if (!points.length) {
            return;
        }
        select(range);
        if (focus) {
            area.focus({ preventScroll: true });
            select(range);
        }
    };

    // Undo keeps its own list, because changes made by the toolbar are unknown to the browser's undo.
    let states = [],
        position = -1,
        lastTyped = 0;
    const withoutEmptyEnd = (html) => html.replace(/(?:\s*<p>(?:<br \/>|&nbsp;|\s)*<\/p>)+\s*$/, '');
    const publish = (state) => {
        textarea.value = withoutEmptyEnd(state.html);
        onChange();
    };
    const record = (typing = false) => {
        directions();
        const state = read();
        const joins = typing && position > 0 && position === states.length - 1 && Date.now() - lastTyped < 800;
        lastTyped = typing ? Date.now() : 0;
        if (joins) {
            states[position] = state;
        } else {
            states = states.slice(Math.max(0, position - 99), position + 1);
            states.push(state);
            position = states.length - 1;
        }
        publish(state);
        return state;
    };
    const step = (direction) => {
        if (!states[position + direction]) {
            return;
        }
        position += direction;
        lastTyped = 0;
        show(states[position]);
        publish(states[position]);
    };
    const tidy = () => show(record());

    const execute = (command, value = null) => {
        document.execCommand('defaultParagraphSeparator', false, 'p');
        document.execCommand('styleWithCSS', false, 'false');
        document.execCommand(command, false, value);
    };
    // Text that lies directly in the area, a quotation or a cell gets a paragraph when a block is needed.
    const wrapLoose = (parent) => {
        let paragraph = null;
        [...parent.childNodes].forEach((node) => {
            if (isBlock(node) || (isText(node) && !node.data.trim() && !paragraph)) {
                paragraph = null;
                return;
            }
            if (!paragraph) {
                paragraph = document.createElement('p');
                node.before(paragraph);
            }
            paragraph.append(node);
        });
    };
    const selected = (selector) => {
        const range = currentRange();
        return range ? [...area.querySelectorAll(selector)].filter((element) => range.intersectsNode(element)) : [];
    };
    const keepingSelection = (change) => {
        const range = currentRange();
        const kept = range && {
            start: [range.startContainer, range.startOffset],
            end: [range.endContainer, range.endOffset],
        };
        change();
        [kept?.start, kept?.end].forEach((point) => {
            while (point && replacements.has(point[0])) {
                point[0] = replacements.get(point[0]);
            }
        });
        if (kept && area.contains(kept.start[0]) && area.contains(kept.end[0])) {
            const again = document.createRange();
            again.setStart(...kept.start);
            again.setEnd(...kept.end);
            select(again);
        }
    };
    const setStyle = (name) => {
        if (elementAt(currentRange()) === area || !closest(`${blockNames},li,td,th`)) {
            keepingSelection(() => wrapLoose(area));
        }
        const blocks = selected(textBlocks).filter((block) => !block.closest('figure'));
        if (!blocks.length) {
            return;
        }
        if (name === 'pre') {
            const lines = blocks.map((block) => {
                block.querySelectorAll('br').forEach((line) => line.replaceWith('\n'));
                return block.textContent;
            });
            const code = document.createElement('code');
            code.textContent = lines.join('\n') || '\n';
            const pre = document.createElement('pre');
            pre.append(code);
            blocks[0].before(pre);
            blocks.forEach((block) => block.remove());
            caretIn(code, lines.join('') !== '');
        } else {
            keepingSelection(() =>
                blocks.forEach((block) => {
                    if (block.localName !== 'pre') {
                        rename(block, name);
                        return;
                    }
                    const replacement = document.createElement(name);
                    block.textContent
                        .replace(/\n$/, '')
                        .split('\n')
                        .forEach((line, index) =>
                            replacement.append(...(index ? [document.createElement('br')] : []), line),
                        );
                    block.replaceWith(replacement);
                    caretIn(replacement, true);
                }),
            );
        }
        tidy();
    };
    const alignable = 'p,h2,h3,h4,td,th';
    const align = (side) => {
        if (elementAt(currentRange()) === area || !closest(`${blockNames},li,td,th`)) {
            keepingSelection(() => wrapLoose(area));
        }
        selected(alignable)
            .filter((block) => !block.closest('figure') && !block.querySelector('p,h2,h3,h4'))
            .forEach((block) => {
                block.classList.remove('gb-text--left', 'gb-text--center', 'gb-text--right');
                const usual = getComputedStyle(block).direction === 'rtl' ? 'right' : 'left';
                // The usual side needs no class, except in heading cells, which some themes centre.
                if (side !== usual || block.localName === 'th') {
                    block.classList.add(`gb-text--${side}`);
                }
                if (!block.className) {
                    block.removeAttribute('class');
                }
            });
        tidy();
    };
    const alignment = () => {
        const block = closest(alignable);
        if (!block || block.closest('figure')) {
            return null;
        }
        const { direction, textAlign } = getComputedStyle(block);
        if (/center/.test(textAlign)) {
            return 'center';
        }
        const right = /right/.test(textAlign) || textAlign === (direction === 'rtl' ? 'start' : 'end');
        return right ? 'right' : 'left';
    };
    const toggleQuote = () => {
        const quote = closest('blockquote');
        keepingSelection(() => {
            if (quote) {
                wrapLoose(quote);
                unwrap(quote);
                return;
            }
            wrapLoose(area);
            const range = currentRange();
            const blocks = [...area.children].filter((block) => range?.intersectsNode(block));
            if (blocks.length) {
                const wrapper = document.createElement('blockquote');
                blocks[0].before(wrapper);
                wrapper.append(...blocks);
            }
        });
        tidy();
    };
    const toggleCode = () => {
        const code = closest('code');
        const range = currentRange();
        if (code) {
            keepingSelection(() => unwrap(code));
        } else if (range && !range.collapsed && !range.cloneContents().querySelector(`img,li,td,th,${blockNames}`)) {
            const wrapper = document.createElement('code');
            wrapper.textContent = range.toString().replace(/\s*\n\s*/g, ' ');
            range.deleteContents();
            range.insertNode(wrapper);
            // Without something after it, everything typed next would also become code.
            if (!wrapper.nextSibling?.textContent) {
                wrapper.after('\u00a0');
            }
            const after = document.createRange();
            after.setStart(wrapper.nextSibling, wrapper.nextSibling.length ? 1 : 0);
            select(after);
        }
        tidy();
    };
    const insert = (nodes) => {
        if (!currentRange()) {
            caretIn(area.lastElementChild || area, true);
        }
        if (!currentRange().collapsed) {
            execute('delete');
        }
        const range = currentRange();
        const last = nodes.at(-1);
        if (!last) {
            return;
        }
        const block = closest('p,h2,h3,h4');
        if (!nodes.some(isBlock) || !block) {
            const fragment = document.createDocumentFragment();
            fragment.append(...nodes);
            range.insertNode(fragment);
        } else {
            // Blocks go between the text before and after the caret.
            const rest = document.createRange();
            rest.selectNodeContents(block);
            rest.setStart(range.endContainer, range.endOffset);
            const tail = block.cloneNode(false);
            tail.append(rest.extractContents());
            block.after(...nodes, tail);
            [block, tail].filter(isEmpty).forEach((part) => part.remove());
        }
        const after = document.createRange();
        if (isBlock(last) && !last.matches('hr,figure')) {
            after.selectNodeContents(
                last.matches('p,h2,h3,h4') ? last : [...last.querySelectorAll('li,td,th,p,code')].at(-1) || last,
            );
        } else {
            after.selectNode(last);
        }
        after.collapse(false);
        select(after);
    };
    const toggleList = (name) => {
        const items = selected('li').filter(
            (item, index, all) => !all.some((other) => other !== item && item.contains(other)),
        );
        if (items.length) {
            const lists = [...new Set(items.map((item) => item.parentElement))];
            if (lists.some((list) => list.localName !== name)) {
                keepingSelection(() => lists.forEach((list) => rename(list, name)));
                return;
            }
            keepingSelection(() =>
                items.forEach((item) => {
                    const list = item.parentElement;
                    const outer = list.parentElement.closest('li');
                    const following = [...list.children].slice([...list.children].indexOf(item) + 1);
                    if (following.length) {
                        const rest = list.cloneNode(false);
                        rest.append(...following);
                        list.after(rest);
                    }
                    if (outer && area.contains(outer)) {
                        const rest = list.nextElementSibling;
                        outer.after(item);
                        if (rest?.localName === name) {
                            item.append(rest);
                        }
                    } else {
                        const inner = [...item.children].filter((child) => child.matches('ul,ol'));
                        list.after(item, ...inner);
                        if (item.querySelector('p')) {
                            wrapLoose(item);
                            unwrap(item);
                        } else {
                            rename(item, 'p');
                        }
                    }
                    if (!list.children.length) {
                        list.remove();
                    }
                }),
            );
            return;
        }
        const cell = closest('td,th');
        if (cell || !closest(blockNames)) {
            keepingSelection(() => wrapLoose(cell || area));
        }
        const blocks = selected('p,h2,h3,h4');
        if (blocks.length) {
            keepingSelection(() => {
                const list = document.createElement(name);
                blocks[0].before(list);
                list.append(...blocks);
                blocks.forEach((block) => rename(block, 'li'));
            });
        }
    };
    const insertAfterBlock = (element) => {
        const block = topBlock();
        if (block) {
            block.after(element);
            if (block.localName === 'p' && isEmpty(block)) {
                block.remove();
            }
        } else {
            area.append(element);
        }
        if (!element.nextElementSibling) {
            element.after(emptyParagraph());
        }
    };
    const topBlock = () => {
        const range = currentRange();
        let element = range?.startContainer;
        if (element === area) {
            return area.childNodes[range.startOffset] || area.lastChild;
        }
        while (element && element !== area && element.parentNode !== area) {
            element = element.parentNode;
        }
        return element;
    };
    const removeChosen = () => {
        if (!chosen) {
            return;
        }
        const unit = imageUnit(chosen);
        const link = unit.closest('a');
        const range = document.createRange();
        range.setStartBefore(unit);
        range.collapse(true);
        select(range);
        unit.remove();
        if (link && !link.textContent && !link.querySelector('img')) {
            link.remove();
        }
        tidy();
    };
    const insertTable = () => {
        const row = (cell) => `<tr>${cell.repeat(3)}</tr>`;
        const table = parse(
            `<table><thead>${row('<th scope="col"><br></th>')}</thead><tbody>${row('<td><br></td>').repeat(2)}</tbody></table>`,
        ).firstChild;
        insertAfterBlock(document.adoptNode(table));
        caretIn(table.querySelector('th'));
        tidy();
    };
    const changeTable = (action) => {
        const cell = closest('td,th');
        const table = cell?.closest('table');
        if (!table) {
            return;
        }
        const row = cell.parentElement;
        const column = cell.cellIndex;
        const blank = (name) => {
            const created = document.createElement(name);
            created.append(document.createElement('br'));
            return created;
        };
        if (action === 'row-add') {
            const added = document.createElement('tr');
            added.append(...[...row.cells].map(() => blank('td')));
            if (row.closest('thead')) {
                (table.tBodies[0] || table.createTBody()).prepend(added);
            } else {
                row.after(added);
            }
            caretIn(added.cells[column]);
        } else if (action === 'row-delete') {
            row.remove();
        } else {
            [...table.rows].forEach((line) => {
                const neighbour = line.cells[column];
                if (action === 'column-add') {
                    const added = blank(neighbour.localName);
                    if (neighbour.scope) {
                        added.scope = neighbour.scope;
                    }
                    neighbour.after(added);
                } else {
                    neighbour.remove();
                }
            });
        }
        table.querySelectorAll('thead,tbody,tfoot').forEach((part) => part.rows.length || part.remove());
        if (![...table.rows].some((line) => line.cells.length)) {
            const paragraph = emptyParagraph();
            table.replaceWith(paragraph);
            caretIn(paragraph);
        } else if (!cell.isConnected) {
            caretIn(table.querySelector('td,th'));
        }
        tidy();
    };
    const setLink = (address) => {
        const link = closest('a');
        if (!safeAddress(address)) {
            return;
        }
        if (link) {
            link.setAttribute('href', address);
        } else if (currentRange() && !currentRange().collapsed) {
            select(currentRange());
            execute('createLink', address);
        } else {
            const created = document.createElement('a');
            created.setAttribute('href', address);
            created.textContent = address;
            insert([created]);
        }
        tidy();
    };
    const removeLink = () => {
        const link = closest('a');
        if (link) {
            keepingSelection(() => unwrap(link));
            tidy();
        }
    };
    const run = (command) => {
        const range = currentRange();
        area.focus({ preventScroll: true });
        if (range) {
            select(range);
        } else {
            caretIn(area.lastElementChild || area, true);
        }
        const simple = {
            strong: 'bold',
            em: 'italic',
            u: 'underline',
            s: 'strikeThrough',
            clear: 'removeFormat',
        };
        if (simple[command]) {
            const range = currentRange();
            execute(simple[command]);
            // With nothing selected the browser only remembers the format for the next letter.
            if (!range?.collapsed) {
                tidy();
            }
        } else if (command === 'ul' || command === 'ol') {
            toggleList(command);
            tidy();
        } else if (command === 'undo' || command === 'redo') {
            step(command === 'undo' ? -1 : 1);
        } else if (command.startsWith('align-')) {
            align(command.slice(6));
        } else if (command === 'blockquote') {
            toggleQuote();
        } else if (command === 'code') {
            toggleCode();
        } else if (command === 'table') {
            insertTable();
        } else if (command === 'hr') {
            const line = document.createElement('hr');
            insertAfterBlock(line);
            caretIn(line.nextElementSibling);
            tidy();
        } else {
            changeTable(command);
        }
    };

    // Moves the caret out of a table, code block, quotation or image that begins or ends the entry.
    const leaveEdge = (down) => {
        const block = topBlock();
        const outer = down ? area.lastElementChild : area.firstElementChild;
        if (!block || block !== outer || !block.matches?.('table,pre,blockquote,figure')) {
            return false;
        }
        const row = closest('tr');
        const rows = row && [...row.closest('table').rows];
        if (row && row !== rows[down ? rows.length - 1 : 0]) {
            return false;
        }
        const text = block.localName === 'pre' && currentRange();
        if (text) {
            const rest = document.createRange();
            rest.selectNodeContents(block);
            if (down) {
                rest.setStart(text.endContainer, text.endOffset);
            } else {
                rest.setEnd(text.startContainer, text.startOffset);
            }
            if (rest.toString().replace(/\n$/, '').includes('\n')) {
                return false;
            }
        }
        const paragraph = emptyParagraph();
        block[down ? 'after' : 'before'](paragraph);
        caretIn(paragraph);
        return true;
    };
    const atEnd = (element) => {
        const range = currentRange();
        const rest = document.createRange();
        rest.selectNodeContents(element);
        rest.setStart(range.endContainer, range.endOffset);
        return !rest.toString() && !rest.cloneContents().querySelector('img');
    };
    const enterInCode = (pre) => {
        const range = currentRange();
        range.deleteContents();
        const rest = document.createRange();
        rest.selectNodeContents(pre);
        rest.setStart(range.endContainer, range.endOffset);
        const after = rest.toString();
        rest.selectNodeContents(pre);
        rest.setEnd(range.startContainer, range.startOffset);
        const before = rest.toString();
        if (/\n\n$/.test(before) && /^\n?$/.test(after)) {
            (pre.querySelector('code') || pre).textContent = before.replace(/\n+$/, '');
            const paragraph = emptyParagraph();
            pre.after(paragraph);
            caretIn(paragraph);
            return;
        }
        // The last line break of a code block is invisible, so the end needs one more.
        const lines = document.createTextNode(after === '' ? '\n\n' : '\n');
        range.insertNode(lines);
        range.setStart(lines, 1);
        range.collapse(true);
        select(range);
    };
    area.addEventListener('keydown', (event) => {
        if (event.isComposing) {
            return;
        }
        const key = event.key.toLowerCase();
        if (chosen && !event.ctrlKey && !event.metaKey && !event.altKey) {
            // Typing would otherwise replace the selected image.
            if (event.key === 'Delete' || event.key === 'Backspace') {
                event.preventDefault();
                removeChosen();
                return;
            }
            if (event.key === 'Enter') {
                event.preventDefault();
                const block = topBlock();
                const paragraph = emptyParagraph();
                block.after(paragraph);
                choose(null);
                caretIn(paragraph);
                record();
                return;
            }
            if (event.key.length === 1) {
                event.preventDefault();
                return;
            }
        }
        if ((event.ctrlKey || event.metaKey) && !event.altKey && (key === 'z' || key === 'y')) {
            event.preventDefault();
            step(key === 'y' || event.shiftKey ? 1 : -1);
            return;
        }
        if (event.key === 'Enter') {
            const pre = closest('pre');
            const paragraph = closest('blockquote > p');
            const heading = closest('h2,h3,h4');
            if (pre) {
                event.preventDefault();
                enterInCode(pre);
                record(true);
            } else if (heading && !event.shiftKey && currentRange().collapsed && atEnd(heading)) {
                // Chromium sometimes adds two paragraphs after a heading.
                event.preventDefault();
                const next = emptyParagraph();
                heading.after(next);
                caretIn(next);
                record();
            } else if (paragraph && !event.shiftKey && isEmpty(paragraph) && !paragraph.nextElementSibling) {
                event.preventDefault();
                const quote = paragraph.parentElement;
                quote.after(paragraph);
                if (isEmpty(quote)) {
                    quote.remove();
                }
                caretIn(paragraph);
                record();
            }
        } else if (event.key === 'Tab') {
            const cell = closest('td,th');
            if (cell) {
                const cells = [...cell.closest('table').querySelectorAll('td,th')];
                const next = cells[cells.indexOf(cell) + (event.shiftKey ? -1 : 1)];
                if (next) {
                    event.preventDefault();
                    caretIn(next);
                }
            }
        } else if ((event.key === 'ArrowDown' || event.key === 'ArrowUp') && !event.shiftKey) {
            if (leaveEdge(event.key === 'ArrowDown')) {
                event.preventDefault();
            }
        }
    });
    area.addEventListener('mousedown', (event) => {
        // A click below the last block starts a new paragraph when that block cannot be continued.
        const last = area.lastElementChild;
        if (
            event.target === area &&
            last?.matches('table,pre,blockquote,figure,hr') &&
            event.clientY > last.getBoundingClientRect().bottom
        ) {
            event.preventDefault();
            const paragraph = emptyParagraph();
            last.after(paragraph);
            area.focus({ preventScroll: true });
            caretIn(paragraph);
        }
    });
    // Links and images are there to be edited: a click selects an image and never opens an address.
    ['click', 'auxclick'].forEach((type) =>
        area.addEventListener(type, (event) => {
            if (event.target.closest('a')) {
                event.preventDefault();
            }
            const image = event.target.closest('img') || event.target.closest('figure')?.querySelector('img');
            if (type === 'click' && image && area.isContentEditable) {
                choose(image);
            }
        }),
    );
    area.addEventListener('dragstart', (event) => {
        if (event.target.nodeType === Node.ELEMENT_NODE && event.target.closest('img,a,figure')) {
            event.preventDefault();
        }
    });
    area.addEventListener('beforeinput', (event) => {
        if (event.inputType === 'historyUndo' || event.inputType === 'historyRedo') {
            event.preventDefault();
            step(event.inputType === 'historyUndo' ? -1 : 1);
        }
    });
    area.addEventListener('focus', () => {
        document.execCommand('defaultParagraphSeparator', false, 'p');
        document.execCommand('styleWithCSS', false, 'false');
    });
    area.addEventListener('input', (event) => {
        if (event.isComposing) {
            return;
        }
        // An emptied area gets its paragraph back; browsers leave nothing or a bare line break.
        if (!area.querySelector(blockNames) && isEmpty(area)) {
            area.replaceChildren(emptyParagraph());
            caretIn(area.firstChild);
        }
        if (event.inputType === 'insertFromDrop') {
            tidy();
            return;
        }
        record(/^(?:insertText|insertCompositionText|deleteContent)/.test(event.inputType));
    });
    area.addEventListener('compositionend', () => record(true));
    area.addEventListener('paste', (event) => {
        if (event.defaultPrevented) {
            return;
        }
        event.preventDefault();
        const text = event.clipboardData.getData('text/plain').replace(/\r\n?/g, '\n');
        const html = event.clipboardData.getData('text/html');
        if (closest('pre')) {
            const range = currentRange();
            range.deleteContents();
            const node = document.createTextNode(text);
            range.insertNode(node);
            range.collapse(false);
            select(range);
            tidy();
            return;
        }
        const body = html ? clean(parse(html.replace(/<!--(?:Start|End)Fragment-->/g, ''))) : parse('');
        if (!html) {
            const parts = text.split(/\n{2,}/);
            parts.forEach((part) => {
                const target = parts.length > 1 ? body.appendChild(body.ownerDocument.createElement('p')) : body;
                part.split('\n').forEach((line, index) =>
                    target.append(...(index ? [body.ownerDocument.createElement('br')] : []), line),
                );
            });
        }
        // Web pages and word processors put line breaks and spaces between their elements.
        if ([...body.children].some(isBlock)) {
            wrapLoose(body);
            [...body.childNodes].forEach((node) => isBlock(node) || node.remove());
        }
        if (body.children.length === 1 && body.firstElementChild.localName === 'p') {
            unwrap(body.firstElementChild);
        }
        insert([...body.childNodes].map((node) => document.adoptNode(node)));
        tidy();
    });
    document.addEventListener('selectionchange', () => {
        const selection = document.getSelection();
        if (selection.rangeCount && area.contains(selection.anchorNode) && area.contains(selection.focusNode)) {
            lastRange = selection.getRangeAt(0).cloneRange();
            if (chosen && selection.isCollapsed) {
                choose(null);
            }
        }
    });

    return {
        // Shows HTML that did not come from the visual area; later ones can be undone, the first cannot.
        open(html, start = null, focus = false) {
            show({ html, start }, focus);
            states = states.slice(0, position + 1);
            states.push({ html, start, end: start });
            position = states.length - 1;
            lastTyped = 0;
        },
        run,
        setStyle,
        setLink,
        removeLink,
        closest,
        alignment,
        unsupported,
        withoutEmptyEnd,
        hasSelection: () => Boolean(currentRange() && !currentRange().collapsed),
        canUndo: () => position > 0,
        canRedo: () => position < states.length - 1,
        // Where an image goes in the HTML text. A heading or code block is not split but followed by the image.
        insertionPoint() {
            const block = closest('h2,h3,h4,pre,table');
            let heading = null;
            if (block) {
                const range = document.createRange();
                if (block.matches('h2,h3,h4')) {
                    const current = currentRange();
                    range.selectNodeContents(block);
                    range.setEnd(current.endContainer, current.endOffset);
                    heading = { text: block.textContent, offset: range.toString().length };
                }
                range.setStartAfter(block);
                select(range);
            }
            const { html, end } = read();
            return { html, start: end ?? html.length, end: end ?? html.length, heading };
        },
        chosenImage: () => chosen,
        choose,
        removeChosen,
        focus: () => area.focus(),
    };
};
