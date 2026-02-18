@extends('layout.user')
@section('content')
    <div class="content">
        <div class="page-header no-print">
            <div class="page-title">
                <h4>Purchase Successful!</h4>
                <h6>Batch: {{ $pinTransaction->batch_ref }}</h6>
            </div>
        </div>

        <div class="alert alert-success no-print">
            <i class="fas fa-check-circle me-2"></i>
            Successfully generated {{ $pinTransaction->quantity }} recharge cards!
        </div>

        <!-- Summary -->
        <div class="card mb-4 no-print">
            <div class="card-header bg-primary text-white">
                <h5>Purchase Summary</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Batch Ref:</strong> {{ $pinTransaction->batch_ref }}</p>
                        <p><strong>Network:</strong> {{ $pinTransaction->network }}</p>
                        <p><strong>Denomination:</strong> ₦{{ number_format($pinTransaction->denomination) }}</p>
                        <p><strong>Quantity:</strong> {{ $pinTransaction->quantity }} Cards</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Unit Price:</strong> ₦{{ number_format($pinTransaction->unit_price, 2) }}</p>
                        <p><strong>Total Paid:</strong> <span
                                class="text-primary fs-4">₦{{ number_format($pinTransaction->total_amount, 2) }}</span></p>
                        <p><strong>Date:</strong>  {{ $pinTransaction->created_at->format('d M Y, h:i A') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pins Table -->
        <div class="card no-print">
            <div class="card-header">
                <h5>Generated Pins</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-sm">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Reference</th>
                                <th>S/N (20 digits)</th>
                                <th>PIN (16 digits)</th>
                                <th>Date & Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pinTransaction->pins as $pin)
                                <tr>
                                    <td>{{ $pin['card_number'] }}</td>
                                  
                                    <td><strong>{{ $pin['ref'] }}</strong></td>
                                    <td><span>{{ $pin['serial'] }}</span></td>
                                    <td><span class="text-primary">{{ $pin['pin'] }}</span></td>
                                    <td>{{ $pinTransaction->created_at->format('d/m/Y h:i A') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>




        <!-- Action Buttons -->
        <div class="mt-4 mb-4 d-flex justify-content-center align-items-center gap-2 no-print">
            <a href="{{ route('user.pins.index') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>Buy More Pins
            </a>
            <a href="{{ route('user.pins.download', $pinTransaction->batch_ref) }}" class="btn btn-secondary" target="_blank">
                <i class="fas fa-print me-1"></i>Print Pin
            </a>
        </div>
    </div>
@endsection
