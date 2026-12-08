@extends('layouts.app')
@section('title', $project->name . ' Team | Civika')
@push('styles') @vite(['resources/css/teams/index.css']) @endpush

@section('content')
@php
    $canManage = auth()->user()->hasRole('admin', 'project_manager') && auth()->user()->canManageProject($project);
@endphp
<div class="workspace-page">
    <header class="workspace-heading">
        <div>
            <p class="eyebrow">PROJECT TEAM</p>
            <h1>{{ $project->name }}</h1>
            <p>People on this team can see this project. Users and approvers can only view it.</p>
        </div>
        <a class="secondary-button" href="{{ route('projects.show', $project) }}"><i class="fa-solid fa-arrow-left"></i> Back to project</a>
    </header>

    @if (session('success'))
        <div class="notice">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="notice error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @if ($canManage)
    <section class="workspace-panel">
        <div class="panel-heading">
            <div>
                <h2>Add Team Member</h2>
                <p>Pick a registered account to assign to this project.</p>
            </div>
        </div>
        @if ($available->isEmpty())
            <p class="empty">Everyone is already on this project.</p>
        @else
            <form class="toolbar" method="POST" action="{{ route('projects.team.store', $project) }}" style="margin-bottom: 0;">
                @csrf
                <select name="user_id" required aria-label="Person to add">
                    <option value="">Select a person</option>
                    @foreach ($available as $person)
                        <option value="{{ $person->id }}">{{ $person->name }} ({{ $person->role_label }})</option>
                    @endforeach
                </select>
                <button class="primary-button" type="submit"><i class="fa-solid fa-user-plus"></i> Add to team</button>
            </form>
        @endif
    </section>
    @endif

    <section class="workspace-panel">
        <div class="panel-heading">
            <div>
                <h2>Team Members</h2>
                <p>{{ $members->count() + ($owner ? 1 : 0) }} people on this project.</p>
            </div>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Member</th>
                        <th>Email</th>
                        <th>Account role</th>
                        <th>On this project</th>
                        @if ($canManage)<th></th>@endif
                    </tr>
                </thead>
                <tbody>
                    @if ($owner)
                        <tr>
                            <td><strong>{{ $owner->name }}</strong></td>
                            <td>{{ $owner->email }}</td>
                            <td><span class="pill">{{ $owner->role_label }}</span></td>
                            <td>Project owner</td>
                            @if ($canManage)<td></td>@endif
                        </tr>
                    @endif
                    @foreach ($members as $member)
                        <tr>
                            <td><strong>{{ $member->name }}</strong></td>
                            <td>{{ $member->email }}</td>
                            <td><span class="pill">{{ $member->role_label }}</span></td>
                            <td>Team member</td>
                            @if ($canManage)
                                <td>
                                    <form method="POST" action="{{ route('projects.team.destroy', [$project, $member]) }}" onsubmit="return confirm('Remove this person from the project? Tasks assigned to them will become unassigned.')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="secondary-button" type="submit">Remove</button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection