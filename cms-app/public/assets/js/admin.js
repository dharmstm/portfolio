document.addEventListener('DOMContentLoaded', () => {
    const passwordToggle = document.querySelector('[data-toggle-password]');
    if (passwordToggle) {
        passwordToggle.addEventListener('click', () => {
            const password = document.querySelector('#password');
            if (!password) return;
            const visible = password.type === 'text';
            password.type = visible ? 'password' : 'text';
            passwordToggle.textContent = visible ? 'Show' : 'Hide';
        });
    }

    const form = document.querySelector('#articleForm');
    if (!form) return;
    const markdown = document.querySelector('#markdownSource');
    const visual = document.querySelector('#visualSource');
    const format = document.querySelector('#bodyFormat');
    const visualValue = document.querySelector('#bodyVisual');
    const preview = document.querySelector('#articlePreview');
    const state = document.querySelector('#saveState');
    const idField = form.querySelector('[name="id"]');
    const csrf = form.querySelector('[name="_csrf"]').value;
    let activeMode = 'markdown';
    let dirty = false;
    let saving = false;
    let saveTimer;

    const getBody = () => activeMode === 'visual' ? visual.innerHTML : markdown.value;
    const setState = (message, isError) => {
        state.textContent = message;
        state.classList.toggle('notice-error', Boolean(isError));
    };

    const requestJson = async (url, values) => {
        const body = new URLSearchParams({_csrf: csrf, ...values});
        const response = await fetch(url, {method: 'POST', credentials: 'same-origin', headers: {'Content-Type': 'application/x-www-form-urlencoded'}, body});
        const result = await response.json();
        if (!response.ok) throw new Error(result.error || 'The request failed.');
        return result;
    };

    const setMode = async (mode) => {
        if (mode === activeMode) return;
        try {
            if (mode === 'visual') {
                const result = await requestJson('/admin/editor/render', {body_markdown: markdown.value});
                visual.innerHTML = result.html;
                markdown.hidden = true;
                visual.hidden = false;
            } else {
                const result = await requestJson('/admin/editor/convert', {body_html: visual.innerHTML});
                markdown.value = result.markdown;
                visual.hidden = true;
                markdown.hidden = false;
            }
            activeMode = mode;
            format.value = mode;
            document.querySelectorAll('[data-editor-mode]').forEach(button => {
                const selected = button.dataset.editorMode === mode;
                button.classList.toggle('is-active', selected);
                button.setAttribute('aria-pressed', String(selected));
            });
            markDirty();
        } catch (error) {
            setState(error.message, true);
        }
    };

    const signature = () => JSON.stringify({
        title: form.querySelector('[name="title"]').value,
        excerpt: form.querySelector('[name="excerpt"]').value,
        status: form.querySelector('[name="status"]').value,
        format: activeMode,
        body: getBody()
    });

    async function saveDraft() {
        if (!dirty || saving) return;
        const current = signature();
        const title = form.querySelector('[name="title"]').value.trim();
        if (!title && !getBody().trim()) {
            dirty = false;
            return;
        }
        saving = true;
        setState('Saving private draft…', false);
        try {
            const result = await requestJson('/admin/posts/autosave', {
                id: idField.value,
                title,
                excerpt: form.querySelector('[name="excerpt"]').value,
                body_format: activeMode,
                body_markdown: markdown.value,
                body_visual: activeMode === 'visual' ? visual.innerHTML : ''
            });
            if (result.id) idField.value = String(result.id);
            dirty = signature() !== current;
            setState('Draft saved automatically.', false);
        } catch (error) {
            setState(`Autosave failed: ${error.message}`, true);
        } finally {
            saving = false;
        }
    }

    function markDirty() {
        dirty = true;
        setState('Unsaved changes — draft will save automatically.', false);
        window.clearTimeout(saveTimer);
        saveTimer = window.setTimeout(saveDraft, 1800);
    }

    document.querySelectorAll('[data-editor-mode]').forEach(button => {
        button.addEventListener('click', () => setMode(button.dataset.editorMode));
    });

    document.querySelectorAll('[data-command]').forEach(button => {
        button.addEventListener('click', () => {
            visual.focus();
            const command = button.dataset.command;
            const value = command === 'formatBlock' ? `<${button.dataset.value}>` : null;
            document.execCommand(command, false, value);
            visual.dispatchEvent(new Event('input', {bubbles: true}));
        });
    });

    document.querySelector('[data-insert-code]')?.addEventListener('click', () => {
        visual.focus();
        document.execCommand('formatBlock', false, '<pre>');
        visual.dispatchEvent(new Event('input', {bubbles: true}));
    });

    visual.addEventListener('paste', event => {
        event.preventDefault();
        const text = event.clipboardData?.getData('text/plain') || '';
        document.execCommand('insertText', false, text);
    });

    markdown.addEventListener('input', markDirty);
    visual.addEventListener('input', markDirty);
    form.querySelectorAll('input:not([type="hidden"]), textarea, select').forEach(input => input.addEventListener('input', markDirty));
    form.querySelectorAll('select').forEach(input => input.addEventListener('change', markDirty));

    document.querySelector('[data-preview-toggle]')?.addEventListener('click', async () => {
        try {
            let html;
            if (activeMode === 'visual') {
                const result = await requestJson('/admin/editor/render', {body_html: visual.innerHTML, body_format: 'visual'});
                html = result.html;
            } else {
                const result = await requestJson('/admin/editor/render', {body_markdown: markdown.value});
                html = result.html;
            }
            preview.srcdoc = `<!doctype html><html><head><meta charset="utf-8"></head><body>${html}</body></html>`;
            preview.hidden = false;
            preview.scrollIntoView({block: 'nearest', behavior: 'smooth'});
        } catch (error) {
            setState(`Preview failed: ${error.message}`, true);
        }
    });

    document.querySelector('[data-import-markdown]')?.addEventListener('change', async event => {
        const file = event.target.files?.[0];
        if (!file) return;
        if (file.size > 1000000) {
            setState('Markdown import is limited to 1 MB.', true);
            event.target.value = '';
            return;
        }
        await setMode('markdown');
        markdown.value = await file.text();
        markDirty();
        event.target.value = '';
    });

    document.querySelector('[data-export-markdown]')?.addEventListener('click', async () => {
        try {
            const result = activeMode === 'visual'
                ? await requestJson('/admin/editor/convert', {body_html: visual.innerHTML})
                : {markdown: markdown.value};
            const blob = new Blob([result.markdown], {type: 'text/markdown;charset=utf-8'});
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = `${form.querySelector('[name="title"]').value.trim() || 'article'}.md`.replace(/[\\/:*?"<>|]+/g, '-');
            link.click();
            URL.revokeObjectURL(url);
        } catch (error) {
            setState(`Export failed: ${error.message}`, true);
        }
    });

    form.addEventListener('submit', event => {
        if (activeMode === 'visual') {
            visualValue.value = visual.innerHTML;
            format.value = 'visual';
        } else {
            format.value = 'markdown';
        }
    });

    document.addEventListener('keydown', event => {
        if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 's') {
            event.preventDefault();
            saveDraft();
        }
    });

});
