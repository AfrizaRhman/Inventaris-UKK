@extends('layouts.app')

@section('content')

<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0">Items Table</h5>
            <small class="text-muted">Add, delete, update Item</small>
        </div>

        <div class="d-flex gap-2">
            @if(auth()->user()->role == 'admin')
            <a href="{{ route('items.export') }}" class="btn btn-sm bg-purple text-white">
                <i class="fa-solid fa-file-excel"></i> Export Excel
            </a>

            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">
                <i class="fa-solid fa-plus"></i> Add Item
            </button>
            @endif
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
        <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
        <i class="fa-solid fa-circle-xmark me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="card-body p-0">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Category</th>
                    <th>Name</th>
                    <th>Total</th>
                    @if(auth()->user()->role == 'admin')
                    <th>Repair</th>
                    @endif
                    @if(auth()->user()->role == 'admin')
                    <th>Lending</th>
                    @else
                    <th>Total Lending</th>
                    @endif

                    @if(auth()->user()->role == 'admin')
                    <th>Action</th>
                    @else
                    <th>Available</th>
                    @endif
                </tr>
            </thead>

            <tbody>
                @forelse($items as $i => $item)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $item->category->name ?? '-' }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->total }}</td>
                    @if(auth()->user()->role == 'admin')
                    <td>{{ $item->repair }}</td>
                    @endif
                    <td>
                        @if($item->lendings_count > 0)
                            @if(auth()->user()->role == 'admin')
                            <a href="{{ route('items.lendings.detail', $item->id) }}" class="text-primary fw-bold">
                                {{ $item->lendings_count }}
                            </a>
                            @else
                            <span class="fw-bold">{{ $item->lendings_count }}</span>
                            @endif
                        @else
                        0
                        @endif
                    </td>

                    @if(auth()->user()->role == 'admin')
                    <td>
                        <button class="btn btn-sm bg-purple text-white"
                            data-bs-toggle="modal"
                            data-bs-target="#editModal{{ $item->id }}">
                            Edit
                        </button>
                    </td>
                    @else
                    <td>
                        @php
                        $available = $item->total - $item->lending - $item->repair;
                        if ($available < 0) $available=0;
                            @endphp
                            <span class="badge {{ $available > 0 ? 'bg-secondary' : 'bg-danger' }} fs-6">
                            {{ $available }}
                            </span>
                    </td>
                    @endif
                </tr>

                @if(auth()->user()->role == 'admin')
                <div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content p-4">

                            <h5>Edit Item</h5>
                            <small class="text-muted">Update data item</small>

                            <form method="POST" action="{{ route('items.update',$item->id) }}">
                                @csrf
                                @method('PUT')

                                <div class="mb-3 mt-3">
                                    <label>Name</label>
                                    <input type="text" name="name"
                                        class="form-control"
                                        value="{{ $item->name }}" required>
                                </div>

                                <div class="mb-3">
                                    <label>Category</label>
                                    <select name="category_id" class="form-control" required>
                                        @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}"
                                            {{ $cat->id == $item->category_id ? 'selected' : '' }}>
                                            {{ $cat->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label>Total</label>
                                    <input type="number" name="total"
                                        class="form-control"
                                        value="{{ $item->total }}" required>
                                </div>

                                <div class="mb-3">
                                    <label>
                                        New Broke Item
                                        <small class="text-warning">(currently: {{ $item->repair }})</small>
                                    </label>
                                    <div class="input-group">
                                        <input type="number" name="new_broke"
                                            class="form-control"
                                            value="0" min="0">
                                        <span class="input-group-text">item</span>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end gap-2">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                        Cancel
                                    </button>
                                    <button class="btn btn-primary">
                                        Update
                                    </button>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
                @endif

                @empty
                <tr>
                    <td colspan="{{ auth()->user()->role == 'admin' ? 7 : 6 }}" class="text-center">No Item found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if(auth()->user()->role == 'admin')
<div class="modal fade" id="addModal">
    <div class="modal-dialog">
        <div class="modal-content p-4">

            <h5>Add Item Forms</h5>
            <small class="text-muted">Please fill all input form with right value.</small>

            <form method="POST" action="{{ route('items.store') }}">
                @csrf

                <div class="mb-3 mt-3">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Category</label>
                    <select name="category_id" class="form-control" required>
                        <option value="">Pilih Category</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">
                            {{ $cat->name }} - {{ $cat->division_pj }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label>Total</label>
                    <div class="input-group">
                        <input type="number" name="total" class="form-control" required>
                        <span class="input-group-text">item</span>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button class="btn btn-primary">
                        Submit
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
@endif

<style>
    .bg-purple {
        background-color: #6f42c1 !important;
    }

    .btn-purple {
        background-color: #6f42c1;
        border-color: #6f42c1;
        color: white;
    }

    .btn-purple:hover {
        background-color: #5a32a3;
        border-color: #5a32a3;
        color: white;
    }
</style>

@endsection