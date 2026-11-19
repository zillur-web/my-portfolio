@extends('admin.layout')
@section('title', 'Homepage text')
@section('content')
    <h1>Homepage text</h1>
    <p class="lede">Names, intro, section headings, contact links, and the line Google shows. Write the way you talk.</p>
    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @foreach ($groups as $group => $fields)
            <section class="card" style="margin-bottom: 0.8rem;">
                <h2>{{ $group }}</h2>
                @foreach ($fields as $key => [$label, $type])
                    <label for="{{ $key }}">{{ $label }}</label>
                    @if ($type === 'textarea')
                        <textarea id="{{ $key }}" name="{{ $key }}">{{ old($key, $values[$key] ?? '') }}</textarea>
                    @else
                        <input id="{{ $key }}" name="{{ $key }}" value="{{ old($key, $values[$key] ?? '') }}">
                    @endif
                @endforeach
            </section>
        @endforeach
        <section class="card" style="margin-bottom: 0.8rem;">
            <h2>CV</h2>
            <p class="help">PDF, DOC, or DOCX, up to 5 MB. The hero button downloads this file.</p>
            @if (! empty($values['cv_path']))
                <p class="help">Current file: {{ $values['cv_name'] ?? 'CV' }}</p>
                <label class="check"><input type="checkbox" name="remove_cv" value="1"> Remove the current CV</label>
            @endif
            <label for="cv">Upload a CV</label>
            <input id="cv" type="file" name="cv" accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document">
        </section>
        <section class="card" style="margin-bottom: 0.8rem;">
            <h2>Password</h2>
            <p class="help">Leave this blank if you only came to edit the words.</p>
            <label for="current_password">Current password</label>
            <input id="current_password" type="password" name="current_password" autocomplete="current-password">
            <label for="new_password">New password</label>
            <input id="new_password" type="password" name="new_password" autocomplete="new-password">
            <label for="new_password_confirmation">Repeat the new password</label>
            <input id="new_password_confirmation" type="password" name="new_password_confirmation" autocomplete="new-password">
        </section>
        <button class="btn" type="submit" data-tip="Save homepage text">
            @include('admin.partials.icon', ['name' => 'check'])
            <span>Save</span>
        </button>
    </form>
@endsection
