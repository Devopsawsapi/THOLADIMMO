<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'Dashboard') — TholadImmo Admin</title>
<link rel="icon" type="image/png" href="{{ asset('images/tholad-logo.png') }}">
<link rel="shortcut icon" type="image/png" href="{{ asset('images/tholad-logo.png') }}">
<link rel="apple-touch-icon" href="{{ asset('images/tholad-logo.png') }}">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    corePlugins: { preflight: false }, // ← évite d'écraser votre CSS custom existant
  }
</script>
<meta name="csrf-token" content="{{ csrf_token() }}">
<style>
:root {
  --tholad-blue:#0047FF;
  --tholad-blue-dark:#1A0099;
  --tholad-red:#8B0000;
  --navy:#0F1F3D;
  --navy2:#1E3A8A;
  --green:#10B981;
  --coral:#EF4444;
  --blue:#3B82F6;
  --bg:#FFFFFF;
  --bg-soft:#F8FAFF;
  --white:#fff;
  --border:#E5E7EB;
  --txt:#0F1F3D;
  --txt2:#4A4A4A;
  --txt3:#9E9E9E;
  --sidebar:260px;
}
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'DM Sans',sans-serif;background:var(--bg);color:var(--txt);display:flex;flex-direction:column;min-height:100vh;}
.app-wrapper{display:flex;flex:1;}

.tholad-topbar{
  position:fixed;top:0;left:0;right:0;z-index:200;
  height:3px;
  background:linear-gradient(90deg, var(--tholad-blue) 50%, var(--tholad-blue-dark) 72%, var(--tholad-red) 100%);
}

/* ── Sidebar ── */
.sidebar{width:var(--sidebar);background:var(--navy);position:fixed;top:3px;left:0;height:calc(100vh - 3px);display:flex;flex-direction:column;z-index:100;}

.sidebar-logo{
  padding:20px 18px 18px;
  border-bottom:1px solid rgba(255,255,255,.08);
  display:flex;align-items:center;gap:12px;
}
.sidebar-logo-img{
  width:44px;height:44px;
  border-radius:10px;
  background:#fff;
  display:flex;align-items:center;justify-content:center;
  overflow:hidden;
  padding:3px;
  flex-shrink:0;
}
.sidebar-logo-img img{width:100%;height:100%;object-fit:contain;}
.sidebar-logo-text h1{
  font-family:'Cormorant Garamond',serif;
  font-size:20px;color:#fff;font-weight:700;line-height:1.1;
}
.sidebar-logo-text span{
  font-size:9px;color:rgba(255,255,255,.4);
  letter-spacing:2px;text-transform:uppercase;display:block;margin-top:2px;
}

.sidebar-menu{flex:1;padding:16px 12px;overflow-y:auto;}
.menu-section{font-size:10px;color:rgba(255,255,255,.3);letter-spacing:2px;text-transform:uppercase;padding:16px 12px 8px;}
.menu-item{display:flex;align-items:center;gap:12px;padding:11px 14px;border-radius:10px;color:rgba(255,255,255,.6);text-decoration:none;font-size:13.5px;font-weight:500;transition:.2s;cursor:pointer;margin-bottom:2px;}
.menu-item:hover{background:rgba(255,255,255,.07);color:#fff;}
.menu-item.active{background:linear-gradient(135deg,rgba(0,71,255,.3),rgba(26,0,153,.25));color:#60A5FA;border:1px solid rgba(0,71,255,.3);}
.menu-item i{width:20px;text-align:center;font-size:15px;flex-shrink:0;opacity:.9;}
.menu-item.active i,.menu-item:hover i{opacity:1;}
.badge{background:var(--coral);color:#fff;font-size:10px;font-weight:700;padding:2px 7px;border-radius:20px;margin-left:auto;}
.sidebar-bottom{padding:16px;border-top:1px solid rgba(255,255,255,.08);}
.admin-info{display:flex;align-items:center;gap:10px;padding:10px 14px;border-radius:10px;background:rgba(255,255,255,.05);}
.admin-avatar{width:36px;height:36px;background:linear-gradient(135deg,var(--tholad-blue),var(--tholad-blue-dark));border-radius:10px;display:flex;align-items:center;justify-content:center;font-weight:700;color:#fff;font-size:14px;flex-shrink:0;}
.admin-info-text{flex:1;}
.admin-name{font-size:13px;font-weight:600;color:#fff;}
.admin-role{font-size:11px;color:rgba(255,255,255,.4);}

/* ── Main ── */
.main{margin-left:var(--sidebar);flex:1;display:flex;flex-direction:column;background:var(--bg);padding-top:3px;}
.topbar{background:var(--white);border-bottom:1px solid var(--border);padding:0 28px;height:64px;display:flex;align-items:center;gap:16px;position:sticky;top:3px;z-index:50;box-shadow:0 1px 6px rgba(0,0,0,.04);}
.topbar-title{font-family:'Cormorant Garamond',serif;font-size:22px;font-weight:700;color:var(--navy);flex:1;}
.topbar-actions{display:flex;align-items:center;gap:12px;}
.topbar-btn{width:38px;height:38px;border-radius:10px;border:1px solid var(--border);background:var(--bg-soft);display:flex;align-items:center;justify-content:center;color:var(--txt2);cursor:pointer;position:relative;transition:.2s;text-decoration:none;}
.topbar-btn:hover{border-color:var(--tholad-blue);color:var(--tholad-blue);}
.notif-dot{position:absolute;top:6px;right:6px;width:8px;height:8px;background:var(--coral);border-radius:50%;border:2px solid #fff;}
.content{padding:28px;flex:1;background:var(--bg);}

/* ── Cards ── */
.stat-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:28px;}
.stat-card{background:var(--white);border:1px solid var(--border);border-radius:16px;padding:20px 22px;transition:.2s;}
.stat-card:hover{box-shadow:0 4px 20px rgba(0,71,255,.08);border-color:rgba(0,71,255,.15);}
.stat-icon{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:18px;margin-bottom:14px;}
.stat-value{font-size:26px;font-weight:700;color:var(--navy);font-family:'Cormorant Garamond',serif;}
.stat-label{font-size:12px;color:var(--txt3);margin-top:2px;}
.stat-change{font-size:12px;margin-top:6px;font-weight:600;}
.stat-change.up{color:var(--green);}
.stat-change.down{color:var(--coral);}

/* ── Tables ── */
.card{background:var(--white);border:1px solid var(--border);border-radius:16px;overflow:hidden;}
.card-header{padding:18px 22px;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:12px;background:var(--bg-soft);}
.card-header > i:first-child{width:34px;height:34px;flex-shrink:0;border-radius:10px;display:inline-flex;align-items:center;justify-content:center;background:#EEF2FF;color:var(--tholad-blue);font-size:15px;}
.card-header h3{font-family:'Cormorant Garamond',serif;font-size:18px;font-weight:700;color:var(--navy);flex:1;}
.btn{display:inline-flex;align-items:center;gap:7px;padding:9px 18px;border-radius:10px;font-size:13px;font-weight:600;cursor:pointer;border:none;transition:.2s;text-decoration:none;}
.btn-gold{background:linear-gradient(135deg,var(--tholad-blue),var(--tholad-blue-dark));color:#fff;}
.btn-gold:hover{opacity:.9;transform:translateY(-1px);}
.btn-primary{background:linear-gradient(135deg,var(--tholad-blue),var(--tholad-blue-dark));color:#fff;}
.btn-primary:hover{opacity:.9;transform:translateY(-1px);}
.btn-outline{background:transparent;border:1.5px solid var(--border);color:var(--txt2);}
.btn-outline:hover{border-color:var(--tholad-blue);color:var(--tholad-blue);}
.btn-sm{padding:6px 13px;font-size:12px;}
.btn-danger{background:#FEF2F2;color:var(--coral);border:1px solid #FECACA;}
.btn-success{background:#ECFDF5;color:var(--green);border:1px solid #A7F3D0;}

table{width:100%;border-collapse:collapse;}
th{padding:12px 16px;text-align:left;font-size:11px;font-weight:700;color:var(--txt3);text-transform:uppercase;letter-spacing:.5px;border-bottom:1px solid var(--border);background:var(--bg-soft);}
td{padding:14px 16px;font-size:13.5px;border-bottom:1px solid var(--border);}
tr:last-child td{border-bottom:none;}
tr:hover td{background:var(--bg-soft);}

/* ── Badges ── */
.badge-status{display:inline-flex;align-items:center;gap:5px;padding:4px 10px;border-radius:20px;font-size:11px;font-weight:700;}
.badge-status.confirmé,.badge-status.actif,.badge-status.succès{background:#ECFDF5;color:var(--green);}
.badge-status.en_attente{background:#FFF7ED;color:#EA580C;}
.badge-status.annulé,.badge-status.échoué{background:#FEF2F2;color:var(--coral);}
.badge-status.terminé{background:#F3F4F6;color:#6B7280;}
.badge-status.disponible{background:#EFF6FF;color:var(--blue);}

/* ── Grid ── */
.grid-2{display:grid;grid-template-columns:1fr 1fr;gap:20px;}
.grid-3{display:grid;grid-template-columns:1fr 1fr 1fr;gap:20px;}

/* ── Avatar ── */
.avatar{width:34px;height:34px;border-radius:10px;background:#EFF6FF;display:flex;align-items:center;justify-content:center;font-weight:700;color:var(--tholad-blue);font-size:13px;}
.avatar img{width:100%;height:100%;object-fit:cover;border-radius:10px;}

/* ── Alert ── */
.alert{padding:14px 18px;border-radius:12px;font-size:13.5px;margin-bottom:20px;display:flex;align-items:center;gap:10px;}
.alert-success{background:#ECFDF5;color:#065F46;border:1px solid #A7F3D0;}
.alert-error{background:#FEF2F2;color:#991B1B;border:1px solid #FECACA;}

/* ── Form ── */
.form-group{margin-bottom:18px;}
.form-group label{display:block;font-size:13px;font-weight:600;color:var(--txt2);margin-bottom:6px;}
.form-control{width:100%;padding:11px 14px;border:1.5px solid var(--border);border-radius:10px;font-size:14px;font-family:'DM Sans',sans-serif;background:var(--white);color:var(--txt);transition:.2s;outline:none;}
.form-control:focus{border-color:var(--tholad-blue);box-shadow:0 0 0 3px rgba(0,71,255,.08);}
select.form-control{cursor:pointer;}
/* ── Téléphone international (drapeaux + indicatifs) ── */
.iti{width:100%;display:block;}
.iti .form-control{width:100%;}
.iti__country-container .iti__selected-country{border-radius:10px 0 0 10px;}
.iti__selected-country-primary{padding:0 8px 0 12px;}
.iti__selected-dial-code{font-size:14px;color:var(--txt);font-weight:500;}
.iti__country-selector{min-width:320px;border-radius:12px !important;border:1px solid var(--border) !important;box-shadow:0 12px 32px rgba(15,23,42,.14);overflow:hidden;font-family:'DM Sans',sans-serif;}
.iti__search-input{padding:10px 12px;font-size:13px;font-family:'DM Sans',sans-serif;}
.iti__country{font-size:13px;padding:8px 12px;}
.iti__country.iti__highlight{background:#EEF2FF;}
.iti__dial-code{color:var(--txt3);}
.phone-hint{color:var(--txt3);font-size:11px;display:block;margin-top:4px;}
.phone-hint.error{color:var(--coral);}

/* ── Footer ── */
.app-footer{
  margin-left:var(--sidebar);
  background:var(--white);
  border-top:2px solid var(--border);
  padding:18px 28px;
  text-align:center;
}
.app-footer-inner{
  display:flex;flex-direction:column;align-items:center;gap:8px;
}
.app-footer-logo{
  display:flex;align-items:center;gap:8px;
}
.app-footer-logo img{
  height:22px;width:auto;
  opacity:.8;
}
.app-footer-logo span{
  font-size:13px;font-weight:700;color:var(--navy);
  font-family:'Cormorant Garamond',serif;
}
.app-footer p{
  font-size:12px;color:var(--txt3);
}
.app-footer strong{color:var(--navy);font-weight:700;}

/* ── Scrollbar ── */
::-webkit-scrollbar{width:5px;height:5px;}
::-webkit-scrollbar-track{background:transparent;}
::-webkit-scrollbar-thumb{background:var(--border);border-radius:10px;}
</style>
<link rel="stylesheet" href="{{ asset('vendor/intl-tel-input/css/intlTelInput.min.css') }}">
<script src="{{ asset('vendor/intl-tel-input/js/intlTelInputWithUtils.min.js') }}"></script>
@yield('extra_css')
<script>
// ── Téléphones internationaux : tous les <input data-phone> ──────
// Pays africains (Afrique centrale d'abord) en tête de liste, Congo +242 par défaut.
window.TH_PHONE_PRIORITY = ['cg','cd','ga','cm','cf','td','gq','ao','ci','sn','bj','tg','bf','ml','gn','ne','rw','bi','mg','ma','fr','be'];
window.TH_COUNTRY_ISO = {
  "Congo Brazzaville":"cg","Congo RDC":"cd","Gabon":"ga","Cameroun":"cm","Côte d'Ivoire":"ci","Sénégal":"sn",
  "Mali":"ml","Guinée":"gn","Tchad":"td","Centrafrique":"cf","Angola":"ao","France":"fr","Belgique":"be",
  "Togo":"tg","Bénin":"bj","Burkina Faso":"bf","Rwanda":"rw","Burundi":"bi","Madagascar":"mg","Maroc":"ma",
  "Guinée équatoriale":"gq","Niger":"ne","Algérie":"dz"
};
(function(){
  const instances = new Map();
  function init(input){
    if (instances.has(input) || typeof window.intlTelInput !== 'function') return;
    const iti = window.intlTelInput(input, {
      initialCountry: input.dataset.phoneCountry || 'cg',
      countryOrder: window.TH_PHONE_PRIORITY,
      separateDialCode: true,
      countrySearch: true,
      countryNameLocale: 'fr',
      formatAsYouType: true,
      dropdownParent: document.body,
      uiTranslations: {
        searchPlaceholder: 'Rechercher un pays…',
        searchEmptyState: 'Aucun résultat',
        countryListAriaLabel: 'Liste des pays',
        noCountrySelected: 'Choisir un pays',
        closeCountrySelectorAriaLabel: 'Fermer',
        clearSearchAriaLabel: 'Effacer la recherche'
      }
    });
    instances.set(input, iti);
    input.addEventListener('blur', () => validate(input));
  }
  function fullNumber(input){
    const iti = instances.get(input);
    const raw = (input.value || '').trim();
    if (!iti || !raw) return raw;
    const e164 = iti.getNumber();
    if (e164 && e164.startsWith('+')) return e164;
    const c = iti.getSelectedCountry();
    const digits = raw.replace(/[^\d]/g, '');
    return c && c.dialCode ? '+' + c.dialCode + digits : raw;
  }
  function validate(input){
    const iti = instances.get(input);
    if (!iti) return true;
    let hint = input.closest('.form-group')?.querySelector('.phone-hint[data-auto]');
    const ok = !input.value.trim() || iti.isValidNumber();
    if (!ok) {
      if (!hint) {
        hint = document.createElement('small');
        hint.className = 'phone-hint error'; hint.dataset.auto = '1';
        input.closest('.iti').after(hint);
      }
      hint.textContent = 'Numéro inhabituel pour ce pays : vérifiez-le.';
    } else if (hint) { hint.remove(); }
    return ok;
  }
  // Change le pays d'un champ téléphone (utilisé quand on change le pays du formulaire).
  // N'écrase pas un numéro déjà saisi.
  window.thSetPhoneCountry = function(input, countryNameOrIso){
    if (!input) return;
    const iso = (window.TH_COUNTRY_ISO[countryNameOrIso] || countryNameOrIso || '').toLowerCase();
    if (!iso) return;
    const iti = instances.get(input);
    if (!iti) { input.dataset.phoneCountry = iso; return; }
    if (!input.value.trim()) iti.setSelectedCountry(iso);
  };
  window.thInitPhones = function(root){
    (root || document).querySelectorAll('input[data-phone]').forEach(init);
  };
  document.addEventListener('DOMContentLoaded', () => window.thInitPhones());
  // À l'envoi : on enregistre toujours le numéro complet avec l'indicatif (+242…)
  document.addEventListener('submit', e => {
    if (e.defaultPrevented) return;
    e.target.querySelectorAll('input[data-phone]').forEach(input => {
      if (instances.has(input)) input.value = fullNumber(input);
    });
  });
})();
</script>
</head>
<body>

<div class="tholad-topbar"></div>

<div class="app-wrapper">

<!-- ── Sidebar ── -->
<aside class="sidebar">
  <div class="sidebar-logo">
    <div class="sidebar-logo-img">
      <img src="{{ asset('images/tholad-logo.png') }}"
           onerror="this.style.display='none';this.parentElement.innerHTML='<span style=\'font-size:22px\'>🏠</span>'"
           alt="Tholad Group">
    </div>
    <div class="sidebar-logo-text">
      <h1>TholadImmo</h1>
      <span>Tholad Group</span>
    </div>
  </div>

  {{-- ── SIDEBAR MIS À JOUR (Étape 8 du guide) ── --}}
  <nav class="sidebar-menu">
    <div class="menu-section">Principal</div>
    <a href="{{ route('admin.dashboard') }}" class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
      <i class="fa-solid fa-gauge-high"></i> Dashboard
    </a>

    <div class="menu-section">Gestion</div>

    {{-- Propriétés --}}
    <a href="{{ route('admin.properties.index') }}" class="menu-item {{ request()->routeIs('admin.properties.*') ? 'active' : '' }}">
      <i class="fa-solid fa-building"></i> Propriétés
    </a>

    {{-- Propriétaires --}}
    <a href="{{ route('admin.owners.index') }}" class="menu-item {{ request()->routeIs('admin.owners.*') ? 'active' : '' }}">
      <i class="fa-solid fa-user-tie"></i> Propriétaires
      @php $pendingOwners = \App\Models\OwnerProfile::where('status','en_attente')->count(); @endphp
      @if($pendingOwners > 0)<span class="badge">{{ $pendingOwners }}</span>@endif
    </a>

    {{-- Réservations --}}
    <a href="{{ route('admin.bookings.index') }}" class="menu-item {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}">
      <i class="fa-solid fa-calendar-check"></i> Réservations
      @php $pending = \App\Models\Booking::where('status','en_attente')->count(); @endphp
      @if($pending > 0)<span class="badge">{{ $pending }}</span>@endif
    </a>

    {{-- Paiements --}}
    <a href="{{ route('admin.payments.index') }}" class="menu-item {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
      <i class="fa-solid fa-wallet"></i> Paiements
    </a>

    {{-- Utilisateurs --}}
    <a href="{{ route('admin.users.index') }}" class="menu-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
      <i class="fa-solid fa-users"></i> Utilisateurs
    </a>

    {{-- Avis --}}
    <a href="{{ route('admin.reviews.index') }}" class="menu-item {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
      <i class="fa-solid fa-star"></i> Avis
    </a>

    <div class="menu-section">TholadImmo</div>

    {{-- Agents --}}
    <a href="{{ route('admin.agents.index') }}" class="menu-item {{ request()->routeIs('admin.agents.*') ? 'active' : '' }}">
      <i class="fa-solid fa-id-card-clip"></i> Agents
    </a>

    {{-- Stocks --}}
    <a href="{{ route('admin.stock.index') }}" class="menu-item {{ request()->routeIs('admin.stock.*') ? 'active' : '' }}">
      <i class="fa-solid fa-boxes-stacked"></i> Stocks
      @php
        $stockAlerts = 0;
        try { $stockAlerts = \App\Models\StockAlert::where('is_resolved',false)->where('is_read',false)->count(); } catch(\Exception $e) {}
      @endphp
      @if($stockAlerts > 0)
        <span class="badge" style="background:#F59E0B;">{{ $stockAlerts }}</span>
      @endif
    </a>

    <div class="menu-section">Business</div>

    {{-- Comptabilité --}}
    <a href="{{ route('admin.accounting.index') }}" class="menu-item {{ request()->routeIs('admin.accounting.*') ? 'active' : '' }}">
      <i class="fa-solid fa-calculator"></i> Comptabilité
    </a>

    {{-- Support --}}
    <a href="{{ route('admin.support.index') }}" class="menu-item {{ request()->routeIs('admin.support.*') ? 'active' : '' }}">
      <i class="fa-solid fa-headset"></i> Support
      @php $open = \App\Models\SupportTicket::where('status','ouvert')->count(); @endphp
      @if($open > 0)<span class="badge">{{ $open }}</span>@endif
    </a>

    <div class="menu-section">Système</div>
    <a href="{{ route('admin.settings') }}" class="menu-item {{ request()->routeIs('admin.settings') ? 'active' : '' }}">
      <i class="fa-solid fa-gear"></i> Paramètres
    </a>
    <a href="{{ route('admin.logout') }}" class="menu-item"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
      <i class="fa-solid fa-right-from-bracket"></i> Déconnexion
    </a>
    <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" style="display:none;">@csrf</form>
  </nav>

  <div class="sidebar-bottom">
    <div class="admin-info">
      <div class="admin-avatar">{{ strtoupper(substr(Auth::guard('admin')->user()->name ?? 'A', 0, 1)) }}</div>
      <div class="admin-info-text">
        <div class="admin-name">{{ Auth::guard('admin')->user()->name ?? 'Admin' }}</div>
        <div class="admin-role">Administrateur</div>
      </div>
    </div>
  </div>
</aside>

<!-- ── Main ── -->
<div class="main">
  <header class="topbar">
    <div class="topbar-title">@yield('title', 'Dashboard')</div>
    <div class="topbar-actions">
      <div class="topbar-btn"><i class="fas fa-search" style="font-size:14px"></i></div>
      <a href="{{ route('admin.support.index') }}" class="topbar-btn">
        <i class="fas fa-bell" style="font-size:14px"></i>
        @php $hasNotif = \App\Models\SupportTicket::where('status','ouvert')->exists(); @endphp
        @if($hasNotif)<span class="notif-dot"></span>@endif
      </a>
      <div class="admin-avatar" style="cursor:pointer">{{ strtoupper(substr(Auth::guard('admin')->user()->name ?? 'A', 0, 1)) }}</div>
    </div>
  </header>

  <div class="content">
    @if(session('success'))
      <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
    @endif
    @if(session('error'))
      <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
    @endif

    @yield('content')
  </div>
</div>

</div><!-- /app-wrapper -->

<!-- ── Footer ── -->
<footer class="app-footer">
  <div class="app-footer-inner">
    <div class="app-footer-logo">
      <img src="{{ asset('images/tholad-logo.png') }}"
           onerror="this.style.display='none'"
           alt="Tholad Group">
      <span>TholadImmo</span>
    </div>
    <p>
      © {{ date('Y') }} <strong>TholadImmo</strong> — Tholad Group.
      Développé avec ❤️ par <strong>Basile NGASSAKI ZONI</strong>
    </p>
  </div>
</footer>

<script>
setTimeout(() => { document.querySelectorAll('.alert').forEach(a => a.style.display='none') }, 4000);
</script>
@yield('extra_js')
</body>
</html>
