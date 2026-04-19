@extends('admin.center-admin.layouts.main')

@section('main-container')
<div class="container">
    <div class="page-inner">

        <div class="page-header">
            <h3 class="fw-bold mb-3">Process Billing</h3>
        </div>

        <div class="card">

            <div class="card-header">
                <div class="card-title">Customer Billing</div>
            </div>

            {{-- FORM --}}
            <form id="billForm" method="POST" action="{{ route('center.admin.billing.store') }}">
                @csrf
                <input type="hidden" name="customer_id" id="customer_id">
                <input type="hidden" name="items" id="items">
                <input type="hidden" name="discount_percent" id="discount_percent">
                <input type="hidden" name="gst" id="gst">
                <input type="hidden" name="payment_method" id="payment_method">
            </form>

            <div class="card-body">

                <div class="row">
                    <div class="col-md-6">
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

                    <div class="col-md-3">
                        <label>GST</label>
                        <select name="gst_select" class="form-control">
                            <option value="no">No</option>
                            <option value="yes">Yes</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label>Payment</label>
                        <select name="payment_method_select" class="form-control">
                            <option value="">Select</option>
                            <option value="cash">Cash</option>
                            <option value="online">Online</option>
                        </select>
                    </div>
                </div>

                <hr>

                {{-- PRODUCT --}}
                <div class="row">
                    <div class="col-md-4">
                        <label>Product</label>
                        <select id="itemSelectData" class="form-control" disabled>
                            <option value="">Select Product</option>
                            @foreach($items as $item)
                                @php $stock = $item->productStock->first(); @endphp
                                <option value="{{ $item->id }}"
                                    data-price="{{ $item->price }}"
                                    data-stock="{{ $stock->quantity ?? 0 }}">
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
                        <label>Qty</label>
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
                            <th>Qty</th>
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
@endsection


@push('scripts')
<script src="{{ asset('assets/js/core/jquery-3.7.1.min.js') }}"></script>

<script>

let cart = [];
let discountPercent = {{ $discountPercent ?? 0 }};

// Enable product
$('select[name="customer_id_select"]').change(function(){
    $('#itemSelectData').prop('disabled', !$(this).val());
});

// Show stock
$('#itemSelectData').change(function(){
    let stock = $(this).find(':selected').data('stock') || 0;
    $('#stockDisplay').val(stock);
});

// ADD
function addToCart(){
    let item = $('#itemSelectData option:selected');
    let id = item.val();
    let name = item.text();
    let price = parseFloat(item.data('price'));
    let stock = parseInt(item.data('stock'));
    let qty = parseInt($('#qty').val());

    if(!id || !qty) return alert('Fill all fields');
    if(qty > stock) return alert('Stock exceeded');

    let exist = cart.find(i => i.id == id);

    if(exist){
        exist.qty += qty;
        exist.total = exist.qty * exist.price;
    } else {
        cart.push({id, name, price, qty, total: price * qty});
    }

    renderCart();
    $('#qty').val('');
}

// RENDER
function renderCart(){
    let html = '', total = 0;

    cart.forEach((item,i)=>{
        total += item.total;

        html += `<tr>
            <td>${item.name}</td>
            <td>₹${item.price}</td>
            <td>${item.qty}</td>
            <td>₹${item.total}</td>
            <td>
                <button class="btn btn-link text-danger p-0" onclick="removeItem(${i})">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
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
    let gst = $('select[name="gst_select"]').val() === 'yes' ? afterDiscount * 0.18 : 0;

    $('#discountAmount').text(discount.toFixed(2));
    $('#gstAmount').text(gst.toFixed(2));
    $('#finalAmount').text((afterDiscount+gst).toFixed(2));
}

// SAVE BILL (UPDATED)
function saveBill(){

    let customer = $('select[name="customer_id_select"]').val();
    let payment = $('select[name="payment_method_select"]').val();

    if(!customer) return alert('Select customer');
    if(!payment) return alert('Select payment');
    if(cart.length === 0) return alert('Cart empty');

    $('#customer_id').val(customer);
    $('#payment_method').val(payment);
    $('#gst').val($('select[name="gst_select"]').val());
    $('#discount_percent').val(discountPercent);
    $('#items').val(JSON.stringify(cart));

    let formData = new FormData(document.getElementById('billForm'));

    fetch("{{ route('center.admin.billing.store') }}", {
        method: "POST",
        body: formData,
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(res => res.blob())
    .then(blob => {

        // OPEN PDF
        let url = window.URL.createObjectURL(blob);
        window.open(url, '_blank');

        // SUCCESS POPUP
        alert('✅ Billing saved successfully');

        cart = [];
        renderCart();
    })
    .catch(() => alert('Error saving billing'));
}

</script>
@endpush