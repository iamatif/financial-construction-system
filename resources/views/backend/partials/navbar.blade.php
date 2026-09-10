<nav
    class="layout-navbar container-xxl navbar-detached navbar navbar-expand-xl align-items-center bg-navbar-theme"
    id="layout-navbar">
    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0   d-xl-none ">
        <a class="nav-item nav-link px-0 me-xl-6" href="javascript:void(0)">
            <i class="icon-base ti tabler-menu-2 icon-md"></i>
        </a>
    </div>

    <div class="navbar-nav-right d-flex align-items-center justify-content-end" id="navbar-collapse"> 
        <ul class="navbar-nav flex-row align-items-center ms-md-auto"> 
            {{-- QUICK ADD --}}
            <li class="nav-item dropdown me-1">
                <a
                    class="nav-link dropdown-toggle hide-arrow btn btn-icon btn-primary rounded-pill"
                    id="nav-quick-add"
                    href="javascript:void(0);"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                    title="Quick Add">
                    <i class="icon-base ti tabler-plus icon-22px"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end p-2" style="min-width: 220px;" aria-labelledby="nav-quick-add">
                    <li>
                        <a class="dropdown-item rounded" href="{{ route('company_funds.create') }}">
                            <i class="icon-base ti tabler-wallet me-3 text-primary"></i><span class="align-middle">Add Fund</span>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item rounded" href="{{ route('sites.create') }}">
                            <i class="icon-base ti tabler-building-plus me-3 text-info"></i><span class="align-middle">Add New Site</span>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item rounded" href="{{ route('parties.create') }}">
                            <i class="icon-base ti tabler-user-plus me-3 text-success"></i><span class="align-middle">Add Party</span>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item rounded" href="{{ route('bills.create') }}">
                            <i class="icon-base ti tabler-file-invoice me-3 text-danger"></i><span class="align-middle">Record New Bill</span>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item rounded" href="{{ route('payments.create') }}">
                            <i class="icon-base ti tabler-cash-plus me-3 text-warning"></i><span class="align-middle">Record Payment</span>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item rounded" href="{{ route('other_expenses.create') }}">
                            <i class="icon-base ti tabler-receipt me-3 text-secondary"></i><span class="align-middle">Add Site Expense</span>
                        </a>
                    </li>
                </ul>
            </li>

            {{-- ACTIVE SITES QUICK-NAV --}}
            <li class="nav-item dropdown me-1">
                <a
                    class="nav-link dropdown-toggle hide-arrow btn btn-icon btn-text-secondary rounded-pill"
                    id="nav-sites"
                    href="javascript:void(0);"
                    data-bs-toggle="dropdown"
                    title="Active Sites">
                    <i class="icon-base ti tabler-building icon-22px text-heading"></i>
                    @if(isset($navActiveSites) && count($navActiveSites))
                        <span class="badge bg-primary rounded-pill position-absolute top-0 start-100 translate-middle" style="font-size: 9px; padding: 3px 5px;">
                            {{ count($navActiveSites) }}
                        </span>
                    @endif
                </a>
                <ul class="dropdown-menu dropdown-menu-end p-2" style="min-width: 240px;" aria-labelledby="nav-sites">
                    @if(isset($navActiveSites) && count($navActiveSites))
                        <li>
                            <h6 class="dropdown-header px-1 pt-1">Active Sites</h6>
                        </li>
                        @foreach($navActiveSites as $siteNav)
                        <li>
                            <a class="dropdown-item rounded" href="{{ route('sites.show', $siteNav['id']) }}">
                                <div class="d-flex align-items-start">
                                    <span class="badge bg-label-primary rounded p-1 me-2 flex-shrink-0"><i class="icon-base ti tabler-building"></i></span>
                                    <div class="flex-grow-1">
                                        <p class="mb-0 small text-body fw-medium">{{ $siteNav['name'] }}</p>
                                        @if($siteNav['location'])
                                            <small class="text-body-secondary">{{ $siteNav['location'] }}</small>
                                        @endif
                                    </div>
                                </div>
                            </a>
                        </li>
                        @endforeach
                        <li><div class="dropdown-divider my-1"></div></li>
                    @else
                        <li>
                            <p class="dropdown-item text-body-secondary text-center mb-0 py-3">No active sites.</p>
                        </li>
                    @endif
                    <li>
                        <a class="dropdown-item rounded justify-content-center text-primary" href="{{ route('sites.index') }}">
                            <i class="icon-base ti tabler-building-bank me-2"></i><span class="align-middle">All Sites</span>
                        </a>
                    </li>
                </ul>
            </li>

            {{-- QUICK FINANCE SNAPSHOT --}}
            <li class="nav-item dropdown me-1">
                <a
                    class="nav-link dropdown-toggle hide-arrow btn btn-icon btn-text-secondary rounded-pill position-relative"
                    id="nav-finance"
                    href="javascript:void(0);"
                    data-bs-toggle="dropdown"
                    title="Financial Summary">
                    <i class="icon-base ti tabler-chart-donut icon-22px text-heading"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end p-2" style="min-width: 240px;" aria-labelledby="nav-finance">
                    <li>
                        <h6 class="dropdown-header px-1 pt-1">Financial Summary</h6>
                    </li>
                    <li>
                        <div class="d-flex justify-content-between align-items-center px-1 py-1">
                            <span class="small text-body-secondary"><i class="icon-base ti tabler-building-bank me-1"></i>Bank Balance</span>
                            <span class="fw-semibold">{{ number_format($navFinance['bank'], 2) }}</span>
                        </div>
                    </li>
                    <li>
                        <div class="d-flex justify-content-between align-items-center px-1 py-1">
                            <span class="small text-body-secondary"><i class="icon-base ti tabler-cash me-1"></i>Cash in Hand</span>
                            <span class="fw-semibold text-success">{{ number_format($navFinance['cash'], 2) }}</span>
                        </div>
                    </li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li>
                        <div class="d-flex justify-content-between align-items-center px-1 py-1">
                            <span class="small text-body-secondary"><i class="icon-base ti tabler-wallet me-1"></i>Total Funds</span>
                            <span class="fw-semibold text-primary">{{ number_format($navFinance['funds'], 2) }}</span>
                        </div>
                    </li>
                    <li>
                        <div class="d-flex justify-content-between align-items-center px-1 py-1">
                            <span class="small text-body-secondary"><i class="icon-base ti tabler-alert-triangle me-1"></i>Outstanding</span>
                            <span class="fw-semibold text-danger">{{ number_format($navFinance['outstanding'], 2) }}</span>
                        </div>
                    </li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li>
                        <a class="dropdown-item rounded justify-content-center text-primary" href="{{ route('reports.index') }}">
                            <i class="icon-base ti tabler-report me-2"></i><span class="align-middle">Full Reports</span>
                        </a>
                    </li>
                </ul>
            </li>

            {{-- SMART ALERTS --}}
            <li class="nav-item dropdown me-1">
                <a
                    class="nav-link dropdown-toggle hide-arrow btn btn-icon btn-text-secondary rounded-pill position-relative"
                    id="nav-alerts"
                    href="javascript:void(0);"
                    data-bs-toggle="dropdown"
                    title="Financial Alerts">
                    <i class="icon-base ti tabler-alert-triangle icon-22px text-heading"></i>
                    @if(isset($navAlerts['count']) && $navAlerts['count'] > 0)
                        <span class="badge bg-warning rounded-pill position-absolute top-0 start-100 translate-middle" style="font-size: 9px; padding: 3px 5px;">
                            {{ $navAlerts['count'] }}
                        </span>
                    @endif
                </a>
                <ul class="dropdown-menu dropdown-menu-end p-2" style="min-width: 300px;" aria-labelledby="nav-alerts">
                    <li>
                        <h6 class="dropdown-header px-1 pt-1">Financial Alerts</h6>
                    </li>
                    @if(count($navAlerts['bills']))
                        <li>
                            <div class="dropdown-header px-1 small text-body-secondary text-uppercase">Unpaid Bills</div>
                        </li>
                        @foreach($navAlerts['bills'] as $billItem)
                        <li>
                            <a class="dropdown-item rounded" href="{{ route('bills.show', $billItem['id']) }}">
                                <div class="d-flex align-items-start">
                                    <span class="badge bg-label-danger rounded p-1 me-2 flex-shrink-0"><i class="icon-base ti tabler-file-invoice"></i></span>
                                    <div class="flex-grow-1">
                                        <p class="mb-0 small text-body fw-medium">{{ $billItem['bill_no'] }}</p>
                                        <small class="text-body-secondary">Due {{ number_format($billItem['balance_amount'], 2) }} · {{ \Illuminate\Support\Carbon::parse($billItem['bill_date'])->format('d M Y') }}</small>
                                    </div>
                                </div>
                            </a>
                        </li>
                        @endforeach
                    @endif
                    @if(count($navAlerts['overBudgetSites']))
                        <li><div class="dropdown-divider my-1"></div></li>
                        <li>
                            <div class="dropdown-header px-1 small text-body-secondary text-uppercase">Sites Over Budget</div>
                        </li>
                        @foreach($navAlerts['overBudgetSites'] as $siteAlert)
                        <li>
                            <a class="dropdown-item rounded" href="{{ route('sites.show', $siteAlert['id']) }}">
                                <div class="d-flex align-items-start">
                                    <span class="badge bg-label-warning rounded p-1 me-2 flex-shrink-0"><i class="icon-base ti tabler-building"></i></span>
                                    <div class="flex-grow-1">
                                        <p class="mb-0 small text-body fw-medium">{{ $siteAlert['name'] }}</p>
                                        <small class="text-body-secondary">Exceeded budget of {{ number_format($siteAlert['total_budget'], 2) }}</small>
                                    </div>
                                </div>
                            </a>
                        </li>
                        @endforeach
                    @endif
                    @if(count($navAlerts['contractors']))
                        <li><div class="dropdown-divider my-1"></div></li>
                        <li>
                            <div class="dropdown-header px-1 small text-body-secondary text-uppercase">High UDHAAR</div>
                        </li>
                        @foreach($navAlerts['contractors'] as $contractorAlert)
                        <li>
                            <a class="dropdown-item rounded" href="{{ route('parties.show', $contractorAlert['id']) }}">
                                <div class="d-flex align-items-start">
                                    <span class="badge bg-label-secondary rounded p-1 me-2 flex-shrink-0"><i class="icon-base ti tabler-trending-up"></i></span>
                                    <div class="flex-grow-1">
                                        <p class="mb-0 small text-body fw-medium">{{ $contractorAlert['name'] }}</p>
                                        <small class="text-body-secondary text-danger">{{ number_format($contractorAlert['current_outstanding'], 2) }} outstanding</small>
                                    </div>
                                </div>
                            </a>
                        </li>
                        @endforeach
                    @endif
                    @if($navAlerts['count'] == 0)
                        <li>
                            <p class="dropdown-item text-body-secondary text-center mb-0 py-3">No alerts. All clear!</p>
                        </li>
                    @endif
                    <li><div class="dropdown-divider my-1"></div></li>
                    <li>
                        <a class="dropdown-item rounded justify-content-center text-primary" href="{{ route('reports.index') }}">
                            <i class="icon-base ti tabler-report me-2"></i><span class="align-middle">Go to Reports</span>
                        </a>
                    </li>
                </ul>
            </li>

            {{-- DATE & CURRENCY --}}
            <li class="nav-item d-none d-md-flex align-items-center me-1">
                <span class="badge rounded-pill bg-label-secondary fw-semibold px-3 py-2 small d-flex align-items-center gap-2">
                    <i class="icon-base ti tabler-calendar opacity-75"></i>
                    <span>{{ \Illuminate\Support\Carbon::now()->format('d M Y') }}</span>
                    <span class="mx-1 text-body-secondary">|</span>
                    <span>{{ $navCurrency }}</span>
                </span>
            </li>

            {{-- FULLSCREEN TOGGLE --}}
            <li class="nav-item me-1">
                <a
                    class="nav-link btn btn-icon btn-text-secondary rounded-pill"
                    id="nav-fullscreen"
                    href="javascript:void(0)"
                    title="Toggle Fullscreen">
                    <i class="icon-base ti tabler-maximize icon-22px text-heading"></i>
                </a>
            </li>

            <li class="nav-item dropdown">
                <a
                    class="nav-link dropdown-toggle hide-arrow btn btn-icon btn-text-secondary rounded-pill position-relative"
                    id="nav-notifications"
                    href="{{ route('notifications.index') }}"
                    data-bs-toggle="dropdown">
                    <i class="icon-base ti tabler-bell icon-22px text-heading"></i>
                    @if($unreadCount > 0)
                        <span class="badge bg-danger rounded-pill position-absolute top-0 start-100 translate-middle" style="font-size: 10px; padding: 3px 6px;">
                            {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                        </span>
                    @endif
                </a>
                <ul class="dropdown-menu dropdown-menu-end" style="width: 350px;">
                    <li>
                        <div class="dropdown-header d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">Notifications</h6>
                            <form method="POST" action="{{ route('notifications.readall') }}" class="mb-0">
                                @csrf
                                <button class="btn btn-xs btn-link p-0" type="submit">Mark all read</button>
                            </form>
                        </div>
                    </li>
                    <li><div class="dropdown-divider my-1"></div></li>
                    @forelse($unreadNotifications as $notification)
                    <li>
                        <form method="POST" action="{{ route('notifications.read', $notification->id) }}" class="mb-0">
                            @csrf
                            <button type="submit" class="dropdown-item text-wrap">
                                <div class="d-flex align-items-start">
                                    <div class="flex-shrink-0 me-2">
                                        <span class="badge bg-label-{{ $notification->action === 'created' ? 'success' : ($notification->action === 'updated' ? 'info' : 'warning') }} rounded p-1">
                                            <i class="icon-base ti {{ $notification->action === 'created' ? 'tabler-plus' : ($notification->action === 'updated' ? 'tabler-refresh' : 'tabler-alert-triangle') }}"></i>
                                        </span>
                                    </div>
                                    <div class="flex-grow-1">
                                        <p class="mb-0 text-body">
                                            <strong>{{ $notification->user->name ?? 'System' }}</strong> {{ $notification->action }}
                                            <span class="fw-medium text-primary">{{ Str::title(str_replace('_', ' ', $notification->model_name)) }}</span>
                                        </p>
                                        <small class="text-body-secondary">{{ $notification->created_at->diffForHumans() }}</small>
                                    </div>
                                </div>
                            </button>
                        </form>
                    </li>
                    @empty
                    <li>
                        <p class="dropdown-item text-body-secondary text-center mb-0 py-3">No unread notifications</p>
                    </li>
                    @endforelse
                    <li><div class="dropdown-divider my-1"></div></li>
                    <li>
                        <a class="dropdown-item text-center" href="{{ route('notifications.index') }}">
                            <small>View all notifications</small>
                        </a>
                    </li>
                </ul>
            </li>
            <li class="nav-item navbar-dropdown dropdown-user dropdown">
                <a
                    class="nav-link dropdown-toggle hide-arrow p-0"
                    href="javascript:void(0);"
                    data-bs-toggle="dropdown">
                    <div class="avatar avatar-online">
                        @if(Auth::user()->image)
                            <img src="{{ asset(Auth::user()->image) }}" alt class="rounded-circle" style="object-fit: cover;" />
                        @else
                            <img src="{{asset('/assets/backend/assets/img/avatars/1.png')}}" alt class="rounded-circle" />
                        @endif
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="dropdown-item mt-0" href="{{route('profile.edit')}}">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0 me-2">
                                    <div class="avatar avatar-online">
                                        @if(Auth::user()->image)
                                            <img src="{{ asset(Auth::user()->image) }}" alt class="rounded-circle" style="object-fit: cover;" />
                                        @else
                                            <img src="{{asset('assets/backend/assets/img/avatars/1.png')}}" alt class="rounded-circle" />
                                        @endif
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-0">{{ Auth::user()->name ?? 'Admin' }}</h6>
                                    <small class="text-body-secondary">Admin</small>
                                </div>
                            </div>
                        </a>
                    </li>
                    <li>
                        <div class="dropdown-divider my-1 mx-n2"></div>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{route('dashboard')}}">
                            <i class="icon-base ti tabler-layout-dashboard me-3 icon-md"></i><span class="align-middle">Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{route('profile.edit')}}">
                            <i class="icon-base ti tabler-user me-3 icon-md"></i><span class="align-middle">My Profile</span>
                        </a>
                    </li>
                    <li>
                        <div class="dropdown-divider my-1 mx-n2"></div>
                    </li> 
                    <li>
                        <div class="d-grid px-2 pt-2 pb-1">
                            <form method="POST" action="{{route('logout')}}">
                                @csrf
                                <button class="btn btn-sm btn-danger d-flex w-100" type="submit">
                                    <small class="align-middle">Logout</small>
                                    <i class="icon-base ti tabler-logout ms-2 icon-14px"></i>
                                </button>
                            </form>
                        </div>
                    </li>
                </ul>
            </li> 
        </ul>
    </div>
</nav>