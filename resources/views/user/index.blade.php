@extends('layout.user')
@section('content')
    <div class="content" style="padding-bottom: 20px;">


        <x-dashboard-header />


        <x-pin-purchase-layout />

        {{--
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
            <form action="" method="POST">
                @csrf
                <div class="row">
                    <div class="col-lg-6 col-12">
                        <div class="row seacrh-barcode-item mb-1">
                            <div class="col-sm-6 mb-3 seacrh-barcode-item-one">
                                <label class="form-label">Select Network<span class="text-danger ms-1">*</span></label>
                                <select class="select" onchange="selectNetwork()" id="network">
                                    <option>Select Network</option>
                                    <option value="mtn">MTN</option>
                                    <option value="airtel">AIRTEL</option>
                                    <option value="glo">GLO</option>
                                    <option value="etisalat">9mobile</option>

                                </select>
                            </div>
                            <div class="col-sm-6 mb-3 seacrh-barcode-item-one">
                                <label class="form-label">Select Denomination<span class="text-danger ms-1">*</span></label>
                                <select class="select" id="denomination">
                                    <option value="">Select Denomination</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="mb-3 search-form seacrh-barcode-item">
                            <div class="search-form">
                                <label class="form-label">Product<span class="text-danger ms-1">*</span></label>
                                <div class="position-relative">
                                    <select class="select" id="quantity">
                                        <option selected disabled >Select Quantity</option>
                                         <option value="10">10 Pcs</option>
                                        <option value="20">20 Pcs</option>
                                        <option value="40">40 Pcs</option>
                                        <option value="60">60 Pcs</option>
                                        <option value="80">80 Pcs</option>
                                        <option value="100">100 Pcs</option>
                                        <option value="200">200 Pcs</option>
                                    </select>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>


                <div class="col-lg-12">
                    <div class="p-3 bg-light rounded border mb-3">
                        <div class="table-responsive rounded border">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>SKU</th>
                                        <th>Code</th>
                                        <th>Qty</th>
                                        <th class="text-center no-sort bg-secondary-transparent"></th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <a href="javascript:void(0);" class="avatar avatar-md me-2">
                                                    <img src="assets/img/products/stock-img-02.png" alt="product">
                                                </a>
                                                <a href="javascript:void(0);">Nike Jordan</a>
                                            </div>
                                        </td>
                                        <td>PT002</td>
                                        <td>HG3FK</td>
                                        <td>
                                            <div class="product-quantity border-secondary-transparent">
                                                <span class="quantity-btn"><i data-feather="minus-circle"
                                                        class="feather-search"></i></span>
                                                <input type="text" class="quntity-input" value="4">
                                                <span class="quantity-btn">+<i data-feather="plus-circle"
                                                        class="plus-circle"></i></span>

                                            </div>
                                        </td>
                                        <td class="action-table-data">
                                            <div class="edit-delete-action">
                                                <a data-bs-toggle="modal" data-bs-target="#delete-modal"
                                                    class="barcode-delete-icon" href="javascript:void(0);">
                                                    <i data-feather="trash-2" class="feather-trash-2"></i>
                                                </a>
                                            </div>

                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <a href="javascript:void(0);" class="avatar avatar-md me-2">
                                                    <img src="assets/img/products/stock-img-03.png" alt="product">
                                                </a>
                                                <a href="javascript:void(0);">Apple Series 5 Watch</a>
                                            </div>
                                        </td>
                                        <td>PT003</td>
                                        <td>TEUIU7</td>
                                        <td>
                                            <div class="product-quantity border-secondary-transparent">
                                                <span class="quantity-btn"><i data-feather="minus-circle"
                                                        class="feather-search"></i></span>
                                                <input type="text" class="quntity-input" value="4">
                                                <span class="quantity-btn">+<i data-feather="plus-circle"
                                                        class="plus-circle"></i></span>
                                            </div>
                                        </td>
                                        <td class="action-table-data">
                                            <div class="edit-delete-action">
                                                <a data-bs-toggle="modal" data-bs-target="#delete-modal"
                                                    class="barcode-delete-icon" href="javascript:void(0);">
                                                    <i data-feather="trash-2" class="feather-trash-2"></i>
                                                </a>
                                            </div>

                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>

                <div class="paper-search-size">
                    <div class="row align-items-center">
                        <div class="col-lg-6">
                            <div class="mb-0">
                                <label class="form-label">Paper Size<span class="text-danger ms-1">*</span></label>
                                <select class="select">
                                    <option>Select</option>
                                    <option>A3</option>
                                    <option>A4</option>
                                    <option>A5</option>
                                    <option>A6</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-6 pt-3">
                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="search-toggle-list">
                                        <p>Show Store Name</p>
                                        <div class="m-0">
                                            <div
                                                class="status-toggle modal-status d-flex justify-content-between align-items-center">
                                                <input type="checkbox" id="user7" class="check" checked>
                                                <label for="user7" class="checktoggle mb-0"></label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-4">
                                    <div class="search-toggle-list">
                                        <p>Show Product Name</p>
                                        <div class="m-0">
                                            <div
                                                class="status-toggle modal-status d-flex justify-content-between align-items-center">
                                                <input type="checkbox" id="user8" class="check" checked>
                                                <label for="user8" class="checktoggle mb-0"></label>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <div class="col-sm-4">
                                    <div class="search-toggle-list">
                                        <p>Show Price</p>
                                        <div class="m-0">
                                            <div
                                                class="status-toggle modal-status d-flex justify-content-between align-items-center">
                                                <input type="checkbox" id="user9" class="check" checked>
                                                <label for="user9" class="checktoggle mb-0"> </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="search-barcode-button">
                    <button type="submit" class="btn btn-cancel btn-secondary fs-13 me-2">
                        <span><i class="fas fa-print me-1"></i></span>Buy Pins
                    </button>
                </div>
            </form>
        </div> --}}
    </div>
@endsection


