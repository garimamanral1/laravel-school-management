<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
(function () {

    let isProcessing = false; // duplicate calls

    var options = {
        key: "{{ $key }}",
        amount: "{{ $amount }}", 
        currency: "INR",
        name: "{{ $plan }}",
        description: "Membership Payment",
        order_id: "{{ $order_id }}",

        handler: function (response) {

            if (isProcessing) return;
            isProcessing = true;

            // show loader
            console.log("Processing payment...");

            $.ajax({
                url: "{{ route('membership.verify') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    razorpay_payment_id: response.razorpay_payment_id,
                    razorpay_order_id: response.razorpay_order_id,
                    razorpay_signature: response.razorpay_signature
                },

                success: function (data) {
                    if (data.status === 'success') {
                        redirectUser('success');
                    } else {
                        redirectUser('failed');
                    }
                },

                error: function () {
                    redirectUser('failed');
                }
            });
        },

        modal: {
            ondismiss: function () {
                redirectUser('cancelled');
            }
        },

        theme: {
            color: "#3399cc"
        }
    };

    var rzp = new Razorpay(options);

    //  Payment Failed Event
    rzp.on('payment.failed', function (response) {
        console.error("Payment Failed:", response.error);
        redirectUser('failed');
    });

    rzp.open();

    // COMMON REDIRECT HANDLER
    function redirectUser(status) {

        let routes = {
            success: {
                center_admin: "{{ route('center.admin.payment.success') }}",
                customer: "{{ route('customer.subscription.payment.success') }}",
                default: "{{ route('payment.success') }}"
            },
            failed: {
                center_admin: "{{ route('center.admin.payment.failed') }}",
                customer: "{{ route('customer.subscription.payment.failed') }}",
                default: "{{ route('payment.failed') }}"
            },
            cancelled: {
                center_admin: "{{ route('center.admin.payment.failed') }}",
                customer: "{{ route('customer.subscription.payment.failed') }}",
                default: "{{ route('payment.failed') }}"
            }
        };

        let role = "{{ auth()->check() ? auth()->user()->role : 'guest' }}";

        let url = routes[status][role] || routes[status]['default'];

        window.location.href = url;
    }

})();
</script>