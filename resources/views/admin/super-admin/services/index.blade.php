@extends('admin.super-admin.layouts.main')

@section('main-container')
<div class="container">
    <div class="page-inner">
        <div class="page-header">
            <h3 class="fw-bold mb-3">Services</h3>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">

                    <div class="card-header d-flex align-items-center">
                        <h4 class="card-title">All Services</h4>
                        <a href="{{ route('services.create') }}" class="btn btn-primary btn-round ms-auto">
                            <i class="fa fa-plus"></i> Add New Service
                        </a>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">

                            <table id="service-table" class="display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th>Category</th>
                                        <th>Title</th>
                                        <th>Description</th>
                                        <th>Features</th>
                                        <th style="width: 10%">Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                @foreach($services as $service)
                                <tr>

                                    {{-- Image --}}
                                    <td>
                                        @if($service->icon)
                                            <img src="{{ asset('storage/' . $service->icon) }}"
                                                 width="45" height="45"
                                                 style="object-fit: cover;">
                                        @else
                                            <span class="badge badge-secondary">No Image</span>
                                        @endif
                                    </td>

                                    {{-- Category --}}
                                    <td>
                                        <span class="badge badge-info">
                                            {{ $service->category ?? 'N/A' }}
                                        </span>
                                    </td>

                                    {{-- Title --}}
                                    <td>{{ $service->title ?? 'N/A' }}</td>

                                    {{-- Description --}}
                                    <td>
                                        @php $desc = $service->description ?? ''; @endphp

                                        @if($desc)
                                            <div class="description-wrapper">

                                                <span class="description-preview">
                                                    {{ \Illuminate\Support\Str::limit($desc, 30) }}
                                                </span>

                                                <span class="description-full d-none">
                                                    {{ $desc }}
                                                </span>

                                                @if(strlen($desc) > 30)
                                                    <a href="javascript:void(0)" class="view-more-desc text-primary">View More</a>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>

                                    {{-- Features --}}
                                    <td>
                                        @php
                                            $features = is_array($service->features)
                                                ? array_filter($service->features)
                                                : [];
                                        @endphp

                                        @if(count($features))
                                            <div class="features-wrapper">
                                                <ul class="feature-preview mb-0">
                                                    @foreach(array_slice($features, 0, 2) as $f)
                                                        <li>{{ $f }}</li>
                                                    @endforeach
                                                </ul>

                                                @if(count($features) > 2)
                                                    <ul class="feature-full d-none mb-0">
                                                        @foreach($features as $f)
                                                            <li>{{ $f }}</li>
                                                        @endforeach
                                                    </ul>

                                                   <a href="javascript:void(0)" 
                                                       class="view-more-features text-primary d-block text-center mt-1">
                                                       View More
                                                    </a>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-muted">No features</span>
                                        @endif
                                    </td>

                                    {{-- Action --}}
                                    <td>
                                        <a href="{{ route('services.edit', $service->id) }}" class="btn btn-link btn-primary">
                                            <i class="fa fa-edit"></i>
                                        </a>

                                        <form action="{{ route('services.destroy', $service->id) }}" method="POST" id="delete-form-{{ $service->id }}" class="d-inline">
                                            @csrf
                                            @method('DELETE')

                                            <button type="button" class="btn btn-link btn-danger delete-btn" data-id="{{ $service->id }}">
                                                <i class="fa fa-times"></i>
                                            </button>
                                        </form>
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

    $('#service-table').DataTable({
        pageLength: 10,
        ordering: false
    });

    // DELETE
    $(document).on('click', '.delete-btn', function(e) {
        e.preventDefault();

        var id = $(this).data('id');
        var form = $('#delete-form-' + id);

        swal({
            title: 'Are you sure?',
            text: "Delete this service?",
            icon: 'warning',
            buttons: true
        }).then((ok) => {
            if (ok) form.submit();
        });
    });

    // DESCRIPTION TOGGLE (FIXED)
    $(document).on('click', '.view-more-desc', function() {

        var wrapper = $(this).closest('.description-wrapper');

        wrapper.find('.description-preview').toggleClass('d-none');
        wrapper.find('.description-full').toggleClass('d-none');

        if ($(this).text().trim() === 'View More') {
            $(this).text('View Less');
        } else {
            $(this).text('View More');
        }
    });

    // FEATURES TOGGLE (FIXED)
    $(document).on('click', '.view-more-features', function() {

        var wrapper = $(this).closest('.features-wrapper');

        wrapper.find('.feature-preview').toggleClass('d-none');
        wrapper.find('.feature-full').toggleClass('d-none');

        if ($(this).text().trim() === 'View More') {
            $(this).text('View Less');
        } else {
            $(this).text('View More');
        }
    });

});
</script>
@endpush