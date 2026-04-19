@extends('admin.super-admin.layouts.main')

@section('main-container')
<div class="container">
  <div class="page-inner">
    <div class="page-header">
      <h3 class="fw-bold mb-3">Edit User </h3>
      <ul class="breadcrumbs mb-3">
          <li class="nav-home"><a href="{{ route('super.admin.dashboard') }}"><i class="icon-home"></i></a></li>
          <li class="separator"><i class="icon-arrow-right"></i></li>
          <li class="nav-item"><a href="{{ route('users.index') }}">Users</a></li>
          <li class="separator"><i class="icon-arrow-right"></i></li>
          <li class="nav-item"><span>Edit</span></li>
      </ul>
    </div>
    <div class="row">
      <div class="col-md-12">
        <div class="card shadow-sm">

          <div class="card-header">
            <div class="card-title">Modify User: {{ $user->name }}</div>
          </div>    

          <form action="{{ route('users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
            @csrf 
            @method('PUT')

            <div class="card-body">
              <div class="row">
                <div class="col-md-6">  

                  <div class="form-group mb-3">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control"
                      value="{{ old('name', $user->name) }}" required>
                      @error('name')
                      <small class="text-danger">{{ $message }}</small>
                    @enderror
                  </div>

                  <div class="form-group mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control"
                      value="{{ old('email', $user->email) }}" required>
                      @error('email')
                      <small class="text-danger">{{ $message }}</small>
                    @enderror
                  </div>
                  <div class="form-group mb-3">
                      <label>Status</label>
                      <select name="status" class="form-control" required>
                          <option value="1" {{ (old('status', $user->status) == 1) ? 'selected' : '' }}>Active</option>
                          <option value="0" {{ (old('status', $user->status) == 0) ? 'selected' : '' }}>Inactive</option>
                      </select>
                      @error('status')
                          <small class="text-danger">{{ $message }}</small>
                      @enderror
                  </div>
                  <div class="form-group mb-3">
                    <label>Mobile Number</label>
                    <input type="tel" name="mobile_number" class="form-control"
                      value="{{ old('mobile_number',$user->mobile_number) }}" required>
                      @error('mobile_number')
                      <small class="text-danger">{{ $message }}</small>
                    @enderror
                  </div>

                  <div class="form-group mb-3">
                    <label>Assigned Center</label>
                    <select name="assigned_center" class="form-control" required>
                      <option value="">Select Center</option>
                      @foreach($centers as $center)
                        <option value="{{ $center->id }}"
                          {{ old('assigned_center', $user->assigned_center_id) == $center->id ? 'selected' : '' }}>
                          {{ $center->name }}
                        </option>
                      @endforeach
                    </select>
                    @error('assigned_center')
                      <small class="text-danger">{{ $message }}</small>
                    @enderror
                  </div>

                </div>
                <div class="col-md-6">

                  <div class="form-group mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control"
                      placeholder="Leave blank to keep old password">
                      @error('password')
                      <small class="text-danger">{{ $message }}</small>
                    @enderror
                  </div>

                  <div class="form-group mb-3">
                    <label>Profile Image</label>

                    <input type="file" name="image" class="form-control"
                      onchange="previewImage(event)">
                      @error('image')
                      <small class="text-danger">{{ $message }}</small>
                      @enderror
                    <div class="mt-3 text-center">
                      <img id="image-preview"
                        src="{{ $user->profile_image ? asset('storage/'.$user->profile_image) : asset('assets/img/user-profile.jpg') }}"
                        alt="User Image"
                        style="width:120px;height:120px;object-fit:cover;border-radius:50%;">
                    </div>
                  
                  </div>

                </div>

              </div>
            </div>

            <div class="card-action text-end">
              <button type="submit" class="btn btn-primary">Update User</button>
              <a href="{{ route('users.index') }}" class="btn btn-danger">Cancel</a>
            </div>

          </form>
        </div>
      </div>
    </div>

  </div>
</div>
@endsection
@push('scripts')
<script>
function previewImage(event) {
    const preview = document.getElementById('image-preview');
    const file = event.target.files[0];

    if (!file) return;

    if (!file.type.includes('image')) {
        alert('Only image files allowed');
        event.target.value = '';
        return;
    }

    preview.src = URL.createObjectURL(file);
}
</script>
@endpush