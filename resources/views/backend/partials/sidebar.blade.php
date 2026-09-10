@php
    $isActive = function (...$routes) {
        foreach ($routes as $route) {
            if (is_string($route)) {
                if (request()->routeIs($route)) return true;
                continue;
            }
            if (is_array($route)) {
                [$name, $params] = $route;
                if (request()->routeIs($name) && ($params === null || request()->query() == $params)) return true;
            }
        }
        return false;
    };
@endphp

<aside id="layout-menu" class="layout-menu menu-vertical menu" data-bs-theme="{{ $appSettings['sidebar_theme'] ?? 'light' }}">
    <div class="app-brand demo">
        <a href="{{route('dashboard')}}" class="app-brand-link">
            <span class="app-brand-logo demo">
                <span class="text-primary">
                    <svg width="32" height="22" viewBox="0 0 32 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M0.00172773 0V6.85398C0.00172773 6.85398 -0.133178 9.01207 1.98092 10.8388L13.6912 21.9964L19.7809 21.9181L18.8042 9.88248L16.4951 7.17289L9.23799 0H0.00172773Z" fill="currentColor" />
                        <path opacity="0.06" fill-rule="evenodd" clip-rule="evenodd" d="M7.69824 16.4364L12.5199 3.23696L16.5541 7.25596L7.69824 16.4364Z" fill="#161616" />
                        <path opacity="0.06" fill-rule="evenodd" clip-rule="evenodd" d="M8.07751 15.9175L13.9419 4.63989L16.5849 7.28475L8.07751 15.9175Z" fill="#161616" />
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M7.77295 16.3566L23.6563 0H32V6.88383C32 6.88383 31.8262 9.17836 30.6591 10.4057L19.7824 22H13.6938L7.77295 16.3566Z" fill="currentColor" />
                    </svg>
                </span>
            </span>
            <span class="app-brand-text demo menu-text fw-bold ms-3">Portal</span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
            <i class="icon-base ti menu-toggle-icon d-none d-xl-block"></i>
            <i class="icon-base ti tabler-x d-block d-xl-none"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">

        {{-- DASHBOARD --}}
        <li class="menu-item {{ $isActive('dashboard') ? 'active' : '' }}">
            <a href="{{route('dashboard')}}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-smart-home"></i>
                <div data-i18n="Dashboard">Dashboard</div>
            </a>
        </li>

        {{-- FINANCIALS / TREASURY --}}
        <li class="menu-header small">
            <span class="menu-header-text">Financials</span>
        </li>
        <li class="menu-item {{ $isActive('company_funds.index', 'company_funds.allocate') ? 'active' : '' }}">
            <a href="{{ route('company_funds.index') }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-wallet"></i>
                <div data-i18n="Received Funds">Received Funds</div>
            </a>
        </li>
        <li class="menu-item {{ $isActive('company_funds.create') ? 'active' : '' }}">
            <a href="{{ route('company_funds.create') }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-circle-plus"></i>
                <div data-i18n="Add New Fund">Add New Fund</div>
            </a>
        </li>
        <li class="menu-item {{ $isActive('bank_accounts.index', 'bank_accounts.create', 'bank_accounts.edit', 'bank_accounts.ledger') ? 'active' : '' }}">
            <a href="{{ route('bank_accounts.index') }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-building-bank"></i>
                <div data-i18n="Bank & Cash Accounts">Bank & Cash Accounts</div>
            </a>
        </li>

        {{-- OPERATIONS --}}
        <li class="menu-header small">
            <span class="menu-header-text">Operations</span>
        </li>
        <li class="menu-item {{ $isActive('sites.index', 'sites.show', 'sites.edit', 'sites.archived') ? 'active' : '' }}">
            <a href="{{ route('sites.index') }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-building"></i>
                <div data-i18n="All Sites">All Sites</div>
            </a>
        </li>
        <li class="menu-item {{ $isActive('sites.create') ? 'active' : '' }}">
            <a href="{{ route('sites.create') }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-building-plus"></i>
                <div data-i18n="Add New Site">Add New Site</div>
            </a>
        </li>

        {{-- PEOPLE MANAGEMENT --}}
        <li class="menu-header small">
            <span class="menu-header-text">People Management</span>
        </li>
        <li class="menu-item {{ $isActive('parties.create') ? 'active' : '' }}">
            <a href="{{ route('parties.create') }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-user-plus"></i>
                <div data-i18n="Add Party">Add Party</div>
            </a>
        </li>
        <li class="menu-item {{ $isActive(['parties.index', ['type' => 'contractor']], 'parties.show') ? 'active' : '' }}">
            <a href="{{ route('parties.index', ['type' => 'contractor']) }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-user"></i>
                <div data-i18n="Contractors">Contractors</div>
            </a>
        </li>
        <li class="menu-item {{ $isActive(['parties.index', ['type' => 'vendor']]) ? 'active' : '' }}">
            <a href="{{ route('parties.index', ['type' => 'vendor']) }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-shopping-cart"></i>
                <div data-i18n="Vendors">Vendors</div>
            </a>
        </li>
        <li class="menu-item {{ $isActive(['parties.index', []]) ? 'active' : '' }}">
            <a href="{{ route('parties.index') }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-users"></i>
                <div data-i18n="All Parties">All Parties</div>
            </a>
        </li>

        {{-- BILLING --}}
        <li class="menu-header small">
            <span class="menu-header-text">Billing</span>
        </li>
        <li class="menu-item {{ $isActive('bills.index', 'bills.show', 'bills.edit') ? 'active' : '' }}">
            <a href="{{ route('bills.index') }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-file-invoice"></i>
                <div data-i18n="Incoming Bills">Incoming Bills</div>
            </a>
        </li>
        <li class="menu-item {{ $isActive('bills.create') ? 'active' : '' }}">
            <a href="{{ route('bills.create') }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-circle-plus"></i>
                <div data-i18n="Record New Bill">Record New Bill</div>
            </a>
        </li>

        {{-- PAYMENTS & CASH --}}
        <li class="menu-header small">
            <span class="menu-header-text">Payments & Cash</span>
        </li>
        <li class="menu-item {{ $isActive('payments.create', 'payments.bills') ? 'active' : '' }}">
            <a href="{{ route('payments.create') }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-cash-plus"></i>
                <div data-i18n="Record New Payment">Record New Payment</div>
            </a>
        </li>
        <li class="menu-item {{ $isActive('payments.index', 'payments.edit', 'payments.show') ? 'active' : '' }}">
            <a href="{{ route('payments.index') }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-cash"></i>
                <div data-i18n="Payment History">Payment History</div>
            </a>
        </li>
        <li class="menu-item {{ $isActive('transfers.index', 'transfers.create') ? 'active' : '' }}">
            <a href="{{ route('transfers.index') }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-arrows-right-left"></i>
                <div data-i18n="Internal Transfers">Internal Transfers (Bank to Cash)</div>
            </a>
        </li>

        {{-- EXPENSES --}}
        <li class="menu-header small">
            <span class="menu-header-text">Expenses</span>
        </li>
        <li class="menu-item {{ $isActive('other_expenses.create') ? 'active' : '' }}">
            <a href="{{ route('other_expenses.create') }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-circle-plus"></i>
                <div data-i18n="Add Site Expense">Add Site Expense</div>
            </a>
        </li>
        <li class="menu-item {{ $isActive('other_expenses.index', 'other_expenses.edit', 'other_expenses.show') ? 'active' : '' }}">
            <a href="{{ route('other_expenses.index') }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-receipt"></i>
                <div data-i18n="Expense History">Expense History</div>
            </a>
        </li>

        {{-- LOADER KHATA (separate from company) --}}
        <li class="menu-header small">
            <span class="menu-header-text">Loader Khata</span>
        </li>
        <li class="menu-item {{ $isActive('loaders.index') ? 'active' : '' }}">
            <a href="{{ route('loaders.index') }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-truck"></i>
                <div data-i18n="All Loaders">All Loaders</div>
            </a>
        </li>
        <li class="menu-item {{ $isActive('loaders.create') ? 'active' : '' }}">
            <a href="{{ route('loaders.create') }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-truck-plus"></i>
                <div data-i18n="Add Loader">Add Loader</div>
            </a>
        </li>

        {{-- REPORTS CENTRAL --}}
        <li class="menu-header small">
            <span class="menu-header-text">Reports Central</span>
        </li>
        <li class="menu-item {{ $isActive(['reports.index', []], 'reports.site-ledger', 'reports.party-statement', 'reports.profit-loss', 'reports.bank-statement', 'reports.machinery') ? 'active' : '' }}">
            <a href="{{ route('reports.index') }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-layout-dashboard"></i>
                <div data-i18n="Reports Center">Reports Center</div>
            </a>
        </li>
        <li class="menu-item {{ $isActive('reports.site-ledger') ? 'active' : '' }}">
            <a href="{{ route('reports.index', ['type' => 'site-ledger']) }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-book-2"></i>
                <div data-i18n="Site Ledgers">Site Ledgers</div>
            </a>
        </li>
        <li class="menu-item {{ $isActive('reports.party-statement') ? 'active' : '' }}">
            <a href="{{ route('reports.index', ['type' => 'party-statement']) }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-users"></i>
                <div data-i18n="Contractor Statements">Contractor Statements</div>
            </a>
        </li>

        {{-- SETTINGS --}}
        <li class="menu-item {{ $isActive('logs.index', 'media.index', 'notifications.index', 'settings.backup', 'settings.preferences') ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon icon-base ti tabler-settings"></i>
                <div data-i18n="Settings">Settings</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ $isActive('logs.index') ? 'active' : '' }}">
                    <a href="{{ route('logs.index') }}" class="menu-link">
                        <i class="menu-icon icon-base ti tabler-clipboard-list"></i>
                        <div data-i18n="Audit Trail">Audit Trail</div>
                    </a>
                </li>
                <li class="menu-item {{ $isActive('media.index') ? 'active' : '' }}">
                    <a href="{{ route('media.index') }}" class="menu-link">
                        <i class="menu-icon icon-base ti tabler-photo"></i>
                        <div data-i18n="Media Gallery">Media Gallery</div>
                    </a>
                </li>
                <li class="menu-item {{ $isActive('notifications.index') ? 'active' : '' }}">
                    <a href="{{ route('notifications.index') }}" class="menu-link">
                        <i class="menu-icon icon-base ti tabler-bell"></i>
                        <div data-i18n="Notifications">Notifications</div>
                    </a>
                </li>
                <li class="menu-item {{ $isActive('settings.backup') ? 'active' : '' }}">
                    <a href="{{ route('settings.backup') }}" class="menu-link">
                        <i class="menu-icon icon-base ti tabler-database"></i>
                        <div data-i18n="Database Backup">Database Backup</div>
                    </a>
                </li>
                <li class="menu-item {{ $isActive('settings.preferences') ? 'active' : '' }}">
                    <a href="{{ route('settings.preferences') }}" class="menu-link">
                        <i class="menu-icon icon-base ti tabler-adjustments"></i>
                        <div data-i18n="System Preferences">System Preferences</div>
                    </a>
                </li>
            </ul>
        </li>

    </ul>
</aside>
