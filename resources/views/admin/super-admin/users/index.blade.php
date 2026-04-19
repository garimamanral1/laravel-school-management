@extends('admin.super-admin.layouts.main')

@section('main-container')
<div class="container">
    <div class="page-inner">
        <div class="page-header">
            <h3 class="fw-bold mb-3">Users</h3>
            <ul class="breadcrumbs mb-3">
                <li class="nav-home"><a href="{{ route('super.admin.dashboard') }}"><i class="icon-home"></i></a></li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="#">Management</a></li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><span>Users</span></li>
            </ul>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex align-items-center">
                        <h4 class="card-title">All Users</h4>
                        <a href="{{ route('users.create') }}" class="btn btn-primary btn-round ms-auto me-2">
                            <i class="fa fa-plus"></i> Add User
                        </a>
                        <a href="{{ route('users.export') }}" class="btn btn-success btn-round">
                            <i class="fa fa-file-csv"></i> Export CSV
                        </a>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="users-table" class="display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Mobile Number</th>
                                        <th>Assigned Center</th>
                                        <th>Status</th>
                                        <th style="width: 10%">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($users as $user)
                                    <tr>
                                        <td>
                                            <img 
                                                src="{{ $user->profile_image ? asset('storage/' . $user->profile_image) : asset('assets/img/default-user.jpg') }}"
                                                onerror="this.onerror=null;this.src='{{ asset('assets/img/user-profile.jpg') }}';"
                                                alt="{{ $user->name ?? 'User' }}"
                                                class="rounded-circle"
                                                style="width:50px; height:50px; object-fit:cover;">
                                        </td>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ $user->mobile_number }}</td>
                                        <td>{{ $user->center->name ?? 'N/A' }}</td>
                                        <td>
                                            @if($user->status)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-danger">Inactive</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="form-button-action">
                                                <a href="{{ route('users.edit', $user->id) }}"
                                                    class="btn btn-link btn-primary btn-lg"
                                                    data-bs-toggle="tooltip" title="Edit User">
                                                    <i class="fa fa-edit"></i>
                                                </a>

                                                <form action="{{ route('users.destroy', $user->id) }}"
                                                    method="POST" id="delete-form-{{ $user->id }}">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="button"
                                                        class="btn btn-link btn-danger delete-btn"
                                                        data-id="{{ $user->id }}"
                                                        title="Delete User">
                                                        <i class="fa fa-times"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div> <!-- table-responsive -->
                    </div> <!-- card-body -->
                </div> <!-- card -->
            </div> <!-- col-md-12 -->
        </div> <!-- row -->
    </div> <!-- page-inner -->
</div> <!-- container -->
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Initialize DataTable
        $('#users-table').DataTable({
            "pageLength": 10,
            "ordering": false,
        });

        // SweetAlert Delete
        $('.delete-btn').click(function(e) {
            e.preventDefault();
            
            var userId = $(this).data('id');
            var form = $('#delete-form-' + userId);

            swal({
                title: 'Are you sure?',
                text: "You want to delete this user!",
                icon: 'warning',
                buttons: {
                    cancel: { visible: true, text: 'No, cancel!', className: 'btn btn-secondary' },
                    confirm: { text: 'Yes, delete it!', className: 'btn btn-danger' }
                }
            }).then((willDelete) => {
                if (willDelete) {
                    form.submit();
                }
            });
        });
    });
</script>
@endpush