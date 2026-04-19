@extends('admin.center-admin.layouts.main')

@section('main-container')
    <div class="container">
        <div class="page-inner">
            <div class="page-header">
                <h3 class="fw-bold mb-3">Add Customer</h3>
                <ul class="breadcrumbs mb-3">
                    <li class="nav-home"><a href="{{ route('center.admin.dashboard') }}"><i class="icon-home"></i></a></li>
                    <li class="separator"><i class="icon-arrow-right"></i></li>
                    <li class="nav-item"><a href="{{ route('center.admin.customers.index') }}">Customers</a></li>
                    <li class="separator"><i class="icon-arrow-right"></i></li>
                    <li class="nav-item"><span>Create</span></li>
                </ul>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">Customer Registration Form</div>
                        </div>

                       <form action="{{ route('center.admin.customer.store') }}" method="POST">
                        @csrf

                        <div class="card-body">
                            <div class="row">

                                <!-- Full Name -->
                                <div class="col-md-6">
                                    <label>Full Name</label>
                                    <input type="text" name="full_name" value="{{ old('full_name') }}" class="form-control" required>
                                    @error('full_name')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- Father Name -->
                                <div class="col-md-6">
                                    <label>Father Name</label>
                                    <input type="text" name="father_name" value="{{ old('father_name') }}" class="form-control" required>
                                    @error('father_name')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- Mobile -->
                                <div class="col-md-6">
                                    <label>Mobile</label>
                                    <input type="text" name="mobile_number" value="{{ old('mobile_number') }}" class="form-control" required>
                                    @error('mobile_number')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- Email -->
                                <div class="col-md-6">
                                    <label>Email</label>
                                    <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
                                    @error('email')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- DOB -->
                                <div class="col-md-6">
                                    <label>Date of Birth</label>
                                    <input type="date" name="dob"  value="{{ old('dob') }}" class="form-control" required>
                                    @error('dob')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror 
                                </div>

                                <!-- Address -->
                                <div class="col-md-6">
                                    <label>Address</label>
                                    <input type="text" name="address" value="{{ old('address') }}" class="form-control" required>
                                    @error('address')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- State -->
                                <div class="col-md-6">
                                    <label>State</label>
                                    <input type="text" name="state" value="{{ old('state') }}" class="form-control" required>
                                    @error('state')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- District -->
                                <div class="col-md-6">
                                    <label>District</label>
                                    <input type="text" name="district" value="{{ old('district') }}" class="form-control" required>
                                    @error('district')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- Membership Plan -->
                               <div class="col-md-6">
                                    <label class="form-label small fw-bold">Membership Plan</label>
                                    <select class="form-select" name="membership_plan" id="membershipPlanSelect" required>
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
                                    <input type="text" id="membershipIntervalInput" name="membership_interval" class="form-control" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Membership Card Amount</label>
                                    <input type="text" id="planAmount" name="amount" class="form-control" readonly>                                               
                                     @error('amount')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- Assigned Center -->
                                <div class="col-md-6">
                                    <label>Assigned Center</label>

                                    <select name="assigned_center" class="form-control" required>
                                        <option value="">Select Center</option>

                                        @if(auth()->user()->assigned_center_id && auth()->user()->center)
                                            <option value="{{ auth()->user()->assigned_center_id }}" selected>
                                                {{ auth()->user()->center->name }}
                                            </option>
                                        @endif
                                    </select>
                                    @error('assigned_center')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- Password -->
                                <div class="col-md-6">
                                    <label>Password</label>
                                    <input type="password" name="password" class="form-control" required>
                                    @error('password')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                            </div>
                        </div>
                        <div class="card-action">
                                <button type="submit" class="btn btn-primary">Add Customer</button>

                                <a href="{{ route('centers.index') }}" class="btn btn-danger">Cancel</a>
                            </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
<script>
$(document).ready(function () {

    function updateIntervalAndAmount() {
        let selectedPlan = $('#membershipPlanSelect').find(':selected');

        let interval = selectedPlan.data('interval') || '';
        let price = selectedPlan.data('price') || '';

        $('#membershipIntervalInput').val(interval);
        $('#planAmount').val(price);
    }

    $('#membershipPlanSelect').on('change', function () {
        updateIntervalAndAmount();
    });

    // On page load, set old value if validation fails
    let oldPlanId = "{{ old('membership_plan') }}";
    if (oldPlanId) {
        $('#membershipPlanSelect').val(oldPlanId);
    }

    updateIntervalAndAmount(); // update interval & amount on load
});
</script>
@endpush

</script>


