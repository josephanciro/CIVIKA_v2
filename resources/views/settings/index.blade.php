@extends('layouts.app')

@section('title', 'Settings | Project Manager')
@section('main-class', 'settings-main')

@push('styles')
    @vite(['resources/css/settings/index.css'])
@endpush

@section('content')
    <div class="settings-page">
        <header class="settings-heading">
            <div>
                <p class="settings-eyebrow">WORKSPACE</p>
                <h1>Settings</h1>
                <p class="settings-subtitle">Manage your account and personalize your workspace.</p>
            </div>
        </header>

        @if (session('status'))
            <div class="settings-alert settings-alert-success" role="status">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="settings-alert settings-alert-error" role="alert">
                <strong>Please check the form and try again.</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="settings-layout">
            <aside class="settings-nav" aria-label="Settings sections">
                <button type="button" class="settings-nav-item is-active" data-settings-target="profile">
                    <i class="fa-regular fa-user"></i>
                    <span>Profile</span>
                </button>
                <button type="button" class="settings-nav-item" data-settings-target="preferences">
                    <i class="fa-solid fa-sliders"></i>
                    <span>Preferences</span>
                </button>
                <button type="button" class="settings-nav-item" data-settings-target="notifications">
                    <i class="fa-regular fa-bell"></i>
                    <span>Notifications</span>
                </button>
                <button type="button" class="settings-nav-item" data-settings-target="security">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span>Security</span>
                </button>
                <button type="button" class="settings-nav-item" data-settings-target="account">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                    <span>Account actions</span>
                </button>
            </aside>

            <div class="settings-content">
                <section class="settings-panel is-active" id="settings-profile" data-settings-panel="profile">
                    <div class="settings-panel-heading">
                        <div>
                            <h2>Profile information</h2>
                            <p>Update the name and email address associated with your account.</p>
                        </div>
                    </div>

                    <div class="settings-profile-summary">
                        <div class="settings-avatar" aria-hidden="true">
                            {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                        </div>
                        <div>
                            <strong>{{ auth()->user()->name }}</strong>
                            <span>{{ auth()->user()->email }}</span>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('settings.profile') }}" class="settings-form">
                        @csrf
                        @method('PATCH')

                        <div class="settings-field">
                            <label for="settings-name">Full name</label>
                            <input id="settings-name" name="name" type="text" value="{{ old('name', auth()->user()->name) }}" autocomplete="name" required maxlength="255">
                        </div>
                        <div class="settings-field">
                            <label for="settings-email">Email address</label>
                            <input id="settings-email" name="email" type="email" value="{{ old('email', auth()->user()->email) }}" autocomplete="email" required maxlength="255">
                        </div>
                        <div class="settings-form-footer">
                            <p>Your profile details are visible to your workspace.</p>
                            <button class="settings-button settings-button-primary" type="submit">Save changes</button>
                        </div>
                    </form>
                </section>

                <section class="settings-panel" id="settings-preferences" data-settings-panel="preferences" hidden>
                    <div class="settings-panel-heading">
                        <div>
                            <h2>Preferences</h2>
                            <p>Choose how the workspace looks and behaves on this device.</p>
                        </div>
                    </div>

                    <div class="settings-option">
                        <div>
                            <strong>Compact layout</strong>
                            <p>Use a tighter layout to fit more content on screen.</p>
                        </div>
                        <label class="settings-switch">
                            <input type="checkbox" data-local-preference="compact">
                            <span></span>
                            <span class="sr-only">Toggle compact layout</span>
                        </label>
                    </div>
                    <div class="settings-option">
                        <div>
                            <strong>Reduce motion</strong>
                            <p>Reduce non-essential interface animations.</p>
                        </div>
                        <label class="settings-switch">
                            <input type="checkbox" data-local-preference="motion">
                            <span></span>
                            <span class="sr-only">Toggle reduced motion</span>
                        </label>
                    </div>
                    <p class="settings-note">
                        <i class="fa-solid fa-circle-info"></i>
                        These display preferences apply only while this page is open and are not saved to your account.
                    </p>
                </section>

                <section class="settings-panel" id="settings-notifications" data-settings-panel="notifications" hidden>
                    <div class="settings-panel-heading">
                        <div>
                            <h2>Notifications</h2>
                            <p>Choose which notification categories you want enabled in this demo.</p>
                        </div>
                    </div>

                    <div class="settings-option">
                        <div>
                            <strong>Task updates</strong>
                            <p>Changes to tasks assigned to you.</p>
                        </div>
                        <label class="settings-switch">
                            <input type="checkbox" checked data-local-notification>
                            <span></span>
                            <span class="sr-only">Toggle task update notifications</span>
                        </label>
                    </div>
                    <div class="settings-option">
                        <div>
                            <strong>Project activity</strong>
                            <p>Updates to projects you are part of.</p>
                        </div>
                        <label class="settings-switch">
                            <input type="checkbox" checked data-local-notification>
                            <span></span>
                            <span class="sr-only">Toggle project activity notifications</span>
                        </label>
                    </div>
                    <div class="settings-option">
                        <div>
                            <strong>Product announcements</strong>
                            <p>Tips and information about new features.</p>
                        </div>
                        <label class="settings-switch">
                            <input type="checkbox" data-local-notification>
                            <span></span>
                            <span class="sr-only">Toggle product announcements</span>
                        </label>
                    </div>
                    <p class="settings-note">
                        <i class="fa-solid fa-circle-info"></i>
                        Notification choices are a front-end preview and are not saved or sent anywhere.
                    </p>
                </section>

                <section class="settings-panel" id="settings-security" data-settings-panel="security" hidden>
                    <div class="settings-panel-heading">
                        <div>
                            <h2>Security</h2>
                            <p>Change your password to help keep your account secure.</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('settings.password') }}" class="settings-form">
                        @csrf
                        @method('PATCH')

                        <div class="settings-field">
                            <label for="current-password">Current password</label>
                            <input id="current-password" name="current_password" type="password" autocomplete="current-password" required>
                        </div>
                        <div class="settings-field">
                            <label for="new-password">New password</label>
                            <input id="new-password" name="password" type="password" autocomplete="new-password" minlength="8" required>
                            <small>Use at least 8 characters.</small>
                        </div>
                        <div class="settings-field">
                            <label for="confirm-password">Confirm new password</label>
                            <input id="confirm-password" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" required>
                        </div>
                        <div class="settings-form-footer">
                            <p>You’ll need your current password to make this change.</p>
                            <button class="settings-button settings-button-primary" type="submit">Update password</button>
                        </div>
                    </form>
                </section>

                <section class="settings-panel" id="settings-account" data-settings-panel="account" hidden>
                    <div class="settings-panel-heading">
                        <div>
                            <h2>Account actions</h2>
                            <p>End your current session on this device.</p>
                        </div>
                    </div>

                    <div class="settings-danger-row">
                        <div>
                            <strong>Log out</strong>
                            <p>You’ll return to the sign-in page. Make sure you have saved any work.</p>
                        </div>
                        <form method="POST" action="{{ route('logOutForm') }}">
                            @csrf
                            <button class="settings-button settings-button-danger" type="submit">Log out</button>
                        </form>
                    </div>
                </section>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @vite(['resources/js/settings/index.js'])
@endpush
