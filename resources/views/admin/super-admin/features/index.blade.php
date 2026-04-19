@extends('admin.super-admin.layouts.main')

@section('main-container')
    <div class="container">
        <div class="page-inner">
            <div class="page-header">
                <h3 class="fw-bold mb-3">Features</h3>
                <ul class="breadcrumbs mb-3">
                    <li class="nav-home"><a href="{{ route('super.admin.dashboard') }}"><i class="icon-home"></i></a></li>
                    <li class="separator"><i class="icon-arrow-right"></i></li>
                    <li class="nav-item"><a href="#">Management</a></li>
                    <li class="separator"><i class="icon-arrow-right"></i></li>
                    <li class="nav-item"><span>Features</span></li>

                </ul>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h4 class="card-title">All Features</h4>
                                <a href="{{ route('features.create') }}" class="btn btn-primary btn-round ms-auto">
                                    <i class="fa fa-plus"></i> Add New Feature
                                </a>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="features-table" class="display table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Icon</th>
                                            <th>Name</th>
                                            <th>Description</th>
                                            <th style="width: 10%">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($features as $feature)
                                        <tr>
                                            <td>
                                                @if($feature->icon)
                                                    <div class="avatar-sm">
                                                        <div class="avatar-title rounded bg-light text-primary shadow-sm">
                                                            <i class="fas {{ $feature->icon }} fa-lg"></i>
                                                        </div>
                                                    </div>
                                                @else
                                                    <span class="badge badge-secondary">No Icon</span>
                                                @endif
                                            </td>
                                            <td>{{ $feature->name }}</td>
                                            <td>
                                                @if($feature->description)
                                                    {{ Str::limit($feature->description, 50) }}
                                                @else
                                                    <span class="text-muted">No description</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="form-button-action">
                                                    <a href="{{ route('features.edit', $feature->id) }}" 
                                                       data-bs-toggle="tooltip" title="Edit Feature" 
                                                       class="btn btn-link btn-primary btn-lg">
                                                        <i class="fa fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('features.destroy', $feature->id) }}" method="POST" id="delete-form-{{ $feature->id }}" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button" 
                                                                class="btn btn-link btn-danger delete-btn" 
                                                                data-id="{{ $feature->id }}" 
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
        if (!$.fn.DataTable.isDataTable('#features-table')) {
            $('#features-table').DataTable({
                "pageLength": 10,
                "ordering": false
            });
        }

        $(document).on('click', '.delete-btn', function(e) {
            e.preventDefault();
            var featureId = $(this).data('id');
            var form = $('#delete-form-' + featureId);

            swal({
                title: 'Are you sure?',
                text: "This feature will be permanently deleted!",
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
    });
</script>
@endpush
