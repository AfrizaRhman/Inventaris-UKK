@extends('layouts.app')

@section('content')

<div class="card shadow-sm border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-semibold">
            Detail Lending - {{ $item->name }}
        </h5>

        <a href="{{ route('items.index') }}" class="btn btn-secondary btn-sm">
            ← Back
        </a>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                
                <thead class="table-light">
                    <tr>
                        <th width="50">#</th>
                        <th>Item</th>
                        <th>Total Item</th>
                        <th>Name</th>
                        <th>Total Pinjam</th>
                        <th>Keterangan</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Edited By</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($item->lendings as $i => $l)
                    <tr>
                        <td>{{ $i + 1 }}</td>

                        {{-- Item --}}
                        <td class="fw-semibold">
                            {{ $item->name }}
                        </td>

                        {{-- Total Item --}}
                        <td>
                            <span>
                                {{ $item->total }}
                            </span>
                        </td>

                        {{-- Nama Peminjam --}}
                        <td>{{ $l->name }}</td>

                        {{-- Total Pinjam --}}
                        <td>
                            <span>
                                {{ $l->total }}
                            </span>
                        </td>

                        {{-- Keterangan --}}
                        <td>{{ $l->keterangan }}</td>

                        {{-- Date --}}
                        <td>
                            {{ \Carbon\Carbon::parse($l->date)->format('d M Y') }}
                        </td>

                        {{-- Status --}}
                        <td>
                            @if($l->returned)
                                <span class="badge bg-success">Returned</span>
                            @else
                                <span class="badge bg-warning text-dark">Not Returned</span>
                            @endif
                        </td>

                        {{-- Edited By --}}
                        <td>{{ $l->edited_by ?? '-' }}</td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-4 text-muted">
                            No lending data
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>
</div>

@endsection