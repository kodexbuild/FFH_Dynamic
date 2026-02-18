@extends('layout.user')
@section('content')
    <div class="content" style="padding-bottom: 20px;">
        <x-dashboard-header />


        <x-pin-purchase-layout />
       
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const networkSelect = document.getElementById('network');
            const denominationSelect = document.getElementById('denomination');
            const quantitySelect = document.getElementById('quantity');
            const submitBtn = document.getElementById('submit-btn');

            // Get user's balance from Laravel (converted to JavaScript number)
            const userBalance = parseFloat({{ Auth::user()->wallet->balance }});

            // PRICING
            const pricing = {
                MTN: {
                    100: 97,
                    200: 194,
                    500: 485,
                    1000: 970,
                    1500: 1455,
                },
                AIRTEL: {
                    100: 96,
                    200: 192,
                    500: 481,
                    1000: 963,
                },
                GLO: {
                    100: 96,
                    200: 192,
                    500: 481,
                    1000: 963,
                },
                '9MOBILE': {
                    100: 94.50,
                    200: 189,
                    500: 472,
                    1000: 945,
                },
            };

            let currentUnitPrice = 0;
            let currentDenomValue = '';

            // When network changes
            networkSelect.addEventListener('change', function() {
                const network = this.value;
                denominationSelect.innerHTML = '<option value="">Select Denomination</option>';
                denominationSelect.disabled = !network;
                currentUnitPrice = 0;
                currentDenomValue = '';

                if (network && pricing[network]) {
                    Object.entries(pricing[network]).forEach(([denom, price]) => {
                        const option = document.createElement('option');
                        option.value = denom; // Numeric value (e.g., 100)
                        option.text = `₦${denom} [₦${price} per card]`;
                        option.dataset.price = price;
                        option.dataset.denom = denom;
                        denominationSelect.appendChild(option);
                    });
                }

                updateSummary();
            });

            // When denomination changes
            denominationSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                currentUnitPrice = parseFloat(selectedOption.dataset.price) || 0;
                currentDenomValue = selectedOption.dataset.denom || '';
                updateSummary();
            });

            // When quantity changes
            quantitySelect.addEventListener('change', updateSummary);

            // Update order summary
            function updateSummary() {
                const network = networkSelect.value;
                const denomination = currentDenomValue ? `₦${currentDenomValue}` : '-';
                const quantity = parseInt(quantitySelect.value) || 0;
                const totalAmount = currentUnitPrice * quantity;

                document.getElementById('summary-network').textContent = network ? network : '-';
                document.getElementById('summary-denomination').textContent = denomination;
                document.getElementById('summary-quantity').textContent = quantity ? `${quantity} Cards` : '-';
                document.getElementById('summary-unit-price').textContent = currentUnitPrice.toFixed(2);
                document.getElementById('summary-total').textContent = totalAmount.toFixed(2);

                // Check balance
                if (quantity > 0 && totalAmount > userBalance) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fas fa-exclamation-triangle me-1"></i>Insufficient Balance';
                    submitBtn.className = 'btn btn-danger fs-13';
                } else if (quantity > 0 && network && currentDenomValue) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fas fa-shopping-cart me-1"></i>Buy Pins';
                    submitBtn.className = 'btn btn-primary fs-13';
                } else {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fas fa-shopping-cart me-1"></i>Buy Pins';
                    submitBtn.className = 'btn btn-primary fs-13';
                }
            }
        });
    </script>
@endsection
