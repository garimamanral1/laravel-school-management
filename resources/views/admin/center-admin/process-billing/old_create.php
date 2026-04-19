@extends('admin.center-admin.layouts.main')

@section('main-container')
<div class="container">
    <div class="page-inner">
       <div class="page-header">
            <h3 class="fw-bold mb-3">Process Billing</h3>
            <ul class="breadcrumbs mb-3">
                <li class="nav-home"><a href="{{ route('center.admin.dashboard') }}"><i class="icon-home"></i></a></li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="{{ route('center.admin.process.billing.index') }}">Invoice</a></li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><span>Billing</span></a></li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Customer Billing</div>
                    </div>

                    {{-- Hidden Form --}}
                    <form id="billForm" method="POST" action="{{ route('center.admin.billing.store') }}" target="_blank">
                        @csrf
                        <input type="hidden" name="customer_id" id="customer_id">
                        <input type="hidden" name="items" id="items">
                        <input type="hidden" name="discount_percent" id="discount_percent">
                        <input type="hidden" name="gst" id="gst">
                        <input type="hidden" name="payment_method" id="payment_method">
                    </form>

                    <div class="card-body">

                        {{-- ERROR --}}
                        {{-- @if(session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif --}}

                        <div class="row">

                            {{-- CUSTOMER --}}
                            <div class="col-md-6 mb-3">
                                <label>Customer</label>
                                <select name="customer_id_select" class="form-control">
                                    <option value="">Select Customer</option>
                                    @foreach($customers as $customer)
                                        <option value="{{ $customer->id }}">
                                            {{ $customer->user->name }} ({{ $customer->customer_id }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- GST --}}
                            <div class="col-md-3 mb-3">
                                <label>GST</label>
                                <select name="gst_select" class="form-control">
                                    <option value="no">No</option>
                                    <option value="yes">Yes</option>
                                </select>
                            </div>

                            {{-- PAYMENT --}}
                            <div class="col-md-3 mb-3">
                                <label>Payment</label>
                                <select name="payment_method_select" class="form-control">
                                    <option value="">Select</option>
                                    <option value="cash">Cash</option>
                                    <option value="online">Online</option>
                                </select>
                            </div>

                        </div>
                    </div>
                    <hr>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <label>Product</label>
                                <select id="itemSelectData" class="form-control" disabled {{ $items->isEmpty() ? 'disabled' : '' }}>
                                    <option value="">Select Product</option>
                                    @foreach($items as $item)
                                        @php
                                            // Get the stock for the current center
                                            $stock = $item->productStock->first(); 
                                        @endphp
                                        <option value="{{ $item->id }}"
                                                data-price="{{ $item->price }}"
                                                data-stock="{{ $stock->quantity ?? 0 }}"
                                                data-low-stock="{{ $stock->low_stock_limit ?? 0 }}"
                                                >
                                            {{ $item->name }} (₹{{ $item->price }}) - Stock: {{ $stock->quantity ?? 0 }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label>Stock</label>
                                <input type="text" id="stockDisplay" class="form-control" readonly>
                            </div>
                            <div class="col-md-2">
                                <label>Quantity</label>
                                <input type="number" id="qty" class="form-control">
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button class="btn btn-primary w-100" onclick="addToCart()">Add</button>
                            </div>
                        </div>
                        <hr>
                        {{-- CART --}}
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="cartBody"></tbody>
                        </table>
                        {{-- TOTAL --}}
                        <div class="row">
                            <div class="col-md-6">
                                <h5>Total: ₹<span id="grandTotal">0</span></h5>
                                <h6>Discount: ₹<span id="discountAmount">0</span></h6>
                                <h6>GST: ₹<span id="gstAmount">0</span></h6>
                                <h4>Final: ₹<span id="finalAmount">0</span></h4>
                            </div>

                            <div class="col-md-6 text-end">
                                <button class="btn btn-success" onclick="saveBill()">Save & Print</button>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
        
@endsection

@push('scripts')
<script src="{{ asset('assets/js/core/jquery-3.7.1.min.js') }}"></script>

<script>

    let cart = [];
    let discountPercent = {{ $discountPercent ?? 0 }};

    // Enable product after customer select
    $('select[name="customer_id_select"]').change(function(){
        $('#itemSelectData').prop('disabled', !$(this).val());
    });

    // Show stock
    $('#itemSelectData').change(function(){
        let stock = $(this).find(':selected').data('stock') || 0;
        $('#stockDisplay').val(stock);
        let lowStock = $(this).find(':selected').data('low-stock') || 5;
        console.log(lowStock);

        if(stock <= lowStock && stock >= 0){
            alert(`Low Stock: ${stock}`);
        }
    });

    // ADD CART
    function addToCart(){

        let item = $('#itemSelectData option:selected');
        let id = item.val();
        let name = item.text();
        let price = parseFloat(item.data('price'));
        let stock = parseInt(item.data('stock'));
        let qty = parseInt($('#qty').val());

        if(!id){ alert('Select product'); return; }
        if(!qty || qty <= 0){ alert('Enter Quantity'); return; }

        if(qty > stock){
            alert(`Insufficient stock! Only ${stock} units are available.`);
            return;
        }

        let exist = cart.find(i => i.id == id);
        console.log(exist);

        if(exist){
            if(exist.qty + qty > stock){
                alert(`Stock exceeded`);
                return;
            }
            exist.qty += qty;
            exist.total = exist.qty * exist.price;
        }else{
            cart.push({id, name, price, qty, total: price*qty});
        }

        renderCart();
        $('#qty').val('');
    }

    // RENDER CART
    function renderCart(){
        let html = '';
        let total = 0;

        cart.forEach((item, i)=>{
            total += item.total;

            html += `<tr>
                <td>${item.name}</td>
                <td>₹${item.price}</td>
                <td>${item.qty}</td>
                <td>₹${item.total}</td>
                <td><button onclick="removeItem(${i})">Remove</button></td>
            </tr>`;
        });

        $('#cartBody').html(html);
        $('#grandTotal').text(total);

        calculateFinal();
    }

    // REMOVE
    function removeItem(i){
        cart.splice(i,1);
        renderCart();
    }

    // CALCULATE
    function calculateFinal(){

        let total = cart.reduce((sum,i)=>sum+i.total,0);
        let discount = (total * discountPercent)/100;
        let afterDiscount = total - discount;

        let gst = $('select[name="gst_select"]').val() === 'yes'
            ? afterDiscount * 0.18 : 0;

        $('#discountAmount').text(discount.toFixed(2));
        $('#gstAmount').text(gst.toFixed(2));
        $('#finalAmount').text((afterDiscount+gst).toFixed(2));
    }

    // SAVE BILL
    function saveBill(){

        let customer = $('select[name="customer_id_select"]').val();
        let payment = $('select[name="payment_method_select"]').val();

        if(!customer){ alert('Select customer'); return; }
        if(!payment){ alert('Select payment'); return; }
        if(cart.length == 0){ alert('Cart empty'); return; }

        // FINAL STOCK CHECK
        for(let item of cart){
            let option = $(`#itemSelectData option[value="${item.id}"]`);
            let stock = parseInt(option.data('stock'));

            if(item.qty > stock){
                alert(` ${item.name} stock changed`);
                return;
            }
        }

        $('#customer_id').val(customer);
        $('#payment_method').val(payment);
        $('#gst').val($('select[name="gst_select"]').val());
        $('#discount_percent').val(discountPercent);
        $('#items').val(JSON.stringify(cart));

        $('#billForm').submit(); 

        cart = [];
        renderCart();
    }

</script>
@endpush