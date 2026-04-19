@extends('admin.super-admin.layouts.main')

@section('main-container')
<div class="container">
    <div class="page-inner">

        <div class="page-header">
            <h3 class="fw-bold mb-3">Membership Plans</h3>
            <ul class="breadcrumbs mb-3">
                <li class="nav-home"><a href="{{ route('super.admin.dashboard') }}"><i class="icon-home"></i></a></li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="#">Management</a></li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><span>Plans</span></li>
            </ul>
        </div>

        <div class="row">
            <div class="col-md-12">

                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">All Membership Plans</h4>
                            <a href="{{ route('membership-plans.create') }}" class="btn btn-primary btn-round ms-auto">
                                <i class="fa fa-plus"></i> Add New Plan
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">

                            <table id="add-row" class="display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Plan Name</th>
                                        <th>Animal Type</th>
                                        <th>Price</th>
                                        <th>Description</th>
                                        <th>Interval</th>
                                        <th>Status</th>
                                        <th style="width: 10%">Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($plans as $plan)
                                    <tr>

                                        {{-- ✅ Safe Name --}}
                                        <td>{{ $plan->name ?? 'N/A' }}</td>

                                        {{-- ✅ Safe Relation --}}
                                        <td>{{ $plan->animalType->name ?? 'N/A' }}</td>

                                        {{-- ✅ Safe Price --}}
                                        <td>
                                            ₹{{ isset($plan->price) ? number_format($plan->price, 2) : '0.00' }}
                                        </td>

                                        {{-- ✅ Safe Description with Toggle --}}
                                        <td>
                                            @php
                                                $description = $plan->description ?? '';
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

                                        {{-- ✅ Safe Interval --}}
                                        <td>
                                            <span class="badge badge-info">
                                                {{ $plan->interval ? ucfirst($plan->interval) : 'N/A' }}
                                            </span>
                                        </td>

                                        {{-- ✅ Safe Status --}}
                                        <td>
                                            @if($plan->is_active ?? false)
                                                <span class="badge badge-success">Active</span>
                                            @else
                                                <span class="badge badge-danger">Inactive</span>
                                            @endif
                                        </td>

                                        <td>
                                            <div class="form-button-action">

                                                <a href="{{ route('membership-plans.edit', $plan->id) }}"
                                                   data-bs-toggle="tooltip"
                                                   title="Edit Plan"
                                                   class="btn btn-link btn-primary btn-lg">
                                                    <i class="fa fa-edit"></i>
                                                </a>

                                                <form action="{{ route('membership-plans.destroy', $plan->id) }}"
                                                      method="POST"
                                                      id="delete-form-{{ $plan->id }}">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="button"
                                                            class="btn btn-link btn-danger delete-btn"
                                                            data-id="{{ $plan->id }}"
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

    // DataTable
    $('#add-row').DataTable({
        "pageLength": 10,
        "ordering": false,
    });

    // SweetAlert Delete
    $('.delete-btn').click(function(e) {
        e.preventDefault();

        var planId = $(this).data('id');
        var form = $('#delete-form-' + planId);

        swal({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            buttons: {
                cancel: {
                    visible: true,
                    text: 'No, cancel!',
                    className: 'btn btn-danger'
                },
                confirm: {
                    text: 'Yes, delete it!',
                    className: 'btn btn-success'
                }
            }
        }).then((willDelete) => {
            if (willDelete) {
                form.submit();
            }
        });
    });

    // View More / Less Toggle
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