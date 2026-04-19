@extends('customer.layouts.main')

@section('main-container')
    <div class="container">
        <div class="page-inner">
            <div class="page-header">
                <h3 class="fw-bold mb-3">Renew Membership Plan</h3>
                <ul class="breadcrumbs mb-3">
                    <li class="nav-home"><a href="{{ route('customer.dashboard') }}"><i class="icon-home"></i></a></li>
                    <li class="separator"><i class="icon-arrow-right"></i></li>
                    <li class="nav-item"><a href="{{ route('customer.subscription.index') }}">Membership Plan</a></li>
                    <li class="separator"><i class="icon-arrow-right"></i></li>
                    <li class="nav-item"><a href="{{ route('customer.subscription.create') }}">Renew</a></li>
                </ul>
            </div>
            @if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">Renew Membership Plan Form</div>
                        </div>
                        <form action="{{ route('customer.subscription.store') }}" method="POST">
                        @csrf
                            <div class="card-body">
                                {{ session('error') }}
                                <div class="row">
                                    <div class="col-md-6">
                                        <label>Membership Plan</label>

                                        <select name="membership_plan" class="form-control" required>
                                            <option value="">Select Plan</option>
                                            @foreach($plans as $plan)
                                                <option value="{{ $plan->id }}" {{ old('membership_plan') == $plan->id ? 'selected' : '' }}>
                                                    {{ $plan->name }} (₹{{ $plan->price }})
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('membership_plan')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label>Renewal Duration</label>
                                        <select name="duration_type" class="form-control" required>
                                            <option value="year">Yearly</option>
                                        </select>
                                        @error('duration_type')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="card-action">
                                <button type="submit" class="btn btn-primary">Renew</button>

                                <a href="{{ route('customer.dashboard') }}" class="btn btn-danger">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
