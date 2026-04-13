@extends('layouts.app')

@section('content')

<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">

        <div>
            <h5 class="mb-0">Lending Table</h5>
            <small class="text-muted">Add, delete, update Lending</small>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('lendings.export') }}" class="btn btn-sm bg-purple text-white">
                <i class="fa-solid fa-file-excel"></i> Export Excel
            </a>

            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">
                <i class="fa-solid fa-plus"></i> Add Lending
            </button>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success m-3">{{ session('success') }}</div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger m-3">{{ session('error') }}</div>
    @endif

    <div class="card-body p-0">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Item</th>
                    <th>Total</th>
                    <th>Name</th>
                    <th>Ket.</th>
                    <th>Date</th>
                    <th>Returned</th>
                    <th>Edited By</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach($lendings as $i => $l)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $l->item->name }}</td>
                    <td>{{ $l->total }}</td>
                    <td>{{ $l->name }}</td>
                    <td>{{ $l->keterangan }}</td>
                    <td>{{ $l->date }}</td>

                    <td>
                        @if($l->returned)
                        <span class="badge bg-success">
                            returned <br> <small>
                {{ $l->created_at?->tz('Asia/Jakarta')->format('d-m-Y H:i') }}
            </small>
        </span>
                        @else
                        <span class="badge bg-warning">not returned <br> <small>
                {{ $l->returned_at?->tz('Asia/Jakarta')->format('d-m-Y H:i') }}
            </small>
        </span>
                        @endif
                    </td>

                    <td>{{ $l->edited_by }}</td>

                    <td>
                        @if(!$l->returned)
                        <form method="POST" action="{{ route('lendings.returned',$l->id) }}" class="d-inline">
                            @csrf
                            <button class="btn btn-warning btn-sm">Returned</button>
                        </form>
                        @else
                        <form method="POST" action="{{ route('lendings.destroy',$l->id) }}" class="d-inline"  onsubmit="return confirm('Yakin hapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Delete</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>
    </div>
</div>

<div class="modal fade" id="addModal">
    <div class="modal-dialog">
        <div class="modal-content p-4">

            <h5 class="mb-3">Lending Form</h5>

            <form method="POST" action="{{ route('lendings.store') }}">
                @csrf

                <div class="mb-3">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div id="items-wrapper">

                    <div class="item-row border rounded p-3 mb-3 position-relative">

                        <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-2 remove-item" style="display:none;">
                            ✕
                        </button>

                        <div class="mb-2">
                            <label>Item</label>
                            <select name="item_id[]" class="form-control" required>
                                <option value="">Select Item</option>
                                @foreach($items as $item)
                                @php
                                $available = max(0, $item->total - $item->lending - $item->repair);
                                @endphp

                                <option value="{{ $item->id }}">
                                    {{ $item->name }} (available: {{ $available }})
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label>Total</label>
                            <input type="number" name="total[]" class="form-control" required>
                        </div>

                    </div>

                </div>

                <div class="mb-3">
                    <a href="#" id="add-more" class="text-primary">+ More</a>
                </div>

                <div class="mb-3">
                    <label>Keterangan</label>
                    <textarea name="keterangan" class="form-control"></textarea>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <button type="submit" class="btn btn-primary">Submit</button>
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('add-more').addEventListener('click', function(e) {
        e.preventDefault();

        let wrapper = document.getElementById('items-wrapper');

        let newItem = `
        <div class="item-row border rounded p-3 mb-3 position-relative">

            <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-2 remove-item">
                ✕
            </button>

            <div class="mb-2">
                            <label>Item</label>
                            <select name="item_id[]" class="form-control" required>
                                <option value="">Select Item</option>
                                @foreach($items as $item)
                                @php
                                $available = max(0, $item->total - $item->lending - $item->repair);
                                @endphp

                                <option value="{{ $item->id }}">
                                    {{ $item->name }} (available: {{ $available }})
                                </option>
                                @endforeach
                            </select>
                        </div>

            <div>
                <label>Total</label>
                <input type="number" name="total[]" class="form-control" required>
            </div>

        </div>
    `;

        wrapper.insertAdjacentHTML('beforeend', newItem);
    });


    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-item')) {
            e.target.closest('.item-row').remove();
        }
    });
</script>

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