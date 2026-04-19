<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
var options = {
    "key": "{{ $key }}",
    "amount": "{{ $amount }}", // in paise
    "currency": "INR",
    "name": "{{ $plan }}",
    "description": "Membership Payment",
    "order_id": "{{ $order_id }}",

    //  Success Handler
    "handler": function (response){
        // Send payment info to backend to verify & update DB
        $.post("{{ route('membership.verify') }}", {
            _token: "{{ csrf_token() }}",
            razorpay_payment_id: response.razorpay_payment_id,
            razorpay_order_id: response.razorpay_order_id,
            razorpay_signature: response.razorpay_signature
        }, function(data){
            // Redirect to Thank You page
            window.location.href = "{{ route('thank.you') }}";
        });
    },

    //  Modal dismissal handler
    "modal": {
        "ondismiss": function(){
            // User closed popup, go to failure page
            window.location.href = "{{ route('payment.failed') }}";
        }
    },

    "theme": {
        "color": "#3399cc"
    }
};

// Open Razorpay Checkout
var rzp1 = new Razorpay(options);
rzp1.open();
</script>