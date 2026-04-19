@extends('admin.super-admin.layouts.main')
@section('main-container')
    <div class="container">
        <div class="page-inner">
            <div class="page-header">
                <h3 class="fw-bold mb-3">Products</h3>
                <ul class="breadcrumbs mb-3">
                    <li class="nav-home"><a href="{{ route('super.admin.dashboard') }}"><i class="icon-home"></i></a></li>
                    <li class="separator"><i class="icon-arrow-right"></i></li>
                    <li class="nav-item"><a href="#">Management</a></li>
                    <li class="separator"><i class="icon-arrow-right"></i></li>
                    <li class="nav-item"><span>Products</span></li>
                </ul>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h4 class="card-title">All Products</h4>
                                <a href="{{ route('products.create') }}" class="btn btn-primary btn-round ms-auto">
                                    <i class="fa fa-plus"></i> Add Product
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="product-table" class="display table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Image</th>
                                            <th>Name</th>
                                            <th>Category</th> 
                                            <th>Description</th>
                                            <th>Price</th>
                                            <th style="width: 10%">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($products as $product)
                                        <tr>
                                            <td>
                                                <img src="{{ asset('storage/' . $product->image) }}" 
                                                     alt="{{ $product->name }}" 
                                                     style="width: 60px; height: 60px; object-fit: cover; border-radius: 5px;">
                                            </td>
                                            <td>{{ $product->name }}</td>
                                            <td>{{ $product->category->name }}</td>
                                            <td>
                                                @php
                                                    $description = $product->description ?? '';
                                                @endphp

                                                @if(!empty($description))
                                                    <span class="short-text">
                                                        {{ \Illuminate\Support\Str::limit($description, 30) }}
                                                    </span>

                                                    <span class="full-text d-none">
                                                        {{ $description }}
                                                    </span>

                                                    @if(strlen($description) > 30)
                                                        <a href="javascript:void(0);" class="toggle-text text-primary">View More</a>
                                                    @endif
                                                @else
                                                    <span class="text-muted">N/A</span>
                                                @endif
                                            </td>
                                            <td>₹{{ number_format($product->price, 2) }}</td>
                                            <td>
                                                <div class="form-button-action">
                                                    <a href="{{ route('products.edit', $product->id) }}" 
                                                       data-bs-toggle="tooltip" title="Edit Product" 
                                                       class="btn btn-link btn-primary btn-lg">
                                                        <i class="fa fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" id="delete-form-{{ $product->id }}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button" 
                                                                class="btn btn-link btn-danger delete-btn" 
                                                                data-id="{{ $product->id }}" 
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
        $('#product-table').DataTable({
            "pageLength": 10,
            "ordering": false,
        });

        // 2. Handle SweetAlert Delete
        $('.delete-btn').click(function(e) {
            e.preventDefault();
            
            var productId = $(this).data('id');
            var form = $('#delete-form-' + productId);

            swal({
                title: 'Are you sure?',
                text: "This product will be deleted. Are you sure?",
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

        $(document).on('click', '.toggle-text', function () {
            let parent = $(this).closest('td');

            parent.find('.short-text').toggleClass('d-none');
            parent.find('.full-text').toggleClass('d-none');

            if ($(this).text() === 'View More') {
                $(this).text('View Less');
            } else {
                $(this).text('View More');
            }
        });
    });
</script>
@endpush
