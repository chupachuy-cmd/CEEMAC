<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Control Escolar') · CEEMAC</title>
    <link rel="icon" type="image/png" href="{{ asset('Logo-CEEMac1-300x259.png') }}">
    <style>
        :root{--bg:#f4f6f9;--card:#fff;--ink:#1f2937;--muted:#64748b;--brand:#15324f;--brand-deep:#10273d;--accent:#0f766e;--accent-soft:#e6f4f1;--line:#e5e7eb;--danger:#b91c1c;--focus:#0f766e}
        *{box-sizing:border-box}
        body{margin:0;font-family:system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif;background:var(--bg);color:var(--ink);font-size:15px;line-height:1.45}
        a{color:var(--accent);text-decoration:none}
        a:hover{text-decoration:underline}
        a:focus-visible,button:focus-visible,input:focus-visible,select:focus-visible,textarea:focus-visible{outline:2px solid var(--focus);outline-offset:2px}
        .site-header{position:sticky;top:0;z-index:40;box-shadow:0 1px 0 rgba(15,23,42,.06)}
        .site-header-top{background:var(--brand);color:#fff}
        .header-inner{max-width:1150px;margin:0 auto;padding:0 16px}
        .site-header-top .header-inner{display:flex;align-items:center;justify-content:space-between;gap:16px;min-height:56px;padding-top:8px;padding-bottom:8px}
        .site-header-top a:focus-visible,.site-header-top button:focus-visible{outline-color:#5eead4}
        .brand{display:flex;align-items:center;gap:11px;color:#fff;text-decoration:none;min-width:0}
        .brand:hover{text-decoration:none}
        .brand-logo-wrap{background:#fff;border-radius:9px;padding:4px 7px;display:flex;align-items:center;flex-shrink:0}
        .brand-logo{height:30px;width:30px;object-fit:contain;display:block}
        .brand-copy{display:flex;flex-direction:column;line-height:1.1;min-width:0}
        .brand-title{font-size:15.5px;font-weight:700;letter-spacing:.2px;white-space:nowrap}
        .brand-subtitle{font-size:10px;text-transform:uppercase;letter-spacing:.14em;color:#a9c1d6;margin-top:3px;font-weight:600;white-space:nowrap}
        .auth-logo{display:block;height:96px;width:auto;margin:0 auto 6px}
        .header-user{display:flex;align-items:center;gap:8px;min-width:0}
        .user-chip{display:flex;align-items:center;gap:9px;padding:3px 10px 3px 4px;border-radius:999px;background:rgba(255,255,255,.08);min-width:0}
        .user-avatar{display:grid;place-items:center;width:30px;height:30px;border-radius:50%;background:var(--accent);color:#fff;font-size:11.5px;font-weight:700;letter-spacing:.02em;flex-shrink:0}
        .user-meta{display:flex;flex-direction:column;line-height:1.15;min-width:0}
        .user-name{font-size:12.5px;font-weight:600;color:#fff;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:170px}
        .user-role{font-size:10.5px;color:#a9c1d6;text-transform:uppercase;letter-spacing:.06em;font-weight:600;white-space:nowrap}
        .site-header-top .header-action{display:inline-flex;align-items:center;min-height:32px;padding:6px 11px;border-radius:7px;border:1px solid rgba(255,255,255,.24);background:transparent;color:#fff;font:inherit;font-size:12.5px;font-weight:600;line-height:1.1;cursor:pointer;text-decoration:none;white-space:nowrap;transition:background-color .15s ease,border-color .15s ease}
        .site-header-top .header-action:hover{background:rgba(255,255,255,.12);text-decoration:none}
        .site-header-top .header-action.logout{border-color:transparent;color:#d7e3ee}
        .site-header-top .header-action.logout:hover{background:rgba(255,255,255,.1);color:#fff}
        .site-header-top form{margin:0;display:flex}
        .site-nav{background:#fff;border-bottom:1px solid var(--line)}
        .nav-inner{display:flex;align-items:stretch;gap:2px;overflow-x:auto;scrollbar-width:none;-webkit-overflow-scrolling:touch}
        .nav-inner::-webkit-scrollbar{display:none}
        .nav-link{position:relative;display:inline-flex;align-items:center;min-height:44px;padding:0 11px;color:#334155;font-size:13.5px;font-weight:600;text-decoration:none;white-space:nowrap;flex-shrink:0;border-radius:6px 6px 0 0;transition:color .15s ease,background-color .15s ease}
        .nav-link:hover{color:var(--accent);background:#f8fafc;text-decoration:none}
        .nav-link.active{color:var(--accent)}
        .nav-link.active::after{content:"";position:absolute;left:11px;right:11px;bottom:0;height:2px;border-radius:2px 2px 0 0;background:var(--accent)}
        .container{max-width:1150px;margin:24px auto;padding:0 16px}
        .card{background:var(--card);border:1px solid var(--line);border-radius:10px;padding:20px;margin-bottom:20px}
        h1{font-size:22px;margin:0 0 14px}h2{font-size:17px;margin:0 0 12px}h3{font-size:15px;margin:0 0 8px}
        table{width:100%;border-collapse:collapse}
        th,td{padding:8px 10px;border-bottom:1px solid var(--line);text-align:left;vertical-align:middle}
        th{font-size:11.5px;text-transform:uppercase;letter-spacing:.04em;color:var(--muted);font-weight:700}
        label{display:block;font-size:12.5px;font-weight:600;margin-bottom:4px}
        input,select,textarea{width:100%;padding:8px 10px;border:1px solid #cfd4dc;border-radius:6px;font:inherit;background:#fff}
        input[readonly]{background:#f3f4f6}
        .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px}
        .grid-3{grid-template-columns:repeat(auto-fit,minmax(160px,1fr))}
        .field{margin-bottom:12px}
        .sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}
        .dropzone{position:relative;border:1.5px dashed #94a3b8;border-radius:9px;background:#f8fafc;transition:border-color .15s ease,background-color .15s ease,box-shadow .15s ease}
        .dropzone:hover{border-color:var(--accent);background:#f0fbf8}
        .dropzone.is-dragover{border-color:var(--accent);background:var(--accent-soft);box-shadow:0 0 0 3px rgba(15,118,110,.14)}
        .dropzone:focus-within{border-color:var(--accent);box-shadow:0 0 0 3px rgba(15,118,110,.18)}
        .dropzone.is-error{border-color:var(--danger);background:#fef2f2}
        .dropzone-trigger{display:flex;align-items:center;gap:12px;padding:14px;cursor:pointer}
        .dropzone-trigger[hidden],.dropzone-selected[hidden]{display:none}
        .dropzone-icon{display:grid;place-items:center;width:38px;height:38px;border-radius:9px;background:#fff;border:1px solid var(--line);color:var(--accent);flex-shrink:0}
        .dropzone-body{display:flex;flex-direction:column;gap:2px;min-width:0}
        .dropzone-title{font-size:13.5px;font-weight:600;color:var(--ink)}
        .dropzone-hint{font-size:12px;color:var(--muted)}
        .dropzone-selected{display:flex;align-items:center;gap:12px;padding:12px 14px}
        .dropzone-thumb{display:grid;place-items:center;width:44px;height:44px;border-radius:8px;background:#fff;border:1px solid var(--line);font-size:10px;font-weight:700;color:var(--accent);overflow:hidden;flex-shrink:0}
        .dropzone-thumb img{width:100%;height:100%;object-fit:cover;display:block}
        .dropzone-file-meta{display:flex;flex-direction:column;gap:2px;min-width:0;flex:1}
        .dropzone-file-name{font-size:13.5px;font-weight:600;color:var(--ink);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .dropzone-file-size{font-size:12px;color:var(--muted)}
        .dropzone-actions{display:flex;gap:6px;flex-shrink:0}
        .dropzone-error{min-height:18px;margin:6px 0 0;font-size:12.5px;color:var(--danger);font-weight:600}
        .dropzone-error:empty{display:none}
        .btn{display:inline-block;padding:8px 14px;border-radius:6px;border:1px solid transparent;background:var(--accent);color:#fff;font:inherit;font-size:14px;cursor:pointer;line-height:1.2}
        .btn:hover{text-decoration:none;filter:brightness(.95)}
        .btn.secondary{background:#fff;color:var(--ink);border-color:#cfd4dc}
        .btn.danger{background:var(--danger)}
        .btn.small{padding:4px 9px;font-size:12px}
        .alert{padding:11px 15px;border-radius:8px;margin-bottom:16px}
        .alert.ok{background:#ecfdf5;border:1px solid #a7f3d0;color:#065f46}
        .alert.err{background:#fef2f2;border:1px solid #fecaca;color:#991b1b}
        .alert.err ul{margin:0;padding-left:18px}
        .badge{display:inline-block;padding:2px 8px;border-radius:999px;font-size:11.5px;font-weight:700}
        .badge.activo,.badge.validado,.badge.acreditado{background:#dcfce7;color:#166534}
        .badge.inactivo,.badge.pendiente{background:#fef9c3;color:#854d0e}
        .badge.egresado,.badge.entregado{background:#e0f2fe;color:#075985}
        .badge.no_acreditado,.badge.baja{background:#fee2e2;color:#991b1b}
        .muted{color:var(--muted);font-size:13px}
        .stat{font-size:28px;font-weight:700;color:var(--brand)}
        .actions{display:flex;gap:8px;flex-wrap:wrap;align-items:center}
        .actions form{margin:0}
        .filters{display:flex;gap:10px;align-items:flex-end;flex-wrap:wrap}
        .filters .field{min-width:260px;margin:0}
        .pager{display:flex;gap:12px;align-items:center;margin-top:14px;font-size:13px}
        .two-col{display:grid;grid-template-columns:2fr 1fr;gap:20px}
        @media(max-width:820px){
            .two-col{grid-template-columns:1fr}
        }
        @media(max-width:640px){
            .site-header-top .header-inner{gap:10px}
            .brand-subtitle{display:none}
            .user-chip{padding:3px;background:transparent}
            .user-meta{display:none}
            .site-header-top .header-action{padding:6px 9px}
            .nav-link{padding:0 10px;font-size:13px}
            .dropzone-selected{flex-wrap:wrap}
            .dropzone-actions{width:100%;justify-content:flex-end}
        }
        @media(prefers-reduced-motion:reduce){
            .btn,.nav-link,.site-header-top .header-action,.dropzone{transition:none}
        }
        .empty{padding:18px;color:var(--muted);text-align:center}
        .nowrap{white-space:nowrap}
    </style>
</head>
<body>
    @php
        $usuarioActual = auth()->user();
        $rolActual = $usuarioActual?->getRoleNames()->first();
        $rolLegible = match ($rolActual) {
            'admin' => 'Administrador',
            'docente' => 'Docente',
            'alumno' => 'Alumno',
            default => $rolActual ? ucfirst($rolActual) : null,
        };
        $iniciales = $usuarioActual
            ? collect(preg_split('/\s+/', trim($usuarioActual->name)))
                ->filter()
                ->take(2)
                ->map(fn (string $parte) => mb_strtoupper(mb_substr($parte, 0, 1)))
                ->implode('')
            : '';
    @endphp

    <header class="site-header">
        <div class="site-header-top">
            <div class="header-inner">
                <a href="{{ route('dashboard') }}" class="brand">
                    <span class="brand-logo-wrap">
                        <img src="{{ asset('Logo-CEEMac1-300x259.png') }}" alt="C.E.E.M.A.C." class="brand-logo">
                    </span>
                    <span class="brand-copy">
                        <span class="brand-title">Control Escolar</span>
                        <span class="brand-subtitle">C.E.E.M.A.C.</span>
                    </span>
                </a>

                @auth
                    <div class="header-user">
                        <div class="user-chip" title="{{ $usuarioActual->name }}{{ $rolLegible ? ' · '.$rolLegible : '' }}">
                            <span class="user-avatar" aria-hidden="true">{{ $iniciales }}</span>
                            <span class="user-meta">
                                <span class="user-name">{{ $usuarioActual->name }}</span>
                                @if ($rolLegible)
                                    <span class="user-role">{{ $rolLegible }}</span>
                                @endif
                            </span>
                        </div>
                        <a class="header-action" href="{{ route('profile.edit') }}">Mi perfil</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="header-action logout" type="submit">Salir</button>
                        </form>
                    </div>
                @endauth
            </div>
        </div>

        @auth
            <nav class="site-nav" aria-label="Navegación principal">
                <div class="header-inner nav-inner">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                       href="{{ route('dashboard') }}"
                       @if (request()->routeIs('dashboard')) aria-current="page" @endif>Panel</a>

                    @role('admin')
                        <a class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}"
                           href="{{ route('students.index') }}"
                           @if (request()->routeIs('students.*')) aria-current="page" @endif>Alumnos</a>
                        <a class="nav-link {{ request()->routeIs('history.*') ? 'active' : '' }}"
                           href="{{ route('history.index') }}"
                           @if (request()->routeIs('history.*')) aria-current="page" @endif>Historial</a>
                        <a class="nav-link {{ request()->routeIs('periods.*') ? 'active' : '' }}"
                           href="{{ route('periods.index') }}"
                           @if (request()->routeIs('periods.*')) aria-current="page" @endif>Periodos</a>
                        <a class="nav-link {{ request()->routeIs('subjects.*') ? 'active' : '' }}"
                           href="{{ route('subjects.index') }}"
                           @if (request()->routeIs('subjects.*')) aria-current="page" @endif>Materias</a>
                        <a class="nav-link {{ request()->routeIs('groups.*') ? 'active' : '' }}"
                           href="{{ route('groups.index') }}"
                           @if (request()->routeIs('groups.*')) aria-current="page" @endif>Grupos</a>
                        <a class="nav-link {{ request()->routeIs('courses.*', 'grades.*') ? 'active' : '' }}"
                           href="{{ route('courses.index') }}"
                           @if (request()->routeIs('courses.*', 'grades.*')) aria-current="page" @endif>Cursos</a>
                        <a class="nav-link {{ request()->routeIs('document-requirements.*') ? 'active' : '' }}"
                           href="{{ route('document-requirements.index') }}"
                           @if (request()->routeIs('document-requirements.*')) aria-current="page" @endif>Documentos requeridos</a>
                    @endrole

                    @role('docente')
                        <a class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}"
                           href="{{ route('students.index') }}"
                           @if (request()->routeIs('students.*')) aria-current="page" @endif>Alumnos</a>
                        <a class="nav-link {{ request()->routeIs('history.*') ? 'active' : '' }}"
                           href="{{ route('history.index') }}"
                           @if (request()->routeIs('history.*')) aria-current="page" @endif>Historial</a>
                    @endrole

                    @role('alumno')
                        <a class="nav-link {{ request()->routeIs('history.*') ? 'active' : '' }}"
                           href="{{ route('history.index') }}"
                           @if (request()->routeIs('history.*')) aria-current="page" @endif>Mi kardex</a>
                        @if ($usuarioActual->student)
                            <a class="nav-link {{ request()->routeIs('students.show') ? 'active' : '' }}"
                               href="{{ route('students.show', $usuarioActual->student) }}"
                               @if (request()->routeIs('students.show')) aria-current="page" @endif>Mis documentos</a>
                        @endif
                    @endrole
                </div>
            </nav>
        @endauth
    </header>

    <main class="container">
        @if (session('status'))
            <div class="alert ok">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert err">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
