@extends('layouts.app')
@section('title', 'Teams | Civika')
@section('main-class', 'teams-main')
@push('styles') @vite(['resources/css/teams/index.css']) @endpush

@section('content')
<div class="workspace-page">
    <header class="workspace-heading">
        <div>
            <p class="eyebrow">WORKSPACE</p>
            <h1>Teams</h1>
            <p>Browse registered members and their roles. {{ array_sum($counts) }} members in total.</p>
        </div>
    </header>

    @if (session('status'))
        <div class="notice">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="notice error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <section class="stats-grid">
        <article class="stat-card"><span>Administrators</span><strong>{{ $counts['admin'] }}</strong></article>
        <article class="stat-card"><span>Project Managers</span><strong>{{ $counts['project_manager'] }}</strong></article>
        <article class="stat-card"><span>Users</span><strong>{{ $counts['user'] }}</strong></article>
        <article class="stat-card"><span>Approvers</span><strong>{{ $counts['approver'] }}</strong></article>
    </section>

        @if (auth()->user()->isAdmin())
    <section class="workspace-panel">
        <div class="panel-heading">
            <div>
                <h2>Create Account</h2>
                <p>Add a team member and choose their role. They can log in right away.</p>
            </div>
        </div>
        <form class="toolbar" method="POST" action="{{ route('teams.store') }}" style="margin-bottom: 0;">
            @csrf
            <input type="text" name="name" value="{{ old('name') }}" placeholder="Full name" minlength="3" maxlength="30" required aria-label="Full name">
            <input type="email" name="email" value="{{ old('email') }}" placeholder="Email address" maxlength="30" required aria-label="Email address">
            <input type="password" name="password" placeholder="Password (8 to 16 characters)" minlength="8" maxlength="16" autocomplete="new-password" required aria-label="Password">
            <select name="role" required aria-label="Role">
                @foreach (\App\Models\User::ROLE_LABELS as $value => $label)
                    <option value="{{ $value }}" @selected(old('role', 'user') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <button class="primary-button" type="submit"><i class="fa-solid fa-user-plus"></i> Create Account</button>
        </form>
    </section>
    @endif

    <section class="workspace-panel">
        <form class="toolbar" method="GET">
            <input name="search" value="{{ request('search') }}" placeholder="Search name or email">
            <select name="role">
                <option value="all">All roles</option>
                @foreach (\App\Models\User::ROLE_LABELS as $value => $label)
                    <option value="{{ $value }}" @selected(request('role') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <button class="primary-button">Search</button>
            <a class="secondary-button" href="{{ route('teams.index') }}">Reset</a>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Member</th><th>Email</th><th>Role</th><th>Joined</th></tr>
                </thead>
                <tbody>
                @forelse ($members as $member)
                    <tr>
                        <td><strong>{{ $member->name }}</strong></td>
                        <td>{{ $member->email }}</td>
                        <td>
                            @if (auth()->user()->isAdmin())
                                <form method="POST" action="{{ route('teams.role', $member) }}" class="role-form">
                                    @csrf
                                    @method('PATCH')
                                    <select name="role"
                                            aria-label="Change role for {{ $member->name }}"
                                            onchange="this.form.submit()"
                                            @disabled($member->is(auth()->user()))>
                                        @foreach (\App\Models\User::ROLE_LABELS as $value => $label)
                                            <option value="{{ $value }}" @selected($member->role_key === $value)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            @else
                                <span class="pill">{{ $member->role_label }}</span>
                            @endif
                        </td>
                        <td>{{ optional($member->created_at)->format('M d, Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="empty">No team members found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination">{{ $members->links() }}</div>
    </section>
</div>
@endsection