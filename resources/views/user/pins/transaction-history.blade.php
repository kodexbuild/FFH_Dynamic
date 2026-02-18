@extends('layout.user')
@section('content')
    <div class="content">

        <x-dashboard-header />

        <div class="page-header">
            <div class="page-title">
                <h4>Pin Transaction History</h4>
                <h6>View all your pin purchase transactions</h6>
            </div>
            <div class="page-btn">
                <a href="{{ route('user.pins.index') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i>Buy New Pins
                </a>
                <a href="{{ route('user.pins.history') }}" class="btn btn-primary">
                    <i class="fas fa-print me-1"></i>Print Vouchers
                </a>
            </div>
        </div>

        <!-- Filters Section -->
        <div class="card mb-3">
            <div class="card-body">
                <form method="GET" action="{{ route('user.pins.transactions') }}" id="filterForm">
                    <div class="row g-3">
                        <!-- Status Filter -->
                        <div class="col-md-3">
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
                        <div class="col-md-3">
                            <label class="form-label">Start Date</label>
                            <input type="text" name="start_date" class="form-control datepicker" placeholder="Start Date"
                                value="{{ request('start_date') }}" autocomplete="off">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">End Date</label>
                            <input type="text" name="end_date" class="form-control datepicker" placeholder="End Date"
                                value="{{ request('end_date') }}" autocomplete="off">
                        </div>

                        <!-- Search -->
                        <div class="col-md-3">
                            <label class="form-label">Search</label>
                            <div class="input-group">
                                <input type="text" name="search" class="form-control" placeholder="Tx ID"
                                    value="{{ request('search') }}">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="row mt-3">
                        <div class="col-12">
                            @if (request()->hasAny(['status', 'start_date', 'end_date', 'search']))
                                <a href="{{ route('user.pins.transactions') }}" class="btn btn-secondary btn-sm">
                                    <i class="fas fa-times me-1"></i>Clear Filters
                                </a>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
        </div>

        @if ($transactions->isEmpty())
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="fas fa-receipt fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No transactions available</h5>
                    <p class="text-muted">
                        @if (request()->hasAny(['status', 'start_date', 'end_date', 'search']))
                            Try adjusting your filters to see more results.
                        @else
                            You haven't made any pin purchase transactions yet.
                        @endif
                    </p>
                    @if (!request()->hasAny(['status', 'start_date', 'end_date', 'search']))
                        <a href="{{ route('user.pins.index') }}" class="btn btn-primary mt-3">
                            <i class="fas fa-plus me-1"></i>Purchase Pins Now
                        </a>
                    @endif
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
                                    <th>Description</th>
                                    <th>Amount</th>
                                    <th>Balance After</th>
                                    <th>Date</th>
                                    {{-- <th>Action</th> --}}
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
                                            {{-- <span class="d-block fw-bold">{{ $transaction->description }}</span> --}}
                                            @if ($transaction->transactionable)
                                                <small class="text-primary">
                                                    {{ $transaction->transactionable->network ?? '' }}
                                                    @if ($transaction->transactionable->denomination)
                                                        - ₦{{ number_format($transaction->transactionable->denomination) }}
                                                        × {{ $transaction->transactionable->quantity }} PCS
                                                    @endif
                                                </small>
                                            @endif
                                        </td>
                                        <td>
                                            <strong class="text-primary">
                                                -₦{{ number_format($transaction->amount, 2) }}
                                            </strong>
                                        </td>
                                        <td>
                                            <strong
                                                class="text-primary">₦{{ number_format($transaction->balance_after, 2) }}</strong>
                                            <br>
                                            <small class="text-muted">
                                                Before: ₦{{ number_format($transaction->balance_before, 2) }}
                                            </small>
                                        </td>

                                        <td>
                                            <span class="d-block">{{ $transaction->created_at->format('M j, Y') }}</span>
                                            <small
                                                class="text-muted">{{ $transaction->created_at->format('h:i A') }}</small>
                                        </td>
                                        {{-- <td>
                                            @if ($transaction->status == 'successful' && $transaction->transactionable)
                                                <a href="{{ route('user.pins.result', $transaction->transactionable->batch_ref) }}"
                                                    class="btn btn-sm btn-secondary" title="View & Print Voucher">
                                                    <i class="fas fa-print"></i>
                                                </a>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td> --}}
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
            code {
                font-size: 0.875rem;
                padding: 0.25rem 0.5rem;
                background-color: #f8f9fa;
                border-radius: 4px;
            }

            .table td {
                vertical-align: middle;
            }
        </style>
    @endpush

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                flatpickr('.datepicker', {
                    dateFormat: 'Y-m-d',
                    maxDate: 'today',
                });
            });
        </script>
    @endpush
@endsection
