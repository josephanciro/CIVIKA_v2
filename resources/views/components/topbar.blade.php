        <div class="topbar">

            <div class="page-title">PROJECT WORKSPACE</div>

            <div class="user-area">

                <button
                    class="notification"
                    type="button"
                    aria-label="Notifications"
                >
                    <i class="fa-regular fa-bell" aria-hidden="true"></i>
                </button>

                <div class="user">
                    <div class="avatar">{{ substr(auth()->user()->name, 0, 1) }}</div>
                    <span> {{ str(auth()->user()?->name)->before(' ') }} <!-- Added Null Handling --></span>
                </div>

            </div>

        </div>