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
        <div class="notice error">{{ $errors->first() }}</div>
    @endif

    <section class="stats-grid">
        <article class="stat-card"><span>Administrators</span><strong>{{ $counts['admin'] }}</strong></article>
        <article class="stat-card"><span>Project Managers</span><strong>{{ $counts['project_manager'] }}</strong></article>
        <article class="stat-card"><span>Users</span><strong>{{ $counts['user'] }}</strong></article>
        <article class="stat-card"><span>Approvers</span><strong>{{ $counts['approver'] }}</strong></article>
    </section>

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