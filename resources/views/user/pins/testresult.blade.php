@extends('layout.user')
@section('content')
    <div class="content">

        <x-dashboard-header />

        <div class="page-header">
            <div class="page-title">
                <h4>Pin Purchase History</h4>
                <h6>View all your recharge card purchases</h6>
            </div>
            <div class="page-btn">
                <a href="{{ route('user.pins.index') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i>Buy New Pins
                </a>
            </div>
        </div>

        <!-- Filters Section -->
        <div class="card mb-3">
            <div class="card-body">
                <form method="GET" action="{{ route('user.pins.history') }}" id="filterForm">
                    <div class="row g-3">
                        <!-- Network Filter -->
                        <div class="col-md-3">
                            <label class="form-label">Network</label>
                            <select name="network" class="form-select" onchange="this.form.submit()">
                                <option value="all" {{ request('network', 'all') == 'all' ? 'selected' : '' }}>All
                                    Networks</option>
                                <option value="MTN" {{ request('network') == 'MTN' ? 'selected' : '' }}>MTN</option>
                                <option value="AIRTEL" {{ request('network') == 'AIRTEL' ? 'selected' : '' }}>AIRTEL
                                </option>
                                <option value="GLO" {{ request('network') == 'GLO' ? 'selected' : '' }}>GLO</option>
                                <option value="9MOBILE" {{ request('network') == '9MOBILE' ? 'selected' : '' }}>9MOBILE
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
                                <input type="text" name="search" class="form-control" placeholder="Batch Ref / Tx ID"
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
                            @if (request()->hasAny(['network', 'start_date', 'end_date', 'search']))
                                <a href="{{ route('user.pins.history') }}" class="btn btn-secondary btn-sm">
                                    <i class="fas fa-times me-1"></i>Clear Filters
                                </a>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
        </div>

        @if ($pinTransactions->isEmpty())
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="fas fa-receipt fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No pin purchases available</h5>
                    <p class="text-muted">
                        @if (request()->hasAny(['network', 'start_date', 'end_date', 'search']))
                            Try adjusting your filters to see more results.
                        @else
                            You haven't purchased any recharge cards yet.
                        @endif
                    </p>
                    @if (!request()->hasAny(['network', 'start_date', 'end_date', 'search']))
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
                                    <th>Action</th>
                                    <th>Network</th>
                                    <th>Unit Price</th>
                                    <th>Total Amount</th>
                                    <th>Batch Ref/TxID</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pinTransactions as $index => $pinTransaction)
                                    <tr>
                                        <td>{{ $pinTransactions->firstItem() + $index }}</td>
                                        <td>
                                            <div>
                                                {{-- to print immediately, no more result  --}}
                                                <a href="{{ route('user.pins.result', $pinTransaction->batch_ref) }}"
                                                    class="btn btn-sm btn-primary" title="View & Print">
                                                    <i class="fas fa-print"></i>
                                                    Print 40/PG
                                                </a>
                                                <a href="{{ route('user.pins.result', $pinTransaction->batch_ref) }}"
                                                    class="btn btn-sm btn-primary" title="View & Print">
                                                    <i class="fas fa-print"></i>
                                                    Print 60/PG
                                                </a>
                                            </div>
                                        </td>
                                        <td style="font-size: 12px">
                                            <strong>
                                                {{ $pinTransaction->network }}
                                                {{ number_format($pinTransaction->denomination) }},
                                                {{ $pinTransaction->quantity }} PCS
                                            </strong>
                                        </td>

                                        <td>₦{{ number_format($pinTransaction->unit_price, 2) }}</td>
                                        <td>
                                            <strong
                                                class="text-primary">₦{{ number_format($pinTransaction->total_amount, 2) }}</strong>
                                        </td>
                                        <td>
                                            <strong>{{ $pinTransaction->batch_ref }}</strong><br>
                                            <small
                                                class="text-muted">{{ $pinTransaction->transaction->transaction_id ?? 'N/A' }}</small>
                                        </td>
                                        <td>
                                            <span class="d-block">{{ $pinTransaction->created_at->format('d M Y') }}</span>
                                            <small
                                                class="text-muted">{{ $pinTransaction->created_at->format('h:i A') }}</small>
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
                                Showing {{ $pinTransactions->firstItem() }} to {{ $pinTransactions->lastItem() }} of
                                {{ $pinTransactions->total() }} transactions
                            </div>
                            <div>
                                {{ $pinTransactions->links('vendor.pagination.bootstrap-5') }}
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

{{-- <a class="dropdown-item"
    href="{{ route('user.pins.result', ['batch_ref' => $pinTransaction->batch_ref, 'cards_per_page' => 40, 'paper_size' => 'A4']) }}"
    target="_blank">
    <i class="fas fa-file-alt me-1"></i> 40 Cards/Page
</a> --}}
