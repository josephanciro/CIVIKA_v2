    <section class="auth-section" id="login">
        <div class="form-container">
            <div class="access">WORKSPACE ACCESS</div>
            <h2 id="formTitle">Welcome back</h2>
            <p class="subtitle" id="formSubtitle">Sign in to pick up where your team left off.</p>
            
            <!-- signIn and signUp Tabs -->
            <div class="tabs">
                <button type="button" class="tab active" id="signInTab">Sign in</button>
                <button type="button" class="tab" id="registerTab">Create account</button>
            </div>

            <div class="form-switcher">
                <!-- Login form -->
                <form action="{{ route('signInForm') }}" method="POST">
                    @csrf
                    <div id="loginForm" class="form-panel active-form">
                        <label for="loginEmail">Work email</label>
                        <div class="input-box">
                            <input
                                type="email"
                                id="loginEmail"
                                name="email"
                                placeholder="you@company.com"
                                autocomplete="email"
                                required
                            >
                            <span class="icon" aria-hidden="true">✉</span>
                        </div>

                        <label for="loginPassword">Password(8-16)</label>
                        <div class="input-box">
                            <input
                                type="password"
                                id="loginPassword"
                                name="password"
                                placeholder="Enter your password"
                                autocomplete="current-password"
                                required
                            >
                            <button
                                type="button"
                                class="icon password-toggle"
                                data-target="loginPassword"
                                aria-label="Show password"
                                aria-pressed="false"
                            >👁</button>
                        </div>

                        <div class="workspace">
                            <span>✓ &nbsp; Your team workspace</span>
                            <span>Secure access</span>
                        </div>

                        <button type="submit" class="login-btn">
                            Sign in to Civika
                            <span class="arrow">→</span>
                        </button>

                        <div class="bottom-text">
                            New to Civika?
                            <a href="#" class="show-register-link">Create an account</a>
                            <br><br>
                            
                        </div>
                    </div>
                </form>

                <!-- Registration form: a backend registration route is still needed -->
                <form action="{{ route('signUpForm') }}" method="POST" id="registrationForm">
                    @csrf
                    <div id="registerForm" class="form-panel">
                        <label for="registerName">Full name</label>
                        <div class="input-box">
                            <input
                                type="text"
                                id="registerName"
                                name="name"
                                placeholder="Your name"
                                autocomplete="name"
                                required
                            >
                        </div>

                        <label for="registerEmail">Work email</label>
                        <div class="input-box">
                            <input
                                type="email"
                                id="registerEmail"
                                name="email"
                                placeholder="you@company.com"
                                autocomplete="email"
                                required
                            >
                        </div>

                        <label for="registerPassword">Password(8-16)</label>
                        <div class="input-box">
                            <input
                                type="password"
                                id="registerPassword"
                                name="password"
                                placeholder="Create a password"
                                autocomplete="new-password"
                                required
                            >
                            <button
                                type="button"
                                class="icon password-toggle"
                                data-target="registerPassword"
                                aria-label="Show password"
                                aria-pressed="false"
                            >👁</button>
                        </div>

                        <button type="submit" class="login-btn">
                            Create a Civika account
                            <span class="arrow">→</span>
                        </button>

                        <div class="bottom-text">
                            Already have an account?
                            <a href="#" class="show-login-link">Sign in</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>