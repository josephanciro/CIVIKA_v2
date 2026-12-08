<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CIVIKA</title>
    @vite(['resources/css/users/welcome.css', 'resources/js/users/welcome.js'])
</head>

<body>  
    @auth
        <section class="hero-section active-section" id="hero">
            <div class="logo">
                <div class="logo-box"></div>
                <span>CIVIKA</span>
            </div>

            <div class="project">PROJECT MANAGEMENT WORKSPACE</div>

            <div class="intro">
                <div class="small-title">BUILT FOR THE LONG VIEW</div>
                <h1>
                    Good infrastructure<br>
                    starts with a
                    <span class="green">clear<br>view.</span>
                </h1>
                <p class="description"> 
                    Bring projects, teams, and milestones together —
                    from the first plan to the final handover.
                </p>

                <div class="hero-buttons" style="display:flex; flex-direction: column;">
                    <h1 
                    style=" font-size: 20px; letter-spacing: 9px; width:auto; border-radius: 5px;">
                        You are already Logged In!
                    </h1>
                    <a class="button-23" role="button" style="text-decoration: none; 
                    " href="{{ route('dashboard.index') }}">Dashboard</a>
                </div>
            </div>
        </section>
        @include('users.components.third_section')
    @else
    <!-- First section: landing page -->
    @include('users.components.first_section')

    <!-- Second section: login and registration forms -->
    @include('users.components.second_section')

    <!-- Third section: background video -->
    @include('users.components.third_section')
    @endauth
</body>
</html>
