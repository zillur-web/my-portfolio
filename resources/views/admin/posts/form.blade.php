@extends('admin.layout')
@section('title', $post->exists ? 'Edit post' : 'New post')
@section('content')
    <h1>{{ $post->exists ? 'Edit post' : 'New post' }}</h1>
    <p class="lede">Write it here, add photos, then publish. Same idea as a WordPress post.</p>
    <form id="post-form" method="POST" enctype="multipart/form-data" action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}">
        @csrf
        @if ($post->exists) @method('PUT') @endif
        <div class="post-workbench">
            <div class="post-main card">
                <label class="sr-only" for="title">Title</label>
                <input id="title" class="post-title" name="title" value="{{ old('title', $post->title) }}" placeholder="Add a title" required>
                <p class="help">The link becomes /blog/{{ $post->slug ?: 'your-title' }}. Leave the link blank and it follows the title.</p>
                <label for="slug">Link</label>
                <input id="slug" name="slug" value="{{ old('slug', $post->slug) }}" placeholder="your-title">

                <div class="wp-editor">
                    <div class="wp-toolbar" role="toolbar" aria-label="Formatting">
                        <button type="button" data-cmd="bold" data-tip="Bold"><strong>B</strong></button>
                        <button type="button" data-cmd="italic" data-tip="Italic"><em>I</em></button>
                        <button type="button" data-block="h2" data-tip="Heading">H2</button>
                        <button type="button" data-block="h3" data-tip="Smaller heading">H3</button>
                        <button type="button" data-cmd="insertUnorderedList" data-tip="Bullet list">• List</button>
                        <button type="button" data-cmd="insertOrderedList" data-tip="Numbered list">1. List</button>
                        <button type="button" data-block="blockquote" data-tip="Quote">“”</button>
                        <button type="button" id="add-link" data-tip="Link">Link</button>
                        <button type="button" id="add-image" data-tip="Upload a photo into the post">Add media</button>
                    </div>
                    <div id="post-editor" class="wp-canvas" contenteditable="true" role="textbox" aria-label="Post">{!! old('body') !== null ? app(\App\Support\PostHtml::class)->forEditor((string) old('body')) : $editorBody !!}</div>
                    <textarea id="body" name="body" hidden>{{ old('body', $post->body) }}</textarea>
                    <input id="inline-image" type="file" accept="image/*" hidden>
                    @error('body')
                        <p class="help">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <aside class="post-side">
                <section class="card">
                    <h2>Publish</h2>
                    <label for="published_at">Date</label>
                    <input id="published_at" type="date" name="published_at" value="{{ old('published_at', $post->published_at?->format('Y-m-d')) }}">
                    <label class="check"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $post->is_published))> Publish on the site</label>
                    <div class="form-actions">
                        <button class="btn" type="submit" data-tip="Save this post">
                            @include('admin.partials.icon', ['name' => 'check'])
                            <span>{{ $post->exists ? 'Update' : 'Publish' }}</span>
                        </button>
                        <a class="btn quiet" href="{{ route('admin.posts.index') }}" data-tip="Back without saving">
                            @include('admin.partials.icon', ['name' => 'x'])
                            <span>Cancel</span>
                        </a>
                    </div>
                </section>

                <section class="card">
                    <h2>Template</h2>
                    <div class="template-picker">
                        @foreach (\App\Models\Post::templates() as $key => $label)
                            <label class="template-card">
                                <input type="radio" name="template" value="{{ $key }}" @checked(old('template', $post->template ?: 'essay') === $key)>
                                <span class="template-sketch sketch-{{ $key }}" aria-hidden="true"></span>
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                    <p class="help">This is the shape of the public post. Cover looks best with a featured image.</p>
                </section>

                <section class="card">
                    <h2>Category</h2>
                    <label class="sr-only" for="category_id">Category</label>
                    <select id="category_id" name="category_id">
                        <option value="">None</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) old('category_id', $post->category_id) === (string) $category->id)>{{ $category->name }}</option>
                            @foreach ($category->children as $child)
                                <option value="{{ $child->id }}" @selected((string) old('category_id', $post->category_id) === (string) $child->id)>&nbsp;&nbsp;{{ $child->name }}</option>
                            @endforeach
                        @endforeach
                    </select>
                    <p class="help"><a href="{{ route('admin.categories.create') }}">Add a category</a></p>
                </section>

                <section class="card">
                    <h2>Featured image</h2>
                    <input id="image" type="file" name="image" accept="image/*">
                    @if ($post->image)
                        <img class="thumb" src="{{ asset('storage/'.$post->image) }}" alt="">
                        <label class="check"><input type="checkbox" name="remove_image" value="1"> Remove the current photo</label>
                    @endif
                    <p class="help">The cover at the top of the post. Use Add media to put photos inside the writing.</p>
                </section>

                <section class="card">
                    <h2>Excerpt</h2>
                    <label class="sr-only" for="excerpt">Excerpt</label>
                    <textarea id="excerpt" name="excerpt">{{ old('excerpt', $post->excerpt) }}</textarea>
                    <p class="help">The short line on the blog list. Leave it blank and the opening is used.</p>
                </section>
            </aside>
        </div>
    </form>
    <script>
        (function () {
            var form = document.getElementById('post-form');
            var editor = document.getElementById('post-editor');
            var body = document.getElementById('body');
            var token = form.querySelector('input[name="_token"]').value;

            function sync() {
                body.value = editor.innerHTML;
            }

            form.addEventListener('submit', sync);

            document.querySelectorAll('.wp-toolbar [data-cmd]').forEach(function (button) {
                button.addEventListener('click', function () {
                    editor.focus();
                    document.execCommand(button.dataset.cmd, false, null);
                    sync();
                });
            });

            document.querySelectorAll('.wp-toolbar [data-block]').forEach(function (button) {
                button.addEventListener('click', function () {
                    editor.focus();
                    document.execCommand('formatBlock', false, button.dataset.block);
                    sync();
                });
            });

            document.getElementById('add-link').addEventListener('click', function () {
                var url = window.prompt('Link address');
                if (!url) {
                    return;
                }
                editor.focus();
                document.execCommand('createLink', false, url);
                sync();
            });

            var picker = document.getElementById('inline-image');
            document.getElementById('add-image').addEventListener('click', function () {
                picker.click();
            });

            picker.addEventListener('change', function () {
                var file = picker.files[0];
                if (!file) {
                    return;
                }
                var data = new FormData();
                data.append('image', file);
                data.append('_token', token);
                fetch(@json(route('admin.posts.images')), {
                    method: 'POST',
                    body: data,
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                }).then(function (response) {
                    if (!response.ok) {
                        throw new Error('Upload failed');
                    }
                    return response.json();
                }).then(function (payload) {
                    editor.focus();
                    document.execCommand('insertHTML', false, '<p><img src="' + payload.url + '" alt=""></p>');
                    sync();
                    picker.value = '';
                }).catch(function () {
                    window.alert('The photo could not be uploaded. Use a JPG, PNG, or WebP under 4 MB.');
                });
            });
        })();
    </script>
@endsection
