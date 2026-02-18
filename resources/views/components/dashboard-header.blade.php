<div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-2">
    <div class="mb-3">
        <h1 class="mb-1">Welcome, {{ ucfirst(Auth::user()->company_name) }}</h1>
    </div>
    <div class="card padding-10">
        <span>{{ $today }}</span>
    </div>
</div>

<div class="row">
    <!-- Account Status Card -->
    <div class="col-xl-4 col-sm-6 col-12 d-flex">
        <div class="card  bg-primary sale-widget flex-fill">
            <div class="card-body d-flex align-items-center">
                <span class="sale-icon bg-white text-primary">
                    <i class="ti ti-file-text fs-24"></i>
                </span>
                <div class="ms-2">
                    <p class="text-white mb-1">FFH</p>
                    <div class="d-inline-flex align-items-center flex-wrap gap-2">
                        <h4 class="text-white">Permanent Account</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Wallet Balance Card -->
    <div class="col-xl-4 col-sm-6 col-12 d-flex">
        <div class="card bg-teal sale-widget flex-fill">
            <div class="card-body d-flex align-items-center">
                <span class="sale-icon bg-white text-secondary">
                    <i class="ti ti-wallet fs-24"></i>
                </span>
                <div class="ms-2">
                    <p class="text-white mb-1">Wallet Balance</p>
                    <div class="d-inline-flex align-items-center flex-wrap gap-2">
                        <h4 class="text-white">₦{{ number_format($userBalance ?? 0, 2) }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Spent Card -->
    <div class="col-xl-4 col-sm-6 col-12 d-flex">
        <div class="card bg-primary sale-widget flex-fill">
            <div class="card-body d-flex align-items-center">
                <span class="sale-icon bg-white text-teal">
                    <i class="ti ti-chart-line fs-24"></i>
                </span>
                <div class="ms-2">
                    <p class="text-white mb-1">Total Spent</p>
                    <div class="d-inline-flex align-items-center flex-wrap gap-2">
                        <h4 class="text-white">₦{{ number_format($totalSpent ?? 0, 2) }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
