@extends('layout.user')
@section('content')
    <div class="content">

        <x-dashboard-header />

        <div class="page-header">
            <div class="page-title">
                <h4>Transaction History</h4>
                <h6>View all your transactions</h6>
            </div>
        </div>

        <!-- Filters Section -->
        <div class="card mb-3">
            <div class="card-body">
                <form method="GET" action="{{ route('user.transactions.index') }}" id="filterForm">
                    <div class="row g-3">
                        <!-- Transaction Type Filter -->
                        <div class="col-md-3">
                            <label class="form-label">Transaction Type</label>
                            <select name="transaction_type" class="form-select" onchange="this.form.submit()">
                                <option value="all" {{ request('transaction_type', 'all') == 'all' ? 'selected' : '' }}>
                                    All Types ({{ $stats['all'] }})
                                </option>
                                <option value="pin_purchase"
                                    {{ request('transaction_type') == 'pin_purchase' ? 'selected' : '' }}>
                                    Pin Purchase ({{ $stats['pin_purchase'] }})
                                </option>
                                <option value="wallet_funding"
                                    {{ request('transaction_type') == 'wallet_funding' ? 'selected' : '' }}>
                                    Wallet Funding ({{ $stats['wallet_funding'] }})
                                </option>
                                {{-- <option value="data_purchase"
                                    {{ request('transaction_type') == 'data_purchase' ? 'selected' : '' }}>
                                    Data Purchase ({{ $stats['data_purchase'] }})
                                </option>
                                <option value="airtime_purchase"
                                    {{ request('transaction_type') == 'airtime_purchase' ? 'selected' : '' }}>
                                    Airtime Purchase ({{ $stats['airtime_purchase'] }})
                                </option>
                                <option value="bill_payment"
                                    {{ request('transaction_type') == 'bill_payment' ? 'selected' : '' }}>
                                    Bill Payment ({{ $stats['bill_payment'] }})
                                </option> --}}
                            </select>
                        </div>

                        <!-- Status Filter -->
                        <div class="col-md-2">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" onchange="this.form.submit()">
                                <option value="all" {{ request('status', 'all') == 'all' ? 'selected' : '' }}>All
                                    Status</option>
                                <option value="successful" {{ request('status') == 'successful' ? 'selected' : '' }}>
                                    Successful</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending
                                </option>
                                <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed
                                </option>
                                <option value="reversed" {{ request('status') == 'reversed' ? 'selected' : '' }}>Reversed
                                </option>
                            </select>
                        </div>

                        <!-- Date Range -->
                        <div class="col-md-2">
                            <label class="form-label">Start Date</label>
                            <input type="text" name="start_date" class="form-control datepicker"
                                placeholder="Start Date" value="{{ request('start_date') }}" autocomplete="off">
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">End Date</label>
                            <input type="text" name="end_date" class="form-control datepicker" placeholder="End Date"
                                value="{{ request('end_date') }}" autocomplete="off">
                        </div>

                        <!-- Search -->
                        <div class="col-md-3">
                            <label class="form-label">Search</label>
                            <div class="input-group">
                                <input type="text" name="search" class="form-control"
                                    placeholder="Tx ID or description" value="{{ request('search') }}">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="row mt-3">
                        <div class="col-12">
                            @if (request()->hasAny(['transaction_type', 'status', 'start_date', 'end_date', 'search']))
                                <a href="{{ route('user.transactions.index') }}" class="btn btn-secondary btn-sm">
                                    <i class="fas fa-times me-1"></i>Clear Filters
                                </a>
                            @endif
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="fas fa-filter me-1"></i>Apply Filters
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Transactions Table -->
        @if ($transactions->isEmpty())
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No transactions found</h5>
                    <p class="text-muted">
                        @if (request()->hasAny(['transaction_type', 'status', 'start_date', 'end_date', 'search']))
                            Try adjusting your filters to see more results.
                        @else
                            You haven't made any transactions yet.
                        @endif
                    </p>
                </div>
            </div>
        @else
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>S/N</th>
                                    <th>Tx.ID</th>
                                    <th>Type</th>
                                    <th>Description</th>
                                    <th>Amount</th>
                                    <th>Balance After</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($transactions as $index => $transaction)
                                    <tr>
                                        <td>{{ $transactions->firstItem() + $index }}</td>
                                        <td>
                                            <code class="text-primary">{{ $transaction->transaction_id }}</code>
                                        </td>
                                        <td>
                                            @php
                                                $typeConfig = [
                                                    'pin_purchase' => ['badge' => 'bg-primary', 'icon' => 'fa-ticket', 'text' => 'Pin'],
                                                    'wallet_funding' => ['badge' => 'bg-primary', 'icon' => 'fa-wallet', 'text' => 'Funding'],
                                                ];
                                                $config = $typeConfig[$transaction->transaction_type] ?? ['badge' => 'bg-primary', 'icon' => 'fa-circle', 'text' => 'Other'];
                                            @endphp
                                            <span class="badge {{ $config['badge'] }}">
                                                <i class="fas {{ $config['icon'] }} me-1"></i>{{ $config['text'] }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="d-block">{{ Str::limit($transaction->description, 30) }}</span>
                                        </td>
                                        <td>
                                            <strong
                                                class="{{ $transaction->transaction_type == 'wallet_funding' ? 'text-primary' : 'text-primary' }}">
                                                {{ $transaction->transaction_type == 'wallet_funding' ? '+' : '-' }}₦{{ number_format($transaction->amount, 2) }}
                                            </strong>
                                        </td>
                                        <td>
                                            <strong>₦{{ number_format($transaction->balance_after, 2) }}</strong>
                                        </td>
                                        <td>
                                            @if ($transaction->status == 'successful')
                                                <span class="badge bg-primary">
                                                    <i class="fas fa-check-circle me-1"></i>Success
                                                </span>
                                            @elseif($transaction->status == 'pending')
                                                <span class="badge bg-primary">
                                                    <i class="fas fa-clock me-1"></i>Pending
                                                </span>
                                            @elseif($transaction->status == 'failed')
                                                <span class="badge bg-primary">
                                                    <i class="fas fa-times-circle me-1"></i>Failed
                                                </span>
                                            @else
                                                <span class="badge bg-primary">
                                                    <i class="fas fa-undo me-1"></i>Reversed
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            <span class="d-block">{{ $transaction->created_at->format('M j, Y') }}</span>
                                            <small
                                                class="text-muted">{{ $transaction->created_at->format('h:i A') }}</small>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="text-muted">
                                Showing {{ $transactions->firstItem() }} to {{ $transactions->lastItem() }} of
                                {{ $transactions->total() }} transactions
                            </div>
                            <div>
                                {{ $transactions->links('vendor.pagination.bootstrap-5') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    @push('styles')
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
        <style>
            .bg-purple {
                background-color: #6f42c1 !important;
            }

            code {
                font-size: 0.875rem;
            }
        </style>
    @endpush

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Initialize Flatpickr
                flatpickr('.datepicker', {
                    dateFormat: 'Y-m-d',
                    maxDate: 'today',
                    onChange: function(selectedDates, dateStr, instance) {
                        // Auto-submit form when date is selected
                        document.getElementById('filterForm').submit();
                    }
                });
            });
        </script>
    @endpush
@endsection
