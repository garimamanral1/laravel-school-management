@extends('admin.super-admin.layouts.main')
@section('main-container')
    <div class="container">
        <div class="page-inner">
            <div class="page-header">
                <h3 class="fw-bold mb-3">Animal Type</h3>
                <ul class="breadcrumbs mb-3">
                    <li class="nav-home"><a href="{{ route('super.admin.dashboard') }}"><i class="icon-home"></i></a></li>
                    <li class="separator"><i class="icon-arrow-right"></i></li>
                    <li class="nav-item"><a href="#">Management</a></li>
                    <li class="separator"><i class="icon-arrow-right"></i></li>
                    <li class="nav-item"><span>Animal Type</span></li>
                </ul>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h4 class="card-title">All Animal Type</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="animal-type-table" class="display table table-striped table-hover">

                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Description</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($animalType as $type)
                                    <tr>
                                        <td>{{ $type->name }}</td>
                                        <td>{{ $type->description }}</td>
                                       

                                         <td>
                                                <div class="form-button-action">
                                                    <a href="{{ route('animal-type.edit', $type->id) }}" 
                                                       data-bs-toggle="tooltip" title="Edit Center" 
                                                       class="btn btn-link btn-primary btn-lg">
                                                        <i class="fa fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('animal-type.delete', $type->id) }}" method="POST" id="delete-form-{{ $type->id }}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button" 
                                                                class="btn btn-link btn-danger delete-btn" 
                                                                data-id="{{ $type->id }}" 
                                                                data-bs-toggle="tooltip" 
                                                                title="Remove">
                                                            <i class="fa fa-times"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // 1. Initialize DataTable
        $('#animal-type-table').DataTable({
            "pageLength": 10,
        });

    });

    $(document).on('click', '.delete-btn', function(e) {
            e.preventDefault();
            var serviceId = $(this).data('id');
            var form = $('#delete-form-' + serviceId);

            swal({
                title: 'Are you sure?',
                text: "This animal type and its details will be permanently deleted!",
                icon: 'warning',
                buttons: {
                    cancel: { visible: true, text: 'No, keep it', className: 'btn btn-secondary' },
                    confirm: { text: 'Yes, delete it!', className: 'btn btn-danger' }
                }
            }).then((willDelete) => {
                if (willDelete) {
                    form.submit(); 
                }
            });
        });
</script>
@endpush
