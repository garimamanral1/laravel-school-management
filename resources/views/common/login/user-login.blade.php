@extends('common.layouts.app') {{-- Path to your layout file --}}

@section('main-container')
    <!-- User Registration Section -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5">
                    <div class="card border-0 shadow-lg p-4 p-md-5 text-center">
                        <div class="icon-circle bg-success text-white mx-auto mb-4" style="width: 80px; height: 80px; line-height: 80px; font-size: 2rem;">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <h2 class="fw-bold mb-2">Login</h2>
                        <form action="{{route('user.login') }}" method="POST">
                            @csrf
                            <div class="row g-3">
                                
                                <div class="col-12">
                                    <div class="form-floating mb-3">
                                        <input type="email" class="form-control rounded-pill px-4" id="email" name="email" value="{{ old('email') }}" placeholder="name@example.com" >
                                        <label for="email" class="px-4">Email Address</label>
                                        @error('email')
                                                <span style="color:red">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating mb-3">
                                        <input type="password" class="form-control rounded-pill px-4" id="password" name="password" placeholder="Password" >
                                        <label for="password" class="px-4">Password</label>
                                        @error('password')
                                                <span style="color:red">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-3 fw-bold">Login</button>
                                </div>
                               
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
