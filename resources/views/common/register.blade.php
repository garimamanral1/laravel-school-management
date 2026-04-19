@extends('common.layouts.app') {{-- Path to your layout file --}}

@section('main-container')

  <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-lg overflow-hidden">
                        <div class="row g-0">
                            <div class="col-md-5 d-none d-md-block" style="background: url('https://images.unsplash.com/photo-1500937386664-56d1dfef3854?auto=format&fit=crop&w=800&q=80') center/cover;">
                                <div class="h-100 w-100" style="background: rgba(46, 125, 50, 0.6); backdrop-filter: blur(2px);">
                                    <div class="p-5 text-white">
                                        <h2 class="fw-bold mb-4">Welcome to the Community!</h2>
                                        <p class="mb-4">Get access to exclusive resources, expert training, and smart farming tools.</p>
                                        <ul class="list-unstyled">
                                            <li class="mb-2"><i class="fas fa-check me-2"></i> Free Soil Analysis</li>
                                            <li class="mb-2"><i class="fas fa-check me-2"></i> Market Price Alerts</li>
                                            <li class="mb-2"><i class="fas fa-check me-2"></i> Expert Consultations</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-7">
                                <div class="card-body p-4 p-md-5">
                                    @if ($errors->any())
                                        <div style="color: red; border: 1px solid red; padding: 10px; margin-bottom: 20px;">
                                            <strong>Validation Errors:</strong>
                                            <ul>
                                                @foreach ($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif

                                    <h3 class="fw-bold mb-4">Customer Registration</h3>
                                    <form method="POST" action="{{ route('customer.store') }}">
                                        @csrf
                                        <div class="row g-3">
                                            <div class="col-12">
                                                <label class="form-label small fw-bold">Full Name</label>
                                                <input type="text" class="form-control rounded-pill" value="{{ old('full_name') }}" name ="full_name" placeholder="Enter Full Name" required>
                                                @error('full_name')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label small fw-bold">Father Name</label>
                                                <input type="text" class="form-control rounded-pill" value="{{ old('father_name') }}" name="father_name" placeholder="Enter Father Name" required>
                                                @error('father_name')
                                                        <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label small fw-bold">Mobile Number</label>
                                                <input type="tel" class="form-control rounded-pill" value="{{ old('mobile_number') }}" name="mobile_number" placeholder="Phone number" required>
                                                @error('mobile_number')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label small fw-bold">Email</label>
                                                <input type="email" class="form-control rounded-pill" value="{{ old('email') }}" name="email" placeholder="Enter Email" required>
                                                @error('email')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label small fw-bold">Address</label>
                                                <input type="text" class="form-control rounded-pill" value="{{ old('address') }}" placeholder="Enter Address" name="address" required>
                                                @error('address')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror  
                                            </div>                
                                            <div class="col-md-6">
                                                <label class="form-label small fw-bold">State</label>
                                                <input type="text" class="form-control rounded-pill" value="{{ old('state') }}" name="state" placeholder="Enter state" required>
                                                @error('state')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>    
                                            <div class="col-md-6">
                                                <label class="form-label small fw-bold">District</label>
                                                <input type="text" class="form-control rounded-pill" value="{{ old('district') }}" name="district" placeholder="Enter District" required>
                                                @error('district')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-12">
                                                <label class="form-label small fw-bold">Date of Birth</label>
                                                <input type="date" class="form-control rounded-pill" value="{{ old('dob') }}" name="dob" value="{{ old('dob') }}" required>
                                                @error('dob')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                           <div class="col-md-6">
                                                <label class="form-label small fw-bold">Membership Plan</label>
                                                   <select class="form-select rounded-pill" name="membership_plan" id="membershipPlan" required>
                                                        <option value="">Select Plan</option>
                                                        @foreach($plans as $plan)
                                                            <option 
                                                                value="{{ $plan->id }}" 
                                                                data-interval="{{ $plan->interval}}" 
                                                                data-price="{{ $plan->price }}">
                                                                {{ $plan->name }} ({{ $plan->animalType->name }})
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    @error('membership_plan')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label small fw-bold">Membership Interval</label>
                                                <input type="text" id="membershipInterval" name="membership_interval" class="form-control rounded-pill" readonly>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label small fw-bold">Membership Card Amount</label>
                                                <input type="text" id="amount" name="amount" class="form-control rounded-pill" readonly>                                                @error('amount')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label small fw-bold">Assigned Center</label>
                                                <select class="form-select rounded-pill" name="assigned_center" required >
                                                    <option value="">-- Choose a Center --</option>
                                                    @foreach($centers as $center)
                                                        <option value="{{ $center->id }}" {{ old('assigned_center') == $center->id ? 'selected' : '' }}>
                                                            {{ $center->name }}
                                                        </option>
                                                    @endforeach  
                                                </select>
                                                @error('assigned_center')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>


                                            <div class="col-12">
                                                <label class="form-label small fw-bold">Password</label>
                                                <input type="password" class="form-control rounded-pill" name="password"placeholder="Create password" required>
                                                @error('password')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-12 mt-4">
                                                
                                                <button type="submit" class="btn btn-primary w-100 rounded-pill py-3">Register & Pay</button>
                                            </div>
                                            <p class="text-center mt-3 small ">Already a member? <a href="{{ route('user.login') }}" class=" fw-bold">Sign In</a></p>
                                        </div> 
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
 @endsection
@push('scripts')
<script>
$(document).ready(function () {

    function updateIntervalAndAmount() {
        let selectedPlan = $('#membershipPlan').find(':selected');

        let interval = selectedPlan.data('interval') || '';
        let price = selectedPlan.data('price') || '';

        $('#membershipInterval').val(interval);
        $('#amount').val(price);
    }

    $('#membershipPlan').on('change', function () {
        updateIntervalAndAmount();
    });

    // On page load (for old value)
    updateIntervalAndAmount();

});
</script>
@endpush

</script>