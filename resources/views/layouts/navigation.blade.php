<nav style="background:#0C1015; border-bottom:1px solid rgba(200,214,229,0.25); position:sticky; top:0; z-index:100;">
    <div class="nav-inner" style="max-width:1440px; margin:0 auto; padding:0 32px; display:flex; align-items:center; justify-content:space-between; height:52px;">

        {{-- Logo --}}
        <a href="{{ route('dashboard') }}" style="text-decoration:none; display:flex; align-items:center; gap:10px;">
            <span style="width:8px; height:8px; border-radius:50% !important; background:#FF4A36; display:inline-block;"></span>
            <span style="font-family:'Martian Mono',monospace; font-size:13px; font-weight:700; color:#D5DEE7; letter-spacing:0.06em;">
                COSMAS<span style="color:#6B7784;"> / </span>DAMIAN
            </span>
        </a>

        {{-- Nav Links --}}
        <div class="nav-links" style="display:flex; align-items:center; gap:4px;">

            <a href="{{ route('home') }}"
               style="font-family:'Martian Mono',monospace; font-size:11px; font-weight:600; color:{{ request()->routeIs('home') ? '#D5DEE7' : '#8592A0' }}; text-decoration:none; padding:6px 14px; letter-spacing:0.08em; text-transform:uppercase; border-bottom: {{ request()->routeIs('home') ? '2px solid #D5DEE7' : '2px solid transparent' }};">
                HOME
            </a>

            <a href="{{ route('dashboard') }}"
               style="font-family:'Martian Mono',monospace; font-size:11px; font-weight:600; color:{{ request()->routeIs('dashboard') ? '#D5DEE7' : '#8592A0' }}; text-decoration:none; padding:6px 14px; letter-spacing:0.08em; text-transform:uppercase; border-bottom: {{ request()->routeIs('dashboard') ? '2px solid #D5DEE7' : '2px solid transparent' }};">
                DASHBOARD
            </a>

            @if(Route::has('inspections.upload'))
            <a href="{{ route('inspections.upload') }}"
               style="font-family:'Martian Mono',monospace; font-size:11px; font-weight:600; color:{{ request()->routeIs('inspections.upload') ? '#D5DEE7' : '#8592A0' }}; text-decoration:none; padding:6px 14px; letter-spacing:0.08em; text-transform:uppercase; border-bottom: {{ request()->routeIs('inspections.upload') ? '2px solid #D5DEE7' : '2px solid transparent' }};">
                INSPECT
            </a>
            @endif

            @if(Route::has('inspections.audit-log'))
            <a href="{{ route('inspections.audit-log') }}"
               style="font-family:'Martian Mono',monospace; font-size:11px; font-weight:600; color:{{ request()->routeIs('inspections.audit-log') ? '#D5DEE7' : '#8592A0' }}; text-decoration:none; padding:6px 14px; letter-spacing:0.08em; text-transform:uppercase; border-bottom: {{ request()->routeIs('inspections.audit-log') ? '2px solid #D5DEE7' : '2px solid transparent' }};">
                AUDIT LOG
            </a>
            @endif

            @if(Route::has('intel.index'))
            <a href="{{ route('intel.index') }}"
               style="font-family:'Martian Mono',monospace; font-size:11px; font-weight:600; color:{{ request()->routeIs('intel.*') ? '#D5DEE7' : '#8592A0' }}; text-decoration:none; padding:6px 14px; letter-spacing:0.08em; text-transform:uppercase; border-bottom: {{ request()->routeIs('intel.*') ? '2px solid #D5DEE7' : '2px solid transparent' }};">
                DAMIAN
            </a>
            @endif
            @if(Route::has('settings.threshold'))
            <a href="{{ route('settings.threshold') }}"
               style="font-family:'Martian Mono',monospace; font-size:11px; font-weight:600; color:{{ request()->routeIs('settings.*') ? '#D5DEE7' : '#8592A0' }}; text-decoration:none; padding:6px 14px; letter-spacing:0.08em; text-transform:uppercase; border-bottom: {{ request()->routeIs('settings.*') ? '2px solid #D5DEE7' : '2px solid transparent' }};">
                SETTINGS
            </a>
            @endif
        </div>

        {{-- User / Logout --}}
        <div class="nav-user" style="display:flex; align-items:center; gap:16px;">
            @auth
            <span style="font-family:'Martian Mono',monospace; font-size:11px; color:#8592A0; letter-spacing:0.06em;">
                {{ Auth::user()->name }}
            </span>
            <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                @csrf
                <button type="submit"
                    style="background:transparent; border:1px solid rgba(200,214,229,0.3); color:#D5DEE7; font-family:'Martian Mono',monospace; font-size:10px; font-weight:700; letter-spacing:0.1em; padding:5px 12px; cursor:pointer; text-transform:uppercase;">
                    LOGOUT
                </button>
            </form>
            @endauth
        </div>

    </div>
</nav>
