@extends('admin.super-admin.layouts.main')
@section('main-container')
    <div class="container">
        <div class="page-inner">
            <div class="page-header">
                <h3 class="fw-bold mb-3">Product Categories</h3>
                <ul class="breadcrumbs mb-3">
                    <li class="nav-home">
                        <a href="{{ route('super.admin.dashboard') }}">
                            <i class="icon-home"></i>
                        </a></li>
                    <li class="separator"><i class="icon-arrow-right"></i></li>
                    <li class="nav-item">Management</li>
                    <li class="separator"><i class="icon-arrow-right"></i></li>
                    <li class="nav-item"><span>Categories</span></li>  
                </ul>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h4 class="card-title">All Product Categories</h4>
                                <a href="{{ route('categories.create') }}" class="btn btn-primary btn-round ms-auto">
                                    <i class="fa fa-plus"></i> Add Product Category
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="category-table" class="display table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Slug</th> 
                                            <th style="width: 10%">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($categories as $category)
                                        <tr>
                                            <td>{{ $category->name }}</td>
                                            <td><code>{{ $category->slug }}</code></td>
                                            <td>
                                                <div class="form-button-action">
                                                    <a href="{{ route('categories.edit', $category->id) }}" 
                                                       data-bs-toggle="tooltip" title="Edit Category" 
                                                       class="btn btn-link btn-primary btn-lg">
                                                        <i class="fa fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('categories.destroy', $category->id) }}" method="POST" id="delete-form-{{ $category->id }}" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button" 
                                                                class="btn btn-link btn-danger delete-btn" 
                                                                data-id="{{ $category->id }}" 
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
        // 1. Initialize DataTable (ID matches the table above)
        $('#category-table').DataTable({
            "pageLength": 10,
            "ordering": false,
        });

        // 2. Handle SweetAlert Delete
        $(document).on('click', '.delete-btn', function(e) {
            e.preventDefault();
            
            var categoryId = $(this).data('id');
            var form = $('#delete-form-' + categoryId);

            swal({
                title: 'Are you sure?',
                text: "You want to delete this record. This action cannot be undone.",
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
