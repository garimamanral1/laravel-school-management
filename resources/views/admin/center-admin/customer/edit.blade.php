@extends('admin.center-admin.layouts.main')

@section('main-container')
<div class="container">
    <div class="page-inner">
        <div class="page-header">
            <h3 class="fw-bold mb-3">Edit Customer</h3>
            <ul class="breadcrumbs mb-3">
                <li class="nav-home"><a href="{{ route('center.admin.dashboard') }}"><i class="icon-home"></i></a></li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="{{ route('center.admin.customers.index') }}">Customer</a></li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><span>Edit</span></li>
            </ul>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Modify Customer : {{ $customer->user->name }}</div>
                    </div>

                    <form action="{{ route('center.admin.customers.update', $customer->id) }}" method="POST">
                        @csrf 
                        @method('PUT')

                        <div class="card-body">
                            <div class="row">

                                <!-- Full Name -->
                                <div class="col-md-6 mb-2">
                                    <label>Full Name</label>
                                    <input type="text" name="full_name" 
                                           value="{{ old('full_name', $customer->user->name) }}" 
                                           class="form-control" required>
                                    @error('full_name')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- Father Name -->
                                <div class="col-md-6 mb-2">
                                    <label>Father Name</label>
                                    <input type="text" name="father_name"  
                                           value="{{ old('father_name', $customer->father_name) }}" 
                                           class="form-control" required>
                                    @error('father_name')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- Mobile -->
                                <div class="col-md-6 mb-2">
                                    <label>Mobile</label>
                                    <input type="text" name="mobile_number"  
                                           value="{{ old('mobile_number', $customer->user->mobile_number) }}" 
                                           class="form-control" required>
                                    @error('mobile_number')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- Email -->
                                <div class="col-md-6 mb-2">
                                    <label>Email</label>
                                    <input type="email" name="email"  
                                           value="{{ old('email', $customer->user->email) }}" 
                                           class="form-control" required>
                                    @error('email')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- DOB -->
                                <div class="col-md-6 mb-2">
                                    <label>Date of Birth</label>
                                    <input type="date" name="dob" 
                                           value="{{ old('dob', $customer->dob) }}" 
                                           class="form-control" required>
                                    @error('dob')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror 
                                </div>

                                <!-- Address -->
                                <div class="col-md-6 mb-2">
                                    <label>Address</label>
                                    <input type="text" name="address" 
                                           value="{{ old('address', $customer->address) }}" 
                                           class="form-control" required>
                                    @error('address')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- State -->
                                <div class="col-md-6 mb-2">
                                    <label>State</label>
                                    <input type="text" name="state"   
                                           value="{{ old('state', $customer->state) }}" 
                                           class="form-control" required>
                                    @error('state')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- District -->
                                <div class="col-md-6 mb-2">
                                    <label>District</label>
                                    <input type="text" name="district"  
                                           value="{{ old('district', $customer->district) }}" 
                                           class="form-control" required>
                                    @error('district')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- Membership Plan -->
                                @php
                                    // Get the latest subscription for this customer
                                    $subscription = $customer->membershipPlanSubscription->sortByDesc('created_at')->first();
                                @endphp

                                @if($subscription && $subscription->plan)
                                    <!-- Plan Name (readonly) -->
                                     <div class="col-md-6 mb-2">
                                        <label>Membership Plan</label>
                                        <select name="membership_plan" class="form-control" required>
                                            @if($subscription->plan->name)
                                                <option value="{{ $subscription->plan->id }}" selected>
                                                    {{ $subscription->plan->name }}
                                                </option>
                                            @else
                                                <option value="">No Membership Plan</option>
                                            @endif
                                        </select>
                                        @error('membership_plan')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    

                                    <!-- Plan Amount (readonly) -->
                                    <div class="col-md-6 mb-2">
                                        <label>Amount (₹)</label>
                                        <input type="text" class="form-control" name="amount" value="{{ number_format($subscription->plan->price,2) }}" readonly>
                                        @error('amount')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <!-- Plan Interval (readonly) -->
                                    <div class="col-md-6 mb-2">
                                        <label>Membership Interval </label>
                                        <input type="text" class="form-control" name = "membership_interval" value="{{ $subscription->plan->interval }}" readonly>
                                        @error('membership_interval')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                @else
                                    <!-- Dropdown to select a plan -->
                                    <div class="col-md-6 mb-2">
                                        <label>Select Plan</label>
                                        <select name="membership_plan" class="form-control" required>
                                            <option value="">Select Plan</option>
                                            @foreach($plans as $plan)
                                                <option value="{{ $plan->id }}">
                                                    {{ $plan->name }} (₹{{ number_format($plan->price,2) }}, {{ $plan->interval }} days)
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Amount Input -->
                                    <div class="col-md-6 mb-2">
                                        <label>Amount (₹)</label>
                                        <input type="number" name="plan_amount" class="form-control" value="" required>
                                    </div>

                                    <!-- Interval Input -->
                                    <div class="col-md-6 mb-2">
                                        <label>Interval (Days)</label>
                                        <input type="number" name="plan_interval" class="form-control" value="" required>
                                    </div>
                                @endif

                               
                                <!-- Assigned Center -->
                                    <div class="col-md-6 mb-2">
                                        <label>Assigned Center</label>
                                        <select name="assigned_center" class="form-control" required>
                                            @if($customer->user->assigned_center_id && $customer->user->center)
                                                <option value="{{ $customer->user->assigned_center_id }}" selected>
                                                    {{ $customer->user->center->name }}
                                                </option>
                                            @else
                                                <option value="">No Center Assigned</option>
                                            @endif
                                        </select>
                                        @error('assigned_center')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                <!-- Password -->
                                <div class="col-md-6 mb-2">
                                    <label>Password (Leave blank to keep old)</label>
                                    <input type="password" name="password" class="form-control">
                                    @error('password')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                            </div>
                        </div>

                        <div class="card-action mt-3">
                            <button type="submit" class="btn btn-primary">Update Customer</button>
                            <a href="{{ route('center.admin.customers.index') }}" class="btn btn-danger">Cancel</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection