@extends('admin.layout')
@section('title', 'People & password')
@section('crumb', 'Settings / People & password')
@php($I = \App\Support\Icons::class)
@section('content')
<div class="page-head">
    <div><h1>People & password</h1><p>Who can sign in to this admin.</p></div>
    <div class="right">
        <button type="button" class="btn btn-ghost btn-sm2" data-open="change-password">{!! $I::admin('key', 16) !!} Change my password</button>
        <button type="button" class="btn btn-primary btn-sm2" data-open="add-person">{!! $I::admin('plus', 16) !!} Add person</button>
    </div>
</div>
<div class="table-card" style="max-width:900px">
    <table class="list">
        <thead><tr><th>Name</th><th>Last signed in</th><th></th></tr></thead>
        <tbody>
        @foreach ($users as $u)
            <tr>
                <td><span style="display:flex;align-items:center;gap:12px"><span class="avatar">{{ \Illuminate\Support\Str::of($u->name)->explode(' ')->map(fn ($w) => mb_substr($w, 0, 1))->take(2)->implode('') }}</span><span><b style="color:var(--head)">{{ $u->name }}</b><br><span class="muted" style="font-size:13px">{{ $u->email }}</span></span></span></td>
                <td class="muted">{{ $u->last_login_at?->diffForHumans() ?? 'never' }}</td>
                <td><div class="row-actions">@unless ($u->is(auth()->user()))<form method="post" action="{{ route('admin.users.destroy', $u) }}" data-confirm="Remove {{ $u->name }}? They will not be able to sign in.">@csrf @method('DELETE')<button class="icon-btn" title="Remove" aria-label="Remove" style="color:var(--bad)">{!! $I::admin('trash', 15) !!}</button></form>@else<span class="pill new">you</span>@endunless</div></td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

@push('modals')
<x-modal id="add-person" title="Add a person" subtitle="They sign in at /admin with this email and password." icon="users" :open="session('errors') && old('_modal') === 'person'">
    <form method="post" action="{{ route('admin.users.store') }}">
        @csrf <input type="hidden" name="_modal" value="person">
        <div class="modal-body fields">
            <div class="field"><label for="u-name">Name</label><input id="u-name" type="text" name="name" value="{{ old('name') }}" required>@error('name')<span class="error">{{ $message }}</span>@enderror</div>
            <div class="field"><label for="u-email">Email</label><input id="u-email" type="email" name="email" value="{{ old('email') }}" required>@error('email')<span class="error">{{ $message }}</span>@enderror</div>
            <div class="field"><label for="u-pass">Password (at least 10 characters)</label><input id="u-pass" type="password" name="password" required autocomplete="new-password">@error('password')<span class="error">{{ $message }}</span>@enderror<span class="help">Share it with them privately.</span></div>
        </div>
        <div class="modal-foot"><button type="button" class="btn btn-ghost btn-sm2" data-close>Cancel</button><button class="btn btn-primary btn-sm2">Add person</button></div>
    </form>
</x-modal>
<x-modal id="change-password" title="Change your password" icon="key" :open="session('errors') && old('_modal') === 'password'">
    <form method="post" action="{{ route('admin.password') }}">
        @csrf @method('PUT') <input type="hidden" name="_modal" value="password">
        <div class="modal-body fields">
            <div class="field"><label for="p-cur">Current password</label><input id="p-cur" type="password" name="current_password" required autocomplete="current-password">@error('current_password')<span class="error">{{ $message }}</span>@enderror</div>
            <div class="field"><label for="p-new">New password (at least 10 characters)</label><input id="p-new" type="password" name="password" required autocomplete="new-password"></div>
            <div class="field"><label for="p-new2">New password again</label><input id="p-new2" type="password" name="password_confirmation" required autocomplete="new-password"></div>
        </div>
        <div class="modal-foot"><button type="button" class="btn btn-ghost btn-sm2" data-close>Cancel</button><button class="btn btn-primary btn-sm2">Change password</button></div>
    </form>
</x-modal>
@endpush
@endsection
