@extends('admin.super-admin.layouts.main')
@section('main-container')
    <div class="container">
        <div class="page-inner">
            <div class="page-header">
                <h3 class="fw-bold mb-3">Products Stock </h3>
                <ul class="breadcrumbs mb-3">
                    <li class="nav-home"><a href="{{ route('super.admin.dashboard') }}"><i class="icon-home"></i></a></li>
                    <li class="separator"><i class="icon-arrow-right"></i></li>
                    <li class="nav-item"><a href="#">Management</a></li>
                    <li class="separator"><i class="icon-arrow-right"></i></li>
                    <li class="nav-item"><span>Product Stocks</span></li>
                </ul>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h4 class="card-title">Products Stock List</h4>
                                <a href="{{ route('product-stocks.create') }}" class="btn btn-primary btn-round ms-auto">
                                    <i class="fa fa-plus"></i> Add Stock
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="stock-table" class="display table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>Center</th>
                                            <th>Current Quantity</th>
                                            <th>Low Stock Limit</th>
                                            <th>Status</th>
                                            <th style="width: 10%">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($productStocks as $stock)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <img src="{{ asset('storage/' . $stock->product->image) }}" style="width: 40px; height: 40px; object-fit: cover; border-radius: 5px; margin-right: 10px;">
                                                    {{ $stock->product->name }}
                                                </div>
                                            </td>
                                            <td>{{ $stock->center->name }} ({{ $stock->center->city }})</td>
                                            <td><strong>{{ $stock->quantity }}</strong></td>
                                            <td>{{ $stock->low_stock_limit }}</td>
                                            <td>
                                                @if($stock->quantity <= $stock->low_stock_limit)
                                                    <span class="badge badge-danger">Low Stock </span>
                                                @else
                                                    <span class="badge badge-success">Sufficient</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="form-button-action">
                                                    <a href="{{ route('product-stocks.edit', $stock->id) }}" 
                                                       data-bs-toggle="tooltip" title="Edit Stock" 
                                                       class="btn btn-link btn-primary btn-lg">
                                                        <i class="fa fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('product-stocks.destroy', $stock->id) }}" method="POST" id="delete-form-{{ $stock->id }}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button" class="btn btn-link btn-danger delete-btn" data-id="{{ $stock->id }}" data-bs-toggle="tooltip" title="Remove">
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
        $('#stock-table').DataTable({
            "pageLength": 10,
            "ordering": false,
        });

        $('.delete-btn').click(function(e) {
            e.preventDefault();
            var stockId = $(this).data('id');
            var form = $('#delete-form-' + stockId);

            swal({
                title: 'Unassign Product?',
                text: "This will remove this product from the center's inventory!",
                icon: 'warning',
                buttons: {
                    cancel: { visible: true, text: 'Cancel', className: 'btn btn-danger' },
                    confirm: { text: 'Yes, Delete', className: 'btn btn-success' }
                }
            }).then((willDelete) => {
                if (willDelete) { form.submit(); }
            });
        });
    });
</script>
@endpush
