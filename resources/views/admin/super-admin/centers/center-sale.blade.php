@extends('admin.super-admin.layouts.main')

@section('main-container')
<div class="container">
    <div class="page-inner">
        <div class="page-header">
            <h3 class="fw-bold mb-3">All Centers </h3>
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
                <li class="nav-item">
                    <span>Centers</span>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">All Center Sale List</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="center-table" class="display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Center Name</th>
                                        <th>City</th>
                                        <th>Total Sales</th>
                                        <th>Total Quantity</th>
                                        <th>Total Customers</th>
                                        <th>Total Products</th>
                                        <th>Total Discount</th>
                                        <th>Total Commission</th>
                                        <th>View Center Performance</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($centerReports as $report)
                                    <tr>
                                        <td>{{ $report['center_name'] }}</td>
                                        <td>{{ $report['center_location'] }}</td>
                                        <td>{{ number_format($report['total_sales'], 2) }}</td>
                                        <td>{{ $report['total_qty'] }}</td>
                                        <td>{{ $report['total_customers'] }}</td>
                                        <td>{{ $report['total_products'] }}</td>
                                        <td>{{ number_format($report['total_discount'], 2) }}</td>
                                        <td>{{ number_format($report['total_commission'], 2) }}</td>
                                        <td>
                                            <a href="{{ route('center.performance', $report['center_id']) }}"
                                                class="btn btn-sm btn-primary">
                                                View
                                            </a>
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