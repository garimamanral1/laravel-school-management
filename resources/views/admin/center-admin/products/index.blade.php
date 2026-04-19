@extends('admin.center-admin.layouts.main')
@section('main-container')

<div class="container">
    <div class="page-inner">

        {{-- HEADER --}}
        <div class="page-header">
            <h3 class="fw-bold mb-3">Center Products Stock</h3>
            <ul class="breadcrumbs mb-3">
                <li class="nav-home">
                    <a href="{{ route('center.admin.dashboard') }}">
                        <i class="icon-home"></i>
                    </a>
                </li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item">Management</li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item">Products Stock</li>
            </ul>
        </div>

        {{-- TABLE --}}
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Center Products Stock List</h4>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table id="product-table" class="display table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Product</th>
                                <th>Category</th>
                                <th>Description</th>
                                <th>Price</th>
                                <th>Center</th>
                                <th>Quantity</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($products as $stock)
                            <tr>

                                {{-- IMAGE --}}
                                <td>
                                    <img src="{{ $stock->product?->image ? asset('storage/'.$stock->product->image) : asset('assets/img/default-image.png') }}"
                                         style="width:60px;height:60px;object-fit:cover;border-radius:5px;">
                                </td>

                                {{-- PRODUCT --}}
                                <td>{{ $stock->product?->name ?? 'N/A' }}</td>

                                {{-- CATEGORY --}}
                                <td>{{ $stock->product?->category?->name ?? 'N/A' }}</td>

                                {{-- DESCRIPTION (VIEW MORE/LESS) --}}
                                <td>
                                    @php
                                        $desc = $stock->product?->description ?? '';
                                    @endphp

                                    <span class="short-desc">
                                        {{ \Illuminate\Support\Str::limit($desc, 30) }}
                                    </span>

                                    <span class="full-desc d-none">
                                        {{ $desc }}
                                    </span>

                                    @if(strlen($desc) > 30)
                                        <br>
                                        <a href="javascript:void(0)" 
                                           class="toggle-desc text-primary fw-bold">
                                           View More
                                        </a>
                                    @endif
                                </td>

                                {{-- PRICE --}}
                                <td>₹{{ number_format($stock->product?->price ?? 0, 2) }}</td>

                                {{-- CENTER --}}
                                <td>{{ $stock->center?->name ?? 'N/A' }}</td>

                                {{-- QUANTITY (LOW FIX) --}}
                                <td>
                                    @if($stock->quantity <= $stock->low_stock_limit && $stock->quantity > 0)
                                         {{ $stock->quantity }}  <span class="badge bg-danger">Low</span>
                                    @elseif($stock->quantity > 0)
                                        {{ $stock->quantity }}
                                    @else
                                        <span class="badge bg-danger">Out of Stock</span>
                                    @endif
                                </td>

                                {{-- STATUS --}}
                                <td>
                                    @if($stock->quantity > 0)
                                        <span class="badge bg-success">In Stock</span>
                                    @else
                                        <span class="badge bg-danger">Out of Stock</span>
                                    @endif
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

@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#product-table').DataTable({
        pageLength: 10
    });
});

// View More / Less Toggle
$(document).on('click', '.toggle-desc', function () {
    let parent = $(this).closest('td');

    let shortDesc = parent.find('.short-desc');
    let fullDesc = parent.find('.full-desc');

    if (fullDesc.hasClass('d-none')) {
        shortDesc.addClass('d-none');
        fullDesc.removeClass('d-none');
        $(this).text('View Less');
    } else {
        shortDesc.removeClass('d-none');
        fullDesc.addClass('d-none');
        $(this).text('View More');
    }
});
</script>
@endpush