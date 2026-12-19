@extends('admin.layout')
@section('title', 'People & password')
@section('content')
<div class="topbar"><h1>People & password</h1><div class="sub">Who can sign in to this admin.</div></div>
<div class="grid-2">
    <div class="panel" style="padding:8px 10px">
        <table class="list">
            <thead><tr><th>Name</th><th>Last signed in</th><th></th></tr></thead>
            <tbody>
            @foreach ($users as $u)
                <tr>
                    <td>{{ $u->name }}<div class="muted" style="font-size:13px">{{ $u->email }}</div></td>
                    <td class="muted">{{ $u->last_login_at?->diffForHumans() ?? 'never' }}</td>
                    <td style="text-align:right">@unless ($u->is(auth()->user()))<form method="post" action="{{ route('admin.users.destroy', $u) }}" data-confirm="Remove {{ $u->name }}? They will not be able to sign in.">@csrf @method('DELETE')<button class="btn btn-danger btn-xs">Remove</button></form>@else<span class="muted" style="font-size:13px">you</span>@endunless</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div>
        <form method="post" action="{{ route('admin.users.store') }}" class="panel fields">
            @csrf
            <h2 style="margin:0">Add a person</h2>
            <div class="field"><label for="u-name">Name</label><input id="u-name" type="text" name="name" value="{{ old('name') }}" required></div>
            <div class="field"><label for="u-email">Email</label><input id="u-email" type="email" name="email" value="{{ old('email') }}" required></div>
            <div class="field"><label for="u-pass">Password (at least 10 characters)</label><input id="u-pass" type="password" name="password" required autocomplete="new-password"></div>
            <button class="btn btn-primary btn-md" style="justify-content:center">Add</button>
        </form>
        <form method="post" action="{{ route('admin.password') }}" class="panel fields">
            @csrf @method('PUT')
            <h2 style="margin:0">Change your password</h2>
            <div class="field"><label for="p-cur">Current password</label><input id="p-cur" type="password" name="current_password" required autocomplete="current-password"></div>
            <div class="field"><label for="p-new">New password (at least 10 characters)</label><input id="p-new" type="password" name="password" required autocomplete="new-password"></div>
            <div class="field"><label for="p-new2">New password again</label><input id="p-new2" type="password" name="password_confirmation" required autocomplete="new-password"></div>
            <button class="btn btn-primary btn-md" style="justify-content:center">Change password</button>
        </form>
    </div>
</div>
@endsection
