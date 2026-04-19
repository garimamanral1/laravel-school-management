@extends('admin.super-admin.layouts.main')
@section('main-container')
    <div class="container">
        <div class="page-inner">
            <div class="page-header">
                <h3 class="fw-bold mb-3">Centers</h3>
                <ul class="breadcrumbs mb-3">
                    <li class="nav-home">
                        <a href="{{ route('super.admin.dashboard') }}">
                            <i class="icon-home"></i>
                        </a>
                    </li>
                    <li class="separator"><i class="icon-arrow-right"></i></li>
                    <li class="nav-item">
                        <a href="">Management</a>
                    </li>
                    <li class="separator"><i class="icon-arrow-right"></i></li>
                    <li class="nav-item"><span>Centers</span></li>
                </ul>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h4 class="card-title">All Centers</h4>
                                <a href="{{ route('centers.create') }}" class="btn btn-primary btn-round ms-auto">
                                    <i class="fa fa-plus"></i> Add New Center
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="center-table" class="display table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Center Name</th>
                                            <th>City</th>
                                            <th>Discount (%)</th>
                                            <th>Commission (%)</th>
                                            <th style="width: 10%">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($centers as $center)
                                        <tr>
                                            <td>{{ $center->name }}</td>
                                            <td>{{ $center->city }}</td>
                                           
                                             <td>
                                                @if($center->discount)
                                                    <span class="badge badge-success">{{ number_format($center->discount, 2) }}%</span>
                                                @else
                                                    <span class="badge badge-count">N/A</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($center->commission)
                                                    <span class="badge badge-success">{{ number_format($center->commission, 2) }}%</span>
                                                @else
                                                    <span class="badge badge-count">N/A</span>
                                                @endif
                                            </td>


                                            
                                            <td>
                                                <div class="form-button-action">
                                                    <a href="{{ route('centers.edit', $center->id) }}" 
                                                       data-bs-toggle="tooltip" title="Edit Center" 
                                                       class="btn btn-link btn-primary btn-lg">
                                                        <i class="fa fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('centers.destroy', $center->id) }}" method="POST" id="delete-form-{{ $center->id }}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button" 
                                                                class="btn btn-link btn-danger delete-btn" 
                                                                data-id="{{ $center->id }}" 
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
        // Initialize DataTable
        $('#center-table').DataTable({
            "pageLength": 10,
            "ordering": false,

        });

        // Handle SweetAlert Delete
        $('.delete-btn').click(function(e) {
            e.preventDefault();
            var centerId = $(this).data('id');
            var form = $('#delete-form-' + centerId);

            swal({
                title: 'Are you sure?',
                text: "Deleting this center cannot be undone!",
                icon: 'warning',
                buttons: {
                    cancel: { visible: true, text: 'No, cancel!', className: 'btn btn-danger' },
                    confirm: { text: 'Yes, delete it!', className: 'btn btn-success' }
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
