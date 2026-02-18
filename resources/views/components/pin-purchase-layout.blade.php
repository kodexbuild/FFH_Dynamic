 <div class="barcode-content-list">
     <div class="alert bg-primary-transparent alert-dismissible fade show mb-4">
         <div>
             <i class="ti ti-info-circle fs-14 text-orange me-2"></i>Purchase ePins <a href="javascript:void(0);"
                 class="link-orange text-decoration-underline fw-semibold" data-bs-toggle="modal"
                 data-bs-target="#add-stock"></a>
         </div>
         <button type="button" class="btn-close text-gray-9 fs-14" data-bs-dismiss="alert" aria-label="Close"><i
                 class="ti ti-x"></i></button>
     </div>
     <form action="{{ route('user.pins.purchase') }}" method="POST" id="pin-form">
         @csrf

         <div class="row ">
             <div class="col-md-6">
                 <!-- Network and Denomination Selection -->
                 <div class="row">
                     <div class="col-lg-12 col-12">
                         <div class="row seacrh-barcode-item mb-1">
                             <div class="col-sm-6 mb-3">
                                 <label class="form-label">Select Network<span class="text-danger ms-1">*</span></label>
                                 <select class="form-select" name="network" id="network" required>
                                     <option value="">Select Network</option>
                                     <option value="MTN">MTN</option>
                                     <option value="AIRTEL">AIRTEL</option>
                                     <option value="GLO">GLO</option>
                                     <option value="9MOBILE">9MOBILE</option>
                                 </select>
                                 @error('network')
                                     <span class="text-danger">{{ $message }}</span>
                                 @enderror
                             </div>

                             <div class="col-sm-6 mb-3">
                                 <label class="form-label">Select Denomination<span
                                         class="text-danger ms-1">*</span></label>
                                 <select class="form-select" name="denomination" id="denomination" required disabled>
                                     <option value="">Select Denomination</option>
                                 </select>
                                 @error('denomination')
                                     <span class="text-danger">{{ $message }}</span>
                                 @enderror
                             </div>
                         </div>
                     </div>
                 </div>

                 <div class="row">
                     <div class="col-lg-12">
                         <div class="mb-3">
                             <label class="form-label">Select Quantity<span class="text-danger ms-1">*</span></label>
                             <select class="form-select" name="quantity" id="quantity" required>
                                 <option selected disabled>Select Quantity</option>
                                 <option value="10">10 Pcs</option>
                                 <option value="20">20 Pcs</option>
                                 <option value="40">40 Pcs</option>
                                 <option value="60">60 Pcs</option>
                                 <option value="80">80 Pcs</option>
                                 <option value="100">100 Pcs</option>
                                 <option value="200">200 Pcs</option>
                                 <option value="500">500 Pcs</option>
                             </select>
                             @error('quantity')
                                 <span class="text-danger">{{ $message }}</span>
                             @enderror
                         </div>
                     </div>
                 </div>

               
             </div>

             <div class="col-md-6">
                 <!-- Order Summary -->
                 <div class="col-lg-12 mb-4">
                     <div class="card bg-light border">
                         <div class="card-body">
                             <h5 class="mb-3">Order Summary</h5>
                             <div class="row">
                                 <div class="col-md-6">
                                     <p><strong>Network:</strong> <span id="summary-network">-</span></p>
                                     <p><strong>Denomination:</strong> <span id="summary-denomination">-</span></p>
                                     <p><strong>Quantity:</strong> <span id="summary-quantity">-</span></p>
                                 </div>
                                 <div class="col-md-6">
                                     <p><strong>Unit Price:</strong> ₦<span id="summary-unit-price">0.00</span></p>
                                     <p><strong>Total Amount:</strong> <span class="text-primary">₦<span
                                                 id="summary-total">0.00</span></span></p>
                                     <p><strong>Your Balance:</strong> <span class="text-primary"
                                             style="font-weight: 800;">₦{{ number_format(Auth::user()->wallet->balance, 2) }}</span>
                                     </p>
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>
             </div>

               <!-- Submit Button -->
                 <div class="search-barcode-button" style="margin-bottom: 20px">
                     <button type="submit" class="btn btn-primary fs-13" id="submit-btn">
                         <i class="fas fa-shopping-cart me-1"></i>Buy Pins
                     </button>
                 </div>
         </div>


     </form>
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
