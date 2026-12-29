<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>OptiVision ERP — @yield('title','Dashboard')</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;1,400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.datatables.net/2.0.3/css/dataTables.tailwindcss.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
<style>
:root{
  --c-primary:#0ea5e9;--c-primary-d:#0284c7;--c-primary-l:#e0f2fe;
  --c-teal:#14b8a6;--c-teal-l:#ccfbf1;
  --c-green:#22c55e;--c-green-l:#dcfce7;
  --c-orange:#f97316;--c-orange-l:#fff7ed;
  --c-red:#ef4444;--c-red-l:#fef2f2;
  --c-purple:#8b5cf6;
  --bg:#f0f5fa;--surface:#fff;--surface-2:#f8fafc;
  --border:#e2e8f0;--border-focus:#0ea5e9;
  --text-1:#0f172a;--text-2:#475569;--text-3:#94a3b8;
  --sidebar-w:240px;--sidebar-w-c:68px;--header-h:60px;--nav-h:64px;
  --radius-sm:8px;--radius-md:12px;--radius-lg:16px;--radius-xl:24px;
  --shadow-sm:0 1px 3px rgba(0,0,0,.06),0 1px 2px rgba(0,0,0,.04);
  --shadow-md:0 4px 16px rgba(0,0,0,.08),0 1px 4px rgba(0,0,0,.04);
  --shadow-lg:0 12px 40px rgba(0,0,0,.12),0 4px 12px rgba(0,0,0,.06);
  --shadow-glow:0 0 0 3px rgba(14,165,233,.2);
  --font-display:'Sora',sans-serif;--font-body:'DM Sans',sans-serif;
  --transition:all .2s cubic-bezier(.4,0,.2,1);--transition-s:all .15s cubic-bezier(.4,0,.2,1);
}
[data-theme="light"]{
  --text-1:#000000;--text-2:#1e293b;--text-3:#475569;
}
[data-theme="dark"]{
  --bg:#0f172a;--surface:#1e293b;--surface-2:#334155;--border:#334155;
  --text-1:#f8fafc;--text-2:#cbd5e1;--text-3:#64748b;
  --shadow-sm:0 1px 2px rgba(0,0,0,.5);--shadow-md:0 10px 15px -3px rgba(0,0,0,.5);
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
html{font-size:14px;-webkit-tap-highlight-color:transparent;}
body{font-family:var(--font-body);background:var(--bg);color:var(--text-1);min-height:100vh;overflow-x:hidden;transition:background .3s,color .3s;}
a{text-decoration:none;color:inherit;}
button{cursor:pointer;border:none;background:none;font-family:inherit;}
input,select,textarea{font-family:inherit;outline:none;}
img{display:block;max-width:100%;}
*{-webkit-font-smoothing:antialiased;}
::-webkit-scrollbar{width:4px;height:4px;}
::-webkit-scrollbar-track{background:transparent;}
::-webkit-scrollbar-thumb{background:var(--border);border-radius:99px;}

/* ── APP SHELL ── */
.app{display:flex;height:100vh;overflow:hidden;}

/* ── SIDEBAR ── */
.sidebar{width:var(--sidebar-w);min-width:var(--sidebar-w);background:var(--surface);border-right:1px solid var(--border);display:flex;flex-direction:column;transition:var(--transition);overflow:hidden;z-index:200;box-shadow:var(--shadow-sm);}
.sidebar.collapsed{width:var(--sidebar-w-c);min-width:var(--sidebar-w-c);}
.sidebar-logo{height:var(--header-h);display:flex;align-items:center;gap:10px;padding:0 16px;border-bottom:1px solid var(--border);flex-shrink:0;}
.logo-icon{width:36px;height:36px;background:linear-gradient(135deg,var(--c-primary),var(--c-teal));border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;box-shadow:0 2px 8px rgba(14,165,233,.3);}
.logo-text{font-family:var(--font-display);font-weight:700;font-size:15px;color:var(--text-1);white-space:nowrap;overflow:hidden;}
.logo-sub{font-size:10px;color:var(--text-3);font-weight:400;display:block;}
.sidebar-nav{flex:1;overflow-y:auto;padding:8px 0;}
.nav-section{padding:8px 16px 4px;}
.nav-section-label{font-size:10px;font-weight:600;text-transform:uppercase;letter-spacing:.08em;color:var(--text-3);white-space:nowrap;overflow:hidden;transition:var(--transition);}
.sidebar.collapsed .nav-section-label{opacity:0;}
.nav-item{display:flex;align-items:center;gap:10px;padding:9px 14px;margin:1px 8px;border-radius:var(--radius-sm);color:var(--text-2);font-size:13.5px;font-weight:500;cursor:pointer;transition:var(--transition-s);white-space:nowrap;position:relative;}
.nav-item:hover{background:var(--bg);color:var(--text-1);}
.nav-item.active{background:var(--c-primary-l);color:var(--c-primary-d);font-weight:600;box-shadow:inset 4px 0 0 -2px var(--c-primary);}
[data-theme="dark"] .nav-item.active{background:rgba(14,165,233,.1);color:var(--c-primary);box-shadow:inset 4px 0 0 -2px var(--c-primary), 0 0 15px rgba(14,165,233,.1);}
.nav-item.active .nav-icon{background:var(--c-primary);color:#fff;box-shadow:0 4px 10px rgba(14,165,233,.4);}
.nav-label{overflow:hidden;transition:var(--transition);}
.sidebar.collapsed .nav-label{width:0;opacity:0;}
.nav-badge{margin-left:auto;background:var(--c-orange);color:#fff;font-size:10px;font-weight:700;padding:1px 6px;border-radius:99px;flex-shrink:0;}
.sidebar.collapsed .nav-badge{display:none;}
.sidebar-footer{border-top:1px solid var(--border);padding:12px;}
.user-card{display:flex;align-items:center;gap:10px;padding:8px;border-radius:var(--radius-md);cursor:pointer;transition:var(--transition-s);}
.user-card:hover{background:var(--bg);}
.avatar{width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,var(--c-primary),var(--c-purple));display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;color:#fff;flex-shrink:0;}
.user-info{overflow:hidden;min-width:0;}
.user-name{font-size:13px;font-weight:600;color:var(--text-1);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.user-role{font-size:11px;color:var(--text-3);}
.sidebar.collapsed .user-info{display:none;}

/* ── MAIN ── */
.main{flex:1;display:flex;flex-direction:column;min-width:0;overflow:hidden;}
.header{height:var(--header-h);background:var(--surface);border-bottom:1px solid var(--border);display:flex;align-items:center;gap:12px;padding:0 20px;flex-shrink:0;z-index:100;}
.header-collapse-btn{width:32px;height:32px;border-radius:var(--radius-sm);display:flex;align-items:center;justify-content:center;font-size:18px;color:var(--text-2);transition:var(--transition-s);flex-shrink:0;}
.header-collapse-btn:hover{background:var(--bg);color:var(--text-1);}
.header-search{flex:1;max-width:380px;position:relative;}
.header-search input{width:100%;background:var(--bg);border:1.5px solid var(--border);border-radius:var(--radius-xl);padding:7px 14px 7px 36px;font-size:13px;color:var(--text-1);transition:var(--transition-s);}
.header-search input:focus{border-color:var(--border-focus);background:var(--surface);box-shadow:var(--shadow-glow);}
.header-search input::placeholder{color:var(--text-3);}
.search-icon{position:absolute;left:11px;top:50%;transform:translateY(-50%);font-size:14px;color:var(--text-3);}
.header-right{display:flex;align-items:center;gap:8px;margin-left:auto;}
.header-btn{width:36px;height:36px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:17px;color:var(--text-2);transition:var(--transition-s);position:relative;background:var(--bg);}
.header-btn:hover{background:var(--border);color:var(--text-1);}
.notif-dot{position:absolute;top:6px;right:6px;width:8px;height:8px;background:var(--c-red);border-radius:50%;border:2px solid var(--surface);}
.theme-toggle{background:var(--bg);border:1.5px solid var(--border);border-radius:99px;padding:4px 12px;font-size:12px;font-weight:500;color:var(--text-2);cursor:pointer;transition:var(--transition-s);white-space:nowrap;}
.theme-toggle:hover{border-color:var(--c-primary);color:var(--c-primary);}
.content{flex:1;overflow-y:auto;padding:24px;}
.page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:12px;}
.page-title{font-family:var(--font-display);font-size:20px;font-weight:700;color:var(--text-1);}
.page-sub{font-size:13px;color:var(--text-3);margin-top:2px;}

/* ── COMPONENTS ── */
.card{background:var(--surface);border-radius:var(--radius-lg);border:1px solid var(--border);box-shadow:var(--shadow-sm);overflow:hidden;transition:var(--transition-s);}
.card-pad{padding:20px;}
.card:hover{box-shadow:var(--shadow-md);}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;padding:9px 18px;border-radius:var(--radius-md);font-size:13px;font-weight:600;transition:var(--transition-s);white-space:nowrap;min-height:40px;cursor:pointer;}
.btn-primary{background:var(--c-primary);color:#fff;}
.btn-primary:hover{background:var(--c-primary-d);transform:translateY(-1px);box-shadow:0 4px 12px rgba(14,165,233,.35);}
.btn-teal{background:var(--c-teal);color:#fff;}
.btn-teal:hover{background:#0d9488;transform:translateY(-1px);}
.btn-ghost{background:var(--bg);color:var(--text-2);border:1.5px solid var(--border);}
.btn-ghost:hover{border-color:var(--c-primary);color:var(--c-primary);background:var(--c-primary-l);}
.btn-sm{padding:6px 12px;font-size:12px;min-height:32px;}
.btn-lg{padding:13px 28px;font-size:15px;min-height:50px;border-radius:var(--radius-xl);}
.btn-green{background:var(--c-green);color:#fff;}
.btn-green:hover{background:#16a34a;}
.btn-red{background:var(--c-red);color:#fff;}
.btn-orange{background:var(--c-orange);color:#fff;}
.badge{display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:99px;font-size:11px;font-weight:600;}
.badge-green{background:var(--c-green-l);color:#15803d;}
.badge-orange{background:var(--c-orange-l);color:#c2410c;}
.badge-red{background:var(--c-red-l);color:#b91c1c;}
.badge-blue{background:var(--c-primary-l);color:var(--c-primary-d);}
.badge-teal{background:var(--c-teal-l);color:#0f766e;}
.badge-gray{background:var(--bg);color:var(--text-2);}

/* ── TABLE ── */
.table-wrap{overflow-x:auto;}
.erp-table{width:100%;border-collapse:collapse;}
.erp-table thead tr{border-bottom:2px solid var(--border);}
.erp-table thead th{padding:10px 14px;text-align:left;font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.06em;color:var(--text-3);white-space:nowrap;}
.erp-table tbody tr{border-bottom:1px solid var(--border);transition:var(--transition-s);}
.erp-table tbody tr:hover{background:var(--bg);}
.erp-table tbody td{padding:12px 14px;font-size:13px;color:var(--text-2);}
.erp-table tbody td:first-child{font-weight:500;color:var(--text-1);}
.cell-link{color:var(--c-primary);font-weight:600;cursor:pointer;}
.cell-link:hover{text-decoration:underline;}

/* ── INPUT ── */
.field{margin-bottom:14px;}
.field label{display:block;font-size:11px;font-weight:600;color:var(--text-2);margin-bottom:5px;text-transform:uppercase;letter-spacing:.04em;}
.field input,.field select,.field textarea{width:100%;background:var(--bg);border:1.5px solid var(--border);border-radius:var(--radius-md);padding:10px 14px;font-size:13.5px;color:var(--text-1);transition:var(--transition-s);min-height:44px;}
.field input:focus,.field select:focus,.field textarea:focus{border-color:var(--border-focus);background:var(--surface);box-shadow:var(--shadow-glow);}
.field input::placeholder{color:var(--text-3);}
.input-group{display:grid;grid-template-columns:1fr 1fr;gap:12px;}
.content input,
.content select,
.content textarea{color:var(--text-1);}
[data-theme="dark"] .content input,
[data-theme="dark"] .content select,
[data-theme="dark"] .content textarea{color:var(--text-1);caret-color:var(--text-1);}

/* ── ALERT ── */
.alert{padding:12px 16px;border-radius:var(--radius-md);font-size:13px;font-weight:500;margin-bottom:16px;display:flex;align-items:center;gap:8px;}
.alert-success{background:var(--c-green-l);color:#15803d;border:1px solid #bbf7d0;}
.alert-error{background:var(--c-red-l);color:#b91c1c;border:1px solid #fecaca;}
.alert-info{background:var(--c-primary-l);color:var(--c-primary-d);border:1px solid #bae6fd;}

/* ── KPI CARDS ── */
.kpi-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:20px;}
.kpi-card{background:var(--surface);border-radius:var(--radius-lg);border:1px solid var(--border);padding:20px;box-shadow:var(--shadow-sm);display:flex;flex-direction:column;gap:12px;transition:var(--transition-s);cursor:default;position:relative;overflow:hidden;}
.kpi-card::before{content:'';position:absolute;inset:0;opacity:.04;background:var(--kpi-color,var(--c-primary));}
.kpi-card:hover{box-shadow:var(--shadow-md);transform:translateY(-2px);}
.kpi-header{display:flex;align-items:center;justify-content:space-between;}
.kpi-icon{width:44px;height:44px;border-radius:var(--radius-md);display:flex;align-items:center;justify-content:center;font-size:20px;background:var(--kpi-bg,var(--c-primary-l));}
.kpi-value{font-family:var(--font-display);font-size:26px;font-weight:700;color:var(--text-1);line-height:1;}
.kpi-label{font-size:12px;color:var(--text-3);font-weight:500;text-transform:uppercase;letter-spacing:.05em;}
.kpi-link{font-size:11px;color:var(--c-primary);margin-top:2px;display:inline-block;}

/* ── QUICK ACTIONS ── */
.quick-actions{display:grid;grid-template-columns:repeat(4,1fr);gap:10px;}
.qa-btn{background:var(--surface);border:1.5px solid var(--border);border-radius:var(--radius-lg);padding:16px 12px;display:flex;flex-direction:column;align-items:center;gap:8px;cursor:pointer;transition:var(--transition-s);font-size:12px;font-weight:600;color:var(--text-2);}
.qa-btn:hover{border-color:var(--c-primary);color:var(--c-primary);background:var(--c-primary-l);transform:translateY(-2px);box-shadow:var(--shadow-md);}
.qa-icon{font-size:24px;}

/* ── ACTIVITY ── */
.activity-item{display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid var(--border);}
.activity-item:last-child{border-bottom:none;}
.activity-dot{width:36px;height:36px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:15px;flex-shrink:0;}

/* ── PENDING ITEM ── */
.pending-item{display:flex;align-items:center;gap:10px;padding:12px;border-radius:var(--radius-md);background:var(--bg);cursor:pointer;transition:var(--transition-s);margin-bottom:8px;}
.pending-item:hover{background:var(--c-orange-l);}
.pending-info{flex:1;min-width:0;}
.pending-name{font-size:13px;font-weight:600;}
.pending-detail{font-size:11px;color:var(--text-3);}
.pending-amount{font-family:var(--font-display);font-weight:700;color:var(--c-orange);font-size:14px;}

/* ── PROGRESS ── */
.progress-bar{height:6px;background:var(--border);border-radius:99px;overflow:hidden;}
.progress-fill{height:100%;border-radius:99px;background:linear-gradient(90deg,var(--c-primary),var(--c-teal));transition:width .5s ease;}

/* ── MOBILE NAV ── */
.mobile-nav{display:none;position:fixed;bottom:0;left:0;right:0;background:var(--surface);border-top:1px solid var(--border);z-index:300;padding:6px 0 max(6px,env(safe-area-inset-bottom));}
.mobile-nav-inner{display:flex;justify-content:space-around;}
.mob-nav-item{flex:1;display:flex;flex-direction:column;align-items:center;gap:3px;padding:6px 4px;cursor:pointer;color:var(--text-3);font-size:10px;font-weight:600;transition:var(--transition-s);border-radius:var(--radius-md);}
.mob-nav-item.active{color:var(--c-primary);}
.mob-nav-icon{font-size:22px;}
.fab{display:none;position:fixed;bottom:80px;right:20px;width:56px;height:56px;border-radius:50%;background:var(--c-primary);color:#fff;font-size:26px;align-items:center;justify-content:center;box-shadow:0 6px 24px rgba(14,165,233,.45);z-index:250;transition:var(--transition-s);}
.fab:hover{transform:scale(1.08);}

/* ── TOAST ── */
.toast-container{position:fixed;top:20px;right:20px;z-index:1000;display:flex;flex-direction:column;gap:8px;pointer-events:none;}
.toast{background:var(--surface);border:1.5px solid var(--border);border-radius:var(--radius-md);padding:12px 16px;box-shadow:var(--shadow-lg);display:flex;align-items:center;gap:10px;font-size:13px;font-weight:500;min-width:280px;animation:slideIn .3s ease;pointer-events:auto;}
@keyframes slideIn{from{opacity:0;transform:translateX(40px);}}
.toast.success{border-left:4px solid var(--c-green);}
.toast.error{border-left:4px solid var(--c-red);}
.toast.info{border-left:4px solid var(--c-primary);}

/* ── MISC ── */
.divider{height:1px;background:var(--border);margin:16px 0;}
.section-title{font-family:var(--font-display);font-size:14px;font-weight:600;margin-bottom:14px;}

/* ── SELECT2 overrides ── */
.select2-container .select2-selection--single{height:44px;padding:0;background:var(--bg);border:1.5px solid var(--border);border-radius:var(--radius-md);}
.select2-container--default .select2-selection--single .select2-selection__rendered{line-height:42px;padding-left:14px;color:var(--text-1);font-size:13.5px;}
.select2-container--default .select2-selection--single .select2-selection__arrow{height:44px;}
.select2-container--default.select2-container--focus .select2-selection--single{border-color:var(--border-focus);box-shadow:var(--shadow-glow);}
.select2-dropdown{border:1.5px solid var(--border);border-radius:var(--radius-md);box-shadow:var(--shadow-lg);}
.select2-search--dropdown .select2-search__field{border:1.5px solid var(--border);border-radius:var(--radius-sm);padding:6px 10px;}
.select2-results__option--highlighted{background:var(--c-primary) !important;}
[data-theme="dark"] .select2-dropdown{background:var(--surface);border-color:var(--border);}
[data-theme="dark"] .select2-results__option{color:var(--text-1);}
[data-theme="dark"] .select2-search--dropdown .select2-search__field{background:var(--surface-2);color:var(--text-1);}
[data-theme="dark"] input[type="date"]::-webkit-calendar-picker-indicator{filter:invert(1);}
.dt-search input,.dataTables_filter input{background:var(--bg)!important;color:var(--text-1)!important;border:1.5px solid var(--border)!important;border-radius:10px!important;}

/* ── RESPONSIVE ── */
@media(max-width:1100px){.kpi-grid{grid-template-columns:repeat(2,1fr);}.quick-actions{grid-template-columns:repeat(2,1fr);}}
@media(max-width:640px){
  .sidebar{position:fixed;left:-100%;top:0;bottom:0;box-shadow:var(--shadow-lg);}
  .sidebar.mobile-open{left:0;}
  .content{padding:16px;padding-bottom:calc(var(--nav-h) + 16px);}
  .mobile-nav{display:block;}
  .fab{display:flex;}
  .kpi-grid{grid-template-columns:1fr 1fr;gap:10px;}
  .kpi-value{font-size:20px;}
  .header-search{display:none;}
  .page-title{font-size:17px;}
  .input-group{grid-template-columns:1fr;}
  .header-right{gap:6px;flex-wrap:wrap;justify-content:flex-end;}
  .header-right .btn{padding:6px 10px;min-height:34px;}
  .theme-toggle{padding:4px 8px;}
}

/* ── PRINT ── */
@media print{.sidebar,.header,.mobile-nav,.fab,.toast-container{display:none!important;}.content{padding:0!important;}.main{overflow:visible!important;}.app{display:block;height:auto;}}

/* ── SEARCH RESULTS ── */
.search-results-dropdown {
  position: absolute; top: 100%; left: 0; right: 0; background: var(--surface);
  border: 1px solid var(--border); border-radius: var(--radius-md);
  margin-top: 8px; box-shadow: var(--shadow-lg); z-index: 1000;
  max-height: 400px; overflow-y: auto; display: none;
}
.search-res-group { padding: 8px 0; border-bottom: 1px solid var(--border); }
.search-res-group:last-child { border-bottom: none; }
.search-res-label { font-size: 10px; font-weight: 700; text-transform: uppercase; color: var(--text-3); padding: 4px 16px; letter-spacing: .05em; }
.search-res-item { display: flex; align-items: center; gap: 12px; padding: 8px 16px; transition: var(--transition-s); cursor: pointer; }
.search-res-item:hover { background: var(--bg); }
.search-res-icon { width: 32px; height: 32px; border-radius: 8px; background: var(--bg); display: flex; align-items: center; justify-content: center; font-size: 14px; }
.search-res-info { flex: 1; min-width: 0; }
.search-res-title { font-size: 13px; font-weight: 600; color: var(--text-1); }
.search-res-sub { font-size: 11px; color: var(--text-3); }
[data-theme="dark"] .search-results-dropdown { background: #1e293b; border-color: #334155; }

/* ── ANIMATIONS ── */
@keyframes fadeSlideUp{from{opacity:0;transform:translateY(12px);}to{opacity:1;transform:none;}}
.animate-in{animation:fadeSlideUp .3s ease forwards;}
.nav-dropdown-content.show { display: block !important; }
</style>
@stack('styles')
@if(request()->routeIs('reports.*', 'financial-reports.*', 'accounts.*', 'accounting.*', 'party.*', 'cash-bank.*', 'petty-cash.*', 'vouchers.*', 'payment-vouchers.*', 'card-reconciliations.*', 'expenses.*', 'financial-years.*'))
@include('layouts.account-mobile')
@endif
</head>
<body>

<div class="toast-container" id="toastContainer"></div>

<div class="app">

  {{-- ══ SIDEBAR ══ --}}
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
      <div class="logo-icon">👁️</div>
      <div class="logo-text">
        OptiVision
        <span class="logo-sub">ERP System</span>
      </div>
    </div>

    @php
      $canModule = fn (string $module, string $action = 'view') => auth()->user()?->hasPermission($module, $action) ?? false;
      $isAdmin = (auth()->user()?->role ?? 'user') === 'admin';
    @endphp
    <nav class="sidebar-nav">
      <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <div class="nav-icon">🏠</div><span class="nav-label">Dashboard</span>
      </a>
      @if($canModule('Sales Order'))
      <a href="{{ route('sales.orders.create') }}" class="nav-item {{ request()->routeIs('sales.orders.create') ? 'active' : '' }}">
        <div class="nav-icon">🛒</div><span class="nav-label">New Order</span>
      </a>
      <a href="{{ route('sales.index') }}" class="nav-item {{ request()->routeIs('sales.index') ? 'active' : '' }}">
        <div class="nav-icon">🧾</div><span class="nav-label">Sales / Invoices</span>
      </a>
      @endif
      @if($canModule('POS'))
      <a href="{{ route('sales.pos') }}" class="nav-item {{ request()->routeIs('sales.pos') ? 'active' : '' }}">
        <div class="nav-icon">💳</div><span class="nav-label">POS Billing</span>
      </a>
      @endif
      @if($canModule('Customer Master'))
      <a href="{{ route('customers.index') }}" class="nav-item {{ request()->routeIs('customers.*') ? 'active' : '' }}">
        <div class="nav-icon">👥</div><span class="nav-label">Customers</span>
      </a>
      <a href="{{ route('prescriptions.index') }}" class="nav-item {{ request()->routeIs('prescriptions.*') ? 'active' : '' }}">
        <div class="nav-icon">📋</div><span class="nav-label">Prescriptions</span>
      </a>
      @endif

      @if($canModule('Inventory') || $canModule('Purchase') || $canModule('Supplier Master'))
      <div class="nav-item-dropdown" style="margin-top:16px;">
        <div class="nav-item {{ request()->routeIs('products.*') || request()->routeIs('purchases.*') || request()->routeIs('suppliers.*') || request()->routeIs('inventory.*') ? 'active' : '' }}" onclick="this.nextElementSibling.classList.toggle('show')">
          <div class="nav-icon">👓</div><span class="nav-label">Inventory</span>
          <span style="margin-left:auto;font-size:10px;">▼</span>
        </div>
        <div class="nav-dropdown-content {{ request()->routeIs('products.*') || request()->routeIs('purchases.*') || request()->routeIs('suppliers.*') || request()->routeIs('inventory.*') ? 'show' : '' }}" style="padding-left: 20px; display: none;">
          <a href="{{ route('products.index') }}" class="nav-item {{ request()->routeIs('products.*') ? 'active' : '' }}" style="font-size: 12px; margin-left: 15px;">
            <div class="nav-icon" style="font-size: 10px;">👓</div><span class="nav-label">Products</span>
          </a>
          <a href="{{ route('purchases.index') }}" class="nav-item {{ request()->routeIs('purchases.*') ? 'active' : '' }}" style="font-size: 12px; margin-left: 15px;">
            <div class="nav-icon" style="font-size: 10px;">📦</div><span class="nav-label">Purchases</span>
          </a>
          <a href="{{ route('suppliers.index') }}" class="nav-item {{ request()->routeIs('suppliers.*') ? 'active' : '' }}" style="font-size: 12px; margin-left: 15px;">
            <div class="nav-icon" style="font-size: 10px;">🏭</div><span class="nav-label">Suppliers</span>
          </a>
          <a href="{{ route('inventory.adjustments') }}" class="nav-item {{ request()->routeIs('inventory.adjustments') ? 'active' : '' }}" style="font-size: 12px; margin-left: 15px;">
            <div class="nav-icon" style="font-size: 10px;">⚖️</div><span class="nav-label">Stock Adjustments</span>
          </a>
          <a href="{{ route('inventory.transfers.create_out') }}" class="nav-item {{ request()->routeIs('inventory.transfers.create_out') ? 'active' : '' }}" style="font-size: 12px; margin-left: 15px;">
            <div class="nav-icon" style="font-size: 10px;">📤</div><span class="nav-label">Transfer OUT</span>
          </a>
          <a href="{{ route('inventory.transfers.create_in') }}" class="nav-item {{ request()->routeIs('inventory.transfers.create_in') ? 'active' : '' }}" style="font-size: 12px; margin-left: 15px;">
            <div class="nav-icon" style="font-size: 10px;">📥</div><span class="nav-label">Transfer IN</span>
          </a>
          <a href="{{ route('inventory.transfers.index') }}" class="nav-item {{ request()->routeIs('inventory.transfers.index') || request()->routeIs('inventory.transfers.show') ? 'active' : '' }}" style="font-size: 12px; margin-left: 15px;">
            <div class="nav-icon" style="font-size: 10px;">📜</div><span class="nav-label">Transfer History</span>
          </a>
        </div>
      </div>
      @endif

      @if($canModule('Sales Order') || $canModule('Reports'))
      <div class="nav-item-dropdown" style="margin-top:8px;">
        <div class="nav-item {{ request()->routeIs('sales.returns*') || request()->routeIs('reports.pending-orders') || request()->routeIs('lab-jobs.*') ? 'active' : '' }}" onclick="this.nextElementSibling.classList.toggle('show')">
          <div class="nav-icon">🔬</div><span class="nav-label">Clinical</span>
          <span style="margin-left:auto;font-size:10px;">▼</span>
        </div>
        <div class="nav-dropdown-content {{ request()->routeIs('sales.returns*') || request()->routeIs('reports.pending-orders') || request()->routeIs('lab-jobs.*') ? 'show' : '' }}" style="padding-left: 20px; display: none;">
          <a href="{{ route('sales.returns') }}" class="nav-item {{ request()->routeIs('sales.returns*') ? 'active' : '' }}" style="font-size: 12px; margin-left: 15px;">
            <div class="nav-icon" style="font-size: 10px;">↩</div><span class="nav-label">Sales Returns</span>
          </a>
          <a href="{{ route('reports.pending-orders') }}" class="nav-item {{ request()->routeIs('reports.pending-orders') ? 'active' : '' }}" style="font-size: 12px; margin-left: 15px;">
            <div class="nav-icon" style="font-size: 10px;">⏳</div><span class="nav-label">Pending Orders</span>
          </a>
          <a href="{{ route('lab-jobs.index') }}" class="nav-item {{ request()->routeIs('lab-jobs.*') ? 'active' : '' }}" style="font-size: 12px; margin-left: 15px;">
            <div class="nav-icon" style="font-size: 10px;">🔬</div><span class="nav-label">Lab Jobs</span>
            @php $pendingLab = \App\Models\LabJob::whereNot('status','delivered')->count(); @endphp
            @if($pendingLab > 0)<span class="nav-badge">{{ $pendingLab }}</span>@endif
          </a>
        </div>
      </div>
      @endif

      @if($canModule('Reports') || $canModule('Financial Reports'))
      <div class="nav-item-dropdown" style="margin-top:8px;">
        <div class="nav-item {{ request()->is('reports*') ? 'active' : '' }}" onclick="this.nextElementSibling.classList.toggle('show')">
          <div class="nav-icon">📊</div><span class="nav-label">Reports</span>
          <span style="margin-left:auto;font-size:10px;">▼</span>
        </div>
        <div class="nav-dropdown-content {{ request()->is('reports*') ? 'show' : '' }}" style="padding-left: 20px; display: none;">
          <a href="{{ route('financial-reports.show','trial-balance') }}" class="nav-item {{ request()->routeIs('financial-reports.*') ? 'active' : '' }}" style="font-size: 12px; margin-left: 15px;">
            <div class="nav-icon" style="font-size: 10px;">📚</div><span class="nav-label">Financial Reports</span>
          </a>
          <a href="{{ route('reports.sales.register') }}" class="nav-item {{ request()->routeIs('reports.sales.register') ? 'active' : '' }}" style="font-size: 12px; margin-left: 15px;">
            <div class="nav-icon" style="font-size: 10px;">•</div><span class="nav-label">Sales Register</span>
          </a>
          <a href="{{ route('reports.sales.daily-details') }}" class="nav-item {{ request()->routeIs('reports.sales.daily-details') ? 'active' : '' }}" style="font-size: 12px; margin-left: 15px;">
            <div class="nav-icon" style="font-size: 10px;">•</div><span class="nav-label">Daily Detailed Sales Report</span>
          </a>
          <a href="{{ route('reports.sales.summary') }}" class="nav-item {{ request()->routeIs('reports.sales.summary') ? 'active' : '' }}" style="font-size: 12px; margin-left: 15px;">
            <div class="nav-icon" style="font-size: 10px;">•</div><span class="nav-label">Sales Summary Report</span>
          </a>
          <a href="{{ route('reports.sales.items') }}" class="nav-item {{ request()->routeIs('reports.sales.items') ? 'active' : '' }}" style="font-size: 12px; margin-left: 15px;">
            <div class="nav-icon" style="font-size: 10px;">•</div><span class="nav-label">Sales Report By Item</span>
          </a>
          <a href="{{ route('reports.sales.collections') }}" class="nav-item {{ request()->routeIs('reports.sales.collections') ? 'active' : '' }}" style="font-size: 12px; margin-left: 15px;">
            <div class="nav-icon" style="font-size: 10px;">•</div><span class="nav-label">Sales Report By Collection</span>
          </a>
          <a href="{{ route('reports.sales.outstanding') }}" class="nav-item {{ request()->routeIs('reports.sales.outstanding') ? 'active' : '' }}" style="font-size: 12px; margin-left: 15px;">
            <div class="nav-icon" style="font-size: 10px;">•</div><span class="nav-label">Outstanding Invoice Report</span>
          </a>
          <a href="{{ route('reports.sales.item-collections') }}" class="nav-item {{ request()->routeIs('reports.sales.item-collections') ? 'active' : '' }}" style="font-size: 12px; margin-left: 15px;">
            <div class="nav-icon" style="font-size: 10px;">•</div><span class="nav-label">Item Wise Collection Report</span>
          </a>
          <a href="{{ route('reports.sales.by-salesman') }}" class="nav-item {{ request()->routeIs('reports.sales.by-salesman') ? 'active' : '' }}" style="font-size: 12px; margin-left: 15px;">
            <div class="nav-icon" style="font-size: 10px;">•</div><span class="nav-label">Sales By Salesman</span>
          </a>
          <a href="{{ route('reports.sales.brands') }}" class="nav-item {{ request()->routeIs('reports.sales.brands') ? 'active' : '' }}" style="font-size: 12px; margin-left: 15px;">
            <div class="nav-icon" style="font-size: 10px;">•</div><span class="nav-label">Sales Brand Report</span>
          </a>
          <a href="{{ route('reports.sales.categories') }}" class="nav-item {{ request()->routeIs('reports.sales.categories') ? 'active' : '' }}" style="font-size: 12px; margin-left: 15px;">
            <div class="nav-icon" style="font-size: 10px;">•</div><span class="nav-label">Sales Categories Report</span>
          </a>
          <a href="{{ route('reports.daily-sales') }}" class="nav-item {{ request()->routeIs('reports.daily-sales') || request()->routeIs('reports.monthly-sales') || request()->routeIs('reports.product-sales') || request()->routeIs('reports.customer-purchases') || request()->routeIs('reports.profit') ? 'active' : '' }}" style="font-size: 12px; margin-left: 15px;">
            <div class="nav-icon" style="font-size: 10px;">📈</div><span class="nav-label">Other Reports</span>
          </a>
          <a href="{{ route('reports.stock-detailed') }}" class="nav-item {{ request()->routeIs('reports.stock-detailed') ? 'active' : '' }}" style="font-size: 12px; margin-left: 15px;">
            <div class="nav-icon" style="font-size: 10px;">📦</div><span class="nav-label">Stock Report</span>
          </a>
          <a href="{{ route('reports.purchases') }}" class="nav-item {{ request()->routeIs('reports.purchases') ? 'active' : '' }}" style="font-size: 12px; margin-left: 15px;">
            <div class="nav-icon" style="font-size: 10px;">🧾</div><span class="nav-label">Purchase Report</span>
          </a>
          <a href="{{ route('reports.vendor-balance') }}" class="nav-item {{ request()->routeIs('reports.vendor-balance') ? 'active' : '' }}" style="font-size: 12px; margin-left: 15px;">
            <div class="nav-icon" style="font-size: 10px;">👤</div><span class="nav-label">Vendor Balance</span>
          </a>
          <a href="{{ route('reports.vendor-ledger') }}" class="nav-item {{ request()->routeIs('reports.vendor-ledger') ? 'active' : '' }}" style="font-size: 12px; margin-left: 15px;">
            <div class="nav-icon" style="font-size: 10px;">📒</div><span class="nav-label">Vendor Ledger</span>
          </a>
          <a href="{{ route('reports.profit-loss') }}" class="nav-item {{ request()->routeIs('reports.profit-loss') ? 'active' : '' }}" style="font-size: 12px; margin-left: 15px;">
            <div class="nav-icon" style="font-size: 10px;">📈</div><span class="nav-label">Profit &amp; Loss</span>
          </a>
          <a href="{{ route('reports.balance-sheet') }}" class="nav-item {{ request()->routeIs('reports.balance-sheet') ? 'active' : '' }}" style="font-size: 12px; margin-left: 15px;">
            <div class="nav-icon" style="font-size: 10px;">⚖️</div><span class="nav-label">Balance Sheet</span>
          </a>
        </div>
      </div>
      @endif

      @if($canModule('Accounts') || $canModule('Payment Voucher') || $canModule('Voucher Management') || $canModule('Cash and Bank') || $canModule('Bank Reconciliation'))
      <div class="nav-item-dropdown" style="margin-top:8px;">
        <div class="nav-item {{ request()->routeIs('accounts.*') || request()->routeIs('expenses.*') || request()->routeIs('payment-vouchers.*') || request()->routeIs('vouchers.*') || request()->routeIs('cash-bank.*') || request()->routeIs('petty-cash.*') || request()->routeIs('card-reconciliations.*') ? 'active' : '' }}" onclick="this.nextElementSibling.classList.toggle('show')">
          <div class="nav-icon">📊</div><span class="nav-label">Accounting</span>
          <span style="margin-left:auto;font-size:10px;">▼</span>
        </div>
        <div class="nav-dropdown-content {{ request()->routeIs('accounts.*') || request()->routeIs('expenses.*') || request()->routeIs('payment-vouchers.*') || request()->routeIs('vouchers.*') || request()->routeIs('cash-bank.*') || request()->routeIs('petty-cash.*') || request()->routeIs('card-reconciliations.*') ? 'show' : '' }}" style="padding-left: 20px; display: none;">
          <a href="{{ route('accounts.chart') }}" class="nav-item {{ request()->routeIs('accounts.chart') ? 'active' : '' }}" style="font-size: 12px; margin-left: 15px;">
            <div class="nav-icon" style="font-size: 10px;">📊</div><span class="nav-label">Chart of Accounts</span>
          </a>
          <a href="{{ route('accounts.index') }}" class="nav-item {{ request()->routeIs('accounts.index') && !request()->routeIs('accounts.chart') ? 'active' : '' }}" style="font-size: 12px; margin-left: 15px;">
            <div class="nav-icon" style="font-size: 10px;">📂</div><span class="nav-label">Ledger Accounts</span>
          </a>
          <a href="{{ route('accounts.journal-entries') }}" class="nav-item {{ request()->routeIs('accounts.journal-entries') ? 'active' : '' }}" style="font-size: 12px; margin-left: 15px;">
            <div class="nav-icon" style="font-size: 10px;">📝</div><span class="nav-label">Journal Entries</span>
          </a>
          <a href="{{ route('accounts.banks') }}" class="nav-item {{ request()->routeIs('accounts.banks') ? 'active' : '' }}" style="font-size: 12px; margin-left: 15px;">
            <div class="nav-icon" style="font-size: 10px;">🏦</div><span class="nav-label">Bank & Cash</span>
          </a>
          <a href="{{ route('card-reconciliations.index') }}" class="nav-item {{ request()->routeIs('card-reconciliations.*') || request()->routeIs('accounts.bank-reconciliation') ? 'active' : '' }}" style="font-size: 12px; margin-left: 15px;">
            <div class="nav-icon" style="font-size: 10px;">💳</div><span class="nav-label">Card Reconciliation</span>
          </a>
          <a href="{{ route('expenses.index') }}" class="nav-item {{ request()->routeIs('expenses.*') ? 'active' : '' }}" style="font-size: 12px; margin-left: 15px;">
            <div class="nav-icon" style="font-size: 10px;">💸</div><span class="nav-label">Expenses</span>
          </a>
          <a href="{{ route('cash-bank.index') }}" class="nav-item {{ request()->routeIs('cash-bank.*') ? 'active' : '' }}" style="font-size: 12px; margin-left: 15px;">
            <div class="nav-icon" style="font-size: 10px;">🏦</div><span class="nav-label">Cash &amp; Bank</span>
          </a>
          <a href="{{ route('petty-cash.index') }}" class="nav-item {{ request()->routeIs('petty-cash.*') ? 'active' : '' }}" style="font-size: 12px; margin-left: 15px;">
            <div class="nav-icon" style="font-size: 10px;">🪙</div><span class="nav-label">Petty Cash</span>
          </a>
          <a href="{{ route('payment-vouchers.index') }}" class="nav-item {{ request()->routeIs('payment-vouchers.*') ? 'active' : '' }}" style="font-size: 12px; margin-left: 15px;">
            <div class="nav-icon" style="font-size: 10px;">📑</div><span class="nav-label">Payment Vouchers</span>
          </a>
          <a href="{{ route('vouchers.index') }}" class="nav-item {{ request()->routeIs('vouchers.*') ? 'active' : '' }}" style="font-size: 12px; margin-left: 15px;">
            <div class="nav-icon" style="font-size: 10px;">🧾</div><span class="nav-label">Voucher Management</span>
          </a>
        </div>
      </div>
      @endif

      @if($isAdmin || $canModule('Employee Management') || $canModule('Branch Management') || $canModule('Edit Company Details'))
      <div class="nav-item-dropdown" style="margin-top:8px;">
        <div class="nav-item {{ request()->routeIs('employees.*') || request()->routeIs('branches.*') || request()->routeIs('settings.*') || request()->routeIs('barcode.*') ? 'active' : '' }}" onclick="this.nextElementSibling.classList.toggle('show')">
          <div class="nav-icon">⚙️</div><span class="nav-label">System</span>
          <span style="margin-left:auto;font-size:10px;">▼</span>
        </div>
        <div class="nav-dropdown-content {{ request()->routeIs('employees.*') || request()->routeIs('branches.*') || request()->routeIs('settings.*') || request()->routeIs('barcode.*') ? 'show' : '' }}" style="padding-left: 20px; display: none;">
          <a href="{{ route('employees.index') }}" class="nav-item {{ request()->routeIs('employees.*') ? 'active' : '' }}" style="font-size: 12px; margin-left: 15px;">
            <div class="nav-icon" style="font-size: 10px;">👔</div><span class="nav-label">Employees</span>
          </a>
          <a href="{{ route('branches.index') }}" class="nav-item {{ request()->routeIs('branches.*') ? 'active' : '' }}" style="font-size: 12px; margin-left: 15px;">
            <div class="nav-icon" style="font-size: 10px;">🏢</div><span class="nav-label">Branches</span>
          </a>
          <a href="{{ route('settings.company') }}" class="nav-item {{ request()->routeIs('settings.*') ? 'active' : '' }}" style="font-size: 12px; margin-left: 15px;">
            <div class="nav-icon" style="font-size: 10px;">⚙️</div><span class="nav-label">Settings</span>
          </a>
          <a href="{{ route('barcode.setup') }}" class="nav-item {{ request()->routeIs('barcode.setup') ? 'active' : '' }}" style="font-size: 12px; margin-left: 15px;">
            <div class="nav-icon" style="font-size: 10px;">🏷️</div><span class="nav-label">Barcode Setup</span>
          </a>
        </div>
      </div>
      @endif
    </nav>

    <div class="sidebar-footer">
      <div class="user-card" onclick="window.location.href='{{ route('password.change') }}'" title="Click to Change Password">
        <div class="avatar">{{ strtoupper(substr(auth()->user()?->name ?? 'A', 0, 1)) }}</div>
        <div class="user-info">
          <div class="user-name">{{ auth()->user()?->name ?? 'Admin' }}</div>
          <div class="user-role">Settings · Security</div>
        </div>
        <div style="margin-left:auto; font-size:12px; color:var(--text-3);">⚙️</div>
      </div>
    </div>
  </aside>

  {{-- ══ MAIN ══ --}}
  <div class="main">
    <header class="header">
      <button class="header-collapse-btn" onclick="toggleSidebar()">☰</button>

      <div class="header-search">
        <span class="search-icon">🔍</span>
        <input type="text" id="global-search" placeholder="Search orders, customers, products…" autocomplete="off">
        <div id="search-results" class="search-results-dropdown"></div>
      </div>

      <div class="header-right">
        @php
          $currentBranch = \App\Models\Branch::find(session('branch_id'));
        @endphp
        @if($currentBranch)
          <div style="font-size:12px;color:var(--text-3);display:flex;align-items:center;gap:6px;background:var(--bg);padding:4px 12px;border-radius:99px;border:1px solid var(--border);margin-right:10px;">
            <span>📍</span>
            <span style="font-weight:700;color:var(--c-primary-d);">{{ strtoupper($currentBranch->short_name ?: $currentBranch->name) }}</span>
          </div>
        @endif
        
        <button class="header-btn" title="Notifications">
          🔔<span class="notif-dot"></span>
        </button>
        <button class="theme-toggle" onclick="toggleTheme()" id="themeBtn">🌙 Dark</button>

        <a href="{{ route('password.change') }}" class="btn btn-ghost btn-sm" style="margin-right:8px;" title="Change Password">🔑 Password</a>
        
        <form method="post" action="{{ route('logout') }}" style="display:inline;">
          @csrf
          <button type="submit" class="btn btn-ghost btn-sm">→ Logout</button>
        </form>
      </div>
    </header>

    <main class="content">
      @if(session('success'))
        <div class="alert alert-success">✅ {{ session('success') }}</div>
      @endif
      @if(session('error'))
        <div class="alert alert-error">❌ {{ session('error') }}</div>
      @endif
      @if($errors->any())
        <div class="alert alert-error">❌ {{ $errors->first() }}</div>
      @endif

      @yield('content')
    </main>
  </div>
</div>

{{-- MOBILE BOTTOM NAV --}}
<nav class="mobile-nav">
  <div class="mobile-nav-inner">
    <a href="{{ route('dashboard') }}" class="mob-nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
      <div class="mob-nav-icon">🏠</div>Home
    </a>
    <a href="{{ route('sales.orders.create') }}" class="mob-nav-item {{ request()->routeIs('sales.orders.create') ? 'active' : '' }}">
      <div class="mob-nav-icon">🛒</div>Orders
    </a>
    <a href="{{ route('customers.index') }}" class="mob-nav-item {{ request()->routeIs('customers.*') ? 'active' : '' }}">
      <div class="mob-nav-icon">👥</div>Customers
    </a>
    <a href="{{ route('sales.pos') }}" class="mob-nav-item {{ request()->routeIs('sales.pos') ? 'active' : '' }}">
      <div class="mob-nav-icon">💳</div>POS
    </a>
    <a href="{{ route('reports.daily-sales') }}" class="mob-nav-item {{ request()->routeIs('reports.*') ? 'active' : '' }}">
      <div class="mob-nav-icon">📊</div>Reports
    </a>
  </div>
</nav>

<a href="{{ route('sales.orders.create') }}" class="fab" title="New Order">+</a>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.0.3/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.0.3/js/dataTables.tailwindcss.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
function toggleSidebar(){
  const sb=document.getElementById('sidebar');
  if(window.innerWidth<=640){sb.classList.toggle('mobile-open');}
  else{sb.classList.toggle('collapsed');}
}
function toggleTheme(){
  const html=document.documentElement;
  const btn=document.getElementById('themeBtn');
  if(html.dataset.theme==='dark'){html.dataset.theme='light';btn.textContent='🌙 Dark';localStorage.setItem('theme','light');}
  else{html.dataset.theme='dark';btn.textContent='☀️ Light';localStorage.setItem('theme','dark');}
}
// Restore theme
(function(){const t=localStorage.getItem('theme');if(t==='dark'){document.documentElement.dataset.theme='dark';const b=document.getElementById('themeBtn');if(b)b.textContent='☀️ Light';}})();

function showToast(msg,type='info',icon='ℹ️'){
  const c=document.getElementById('toastContainer');
  const t=document.createElement('div');
  t.className='toast '+type;
  t.innerHTML='<span>'+icon+'</span><span>'+msg+'</span>';
  c.appendChild(t);
  setTimeout(()=>{t.style.opacity='0';t.style.transform='translateX(40px)';t.style.transition='all .3s ease';setTimeout(()=>t.remove(),300);},3000);
}

// Auto-dismiss alerts
document.addEventListener('DOMContentLoaded',function(){
  document.querySelectorAll('.alert').forEach(function(el){
    setTimeout(()=>el.style.display='none',5000);
  });
  // DataTables
  document.querySelectorAll('.erp-datatable').forEach(function(el){
    new DataTable(el,{pageLength:25,language:{search:'',searchPlaceholder:'Search…'}});
  });
  // Select2
  $('.select2').select2({width:'100%',theme:'classic'});
  // Animate cards
  document.querySelectorAll('.animate-in, .card, .kpi-card').forEach(function(card,i){
    card.style.opacity='0'; card.style.transform='translateY(12px)';
    setTimeout(()=>{
      card.style.transition='opacity .4s ease, transform .4s ease';
      card.style.opacity='1'; card.style.transform='none';
    }, 50 + i*40);
  });

  // Global Search
  const searchInput = document.getElementById('global-search');
  const searchResults = document.getElementById('search-results');
  let searchTimer;

  searchInput.addEventListener('input', function() {
    clearTimeout(searchTimer);
    const q = this.value.trim();
    if (q.length < 2) { searchResults.style.display = 'none'; return; }

    searchTimer = setTimeout(() => {
      fetch('{{ route("search.global") }}?q=' + encodeURIComponent(q))
        .then(res => res.json())
        .then(data => {
          let html = '';
          if (data.customers && data.customers.length) {
            html += '<div class="search-res-group"><div class="search-res-label">Customers</div>';
            data.customers.forEach(c => {
              html += `<a href="/customers?search=${c.code}" class="search-res-item">
                <div class="search-res-icon">👥</div>
                <div class="search-res-info"><div class="search-res-title">${c.name}</div><div class="search-res-sub">${c.code} · ${c.phone}</div></div>
              </a>`;
            });
            html += '</div>';
          }
          if (data.products && data.products.length) {
            html += '<div class="search-res-group"><div class="search-res-label">Products</div>';
            data.products.forEach(p => {
              html += `<a href="/products?search=${p.sku}" class="search-res-item">
                <div class="search-res-icon">👓</div>
                <div class="search-res-info"><div class="search-res-title">${p.name}</div><div class="search-res-sub">SKU: ${p.sku} · QR ${p.price}</div></div>
              </a>`;
            });
            html += '</div>';
          }
          if (data.sales && data.sales.length) {
            html += '<div class="search-res-group"><div class="search-res-label">Invoices</div>';
            data.sales.forEach(s => {
              html += `<a href="/sales/orders/${s.id}" class="search-res-item">
                <div class="search-res-icon">🧾</div>
                <div class="search-res-info"><div class="search-res-title">${s.invoice_no}</div><div class="search-res-sub">QR ${s.grand_total} · ${new Date(s.invoice_date).toLocaleDateString()}</div></div>
              </a>`;
            });
            html += '</div>';
          }
          if (!html) html = '<div style="padding:16px;text-align:center;color:var(--text-3);font-size:12px;">No results found.</div>';
          searchResults.innerHTML = html;
          searchResults.style.display = 'block';
        });
    }, 300);
  });

  document.addEventListener('click', function(e) {
    if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
      searchResults.style.display = 'none';
    }
  });
});
</script>
@stack('scripts')
</body>
</html>
