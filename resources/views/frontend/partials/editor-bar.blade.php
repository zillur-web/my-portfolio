<div class="editor-bar" data-save="{{ route('admin.settings.update') }}" data-token="{{ csrf_token() }}">
    <p class="editor-bar-title">Click any text on the page and type.</p>
    <div class="editor-bar-actions">
        <button type="button" class="editor-ghost" id="editorMore">Links, SEO, CV</button>
        <a class="editor-ghost" href="{{ route('dashboard') }}">Back</a>
        <button type="button" class="editor-save" id="editorSave">Save</button>
    </div>
    <p class="editor-status" id="editorStatus" hidden></p>
</div>
<aside class="editor-drawer" id="editorDrawer" hidden>
    <h2>Links, SEO, and CV</h2>
    <label for="editor-meta-title">Page title</label>
    <input id="editor-meta-title" data-key="meta_title" value="{{ $site['meta_title'] ?? '' }}">
    <label for="editor-meta-description">Meta description</label>
    <textarea id="editor-meta-description" data-key="meta_description">{{ $site['meta_description'] ?? '' }}</textarea>
    <label for="editor-whatsapp">WhatsApp link</label>
    <input id="editor-whatsapp" data-key="whatsapp_url" value="{{ $site['whatsapp_url'] ?? '' }}">
    <label for="editor-linkedin">LinkedIn link</label>
    <input id="editor-linkedin" data-key="linkedin_url" value="{{ $site['linkedin_url'] ?? '' }}">
    <label for="editor-github">GitHub link</label>
    <input id="editor-github" data-key="github_url" value="{{ $site['github_url'] ?? '' }}">
    <label for="editor-cv">CV file</label>
    @if (! empty($site['cv_name']))
        <p class="editor-note">Current file: {{ $site['cv_name'] }}</p>
        <label class="editor-check"><input id="editor-remove-cv" type="checkbox"> Remove the current CV</label>
    @endif
    <input id="editor-cv" type="file" accept=".pdf,.doc,.docx,application/pdf">
    <h2>Password</h2>
    <label for="editor-current-password">Current password</label>
    <input id="editor-current-password" type="password" autocomplete="current-password">
    <label for="editor-new-password">New password</label>
    <input id="editor-new-password" type="password" autocomplete="new-password">
    <label for="editor-confirm-password">Repeat the new password</label>
    <input id="editor-confirm-password" type="password" autocomplete="new-password">
</aside>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var bar = document.querySelector('.editor-bar');
        if (!bar) {
            return;
        }
        var status = document.getElementById('editorStatus');
        var drawer = document.getElementById('editorDrawer');

        document.getElementById('editorMore').addEventListener('click', function () {
            drawer.hidden = !drawer.hidden;
        });

        document.addEventListener('click', function (event) {
            var link = event.target.closest('a');
            if (!link || link.closest('.editor-bar') || link.closest('.editor-drawer')) {
                return;
            }
            event.preventDefault();
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Enter' && event.target.classList && event.target.classList.contains('live-field') && !event.target.dataset.multiline) {
                event.preventDefault();
            }
        });

        document.addEventListener('input', function (event) {
            var key = event.target.dataset ? event.target.dataset.key : null;
            if (!key || event.target.matches('input, textarea')) {
                return;
            }
            document.querySelectorAll('[data-key="' + key + '"]').forEach(function (field) {
                if (field !== event.target && !field.matches('input, textarea')) {
                    field.textContent = event.target.textContent;
                }
            });
        });

        document.querySelectorAll('[data-add]').forEach(function (button) {
            button.addEventListener('click', function () {
                var key = button.dataset.add;
                var field = document.createElement(key === 'hero_tags' ? 'span' : 'div');
                field.className = key === 'hero_tags' ? 'tag' : 'about-item live-field';
                if (key === 'hero_tags') {
                    var inner = document.createElement('span');
                    inner.className = 'live-field';
                    inner.contentEditable = 'true';
                    inner.spellcheck = false;
                    inner.dataset.list = key;
                    inner.textContent = 'New';
                    field.appendChild(inner);
                    button.before(field);
                    inner.focus();
                    return;
                }
                field.contentEditable = 'true';
                field.spellcheck = false;
                field.dataset.list = key;
                field.textContent = 'New';
                button.before(field);
                field.focus();
            });
        });

        document.getElementById('editorSave').addEventListener('click', function () {
            var body = new FormData();
            body.append('_method', 'PUT');
            body.append('_token', bar.dataset.token);

            document.querySelectorAll('[data-key]').forEach(function (field) {
                body.set(field.dataset.key, field.matches('input, textarea') ? field.value : field.innerText.replace(/\s+/g, ' ').trim());
            });

            var lists = {};
            document.querySelectorAll('[data-list]').forEach(function (field) {
                var text = field.innerText.replace(/\s+/g, ' ').trim();
                if (text === '') {
                    return;
                }
                lists[field.dataset.list] = lists[field.dataset.list] || [];
                lists[field.dataset.list].push(text);
            });
            Object.keys(lists).forEach(function (key) {
                body.set(key, lists[key].join('\n'));
            });

            var file = document.getElementById('editor-cv');
            if (file && file.files[0]) {
                body.append('cv', file.files[0]);
            }
            var remove = document.getElementById('editor-remove-cv');
            if (remove && remove.checked) {
                body.append('remove_cv', '1');
            }
            ['current_password', 'new_password', 'new_password_confirmation'].forEach(function (name, index) {
                var input = [document.getElementById('editor-current-password'), document.getElementById('editor-new-password'), document.getElementById('editor-confirm-password')][index];
                if (input && input.value !== '') {
                    body.append(name, input.value);
                }
            });

            var save = document.getElementById('editorSave');
            save.disabled = true;
            status.hidden = false;
            status.textContent = 'Saving…';

            fetch(bar.dataset.save, {
                method: 'POST',
                body: body,
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            }).then(function (response) {
                if (!response.ok) {
                    return response.json().then(function (data) {
                        var message = data.message || 'Could not save.';
                        if (data.errors) {
                            message = Object.values(data.errors).flat().join(' ');
                        }
                        throw new Error(message);
                    });
                }
                status.textContent = 'Saved.';
                save.disabled = false;
            }).catch(function (error) {
                status.textContent = error.message;
                save.disabled = false;
            });
        });
    });
</script>
