@extends('layouts.app')

@section('content')

<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0">Admin Accounts Table</h5>
            <small class="text-muted">Add, delete, update admin-accounts</small>
        </div>

        <div class="d-flex gap-2">

            <!-- EXPORT (ADMIN + OPERATOR) -->
            <a href="{{ route('users.export') }}" class="btn btn-purple btn-sm">
                <i class="fa-solid fa-file-excel"></i> Export Excel
            </a>

            <!-- ADD (ADMIN ONLY) -->
            @if(auth()->user()->role == 'admin')
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">
                <i class="fa-solid fa-plus"></i> Add Users
            </button>
            @endif

        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
        <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
        @if(session('generated_password'))
            <br><strong>Email:</strong> {{ session('generated_email') }}
            <br><strong>Password:</strong> <code>{{ session('generated_password') }}</code>
            <br><small class="text-muted"><i class="fa-solid fa-triangle-exclamation me-1"></i>Simpan password ini! Tidak akan ditampilkan lagi setelah halaman di-refresh.</small>
        @endif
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
                    <th>Name</th>
                    <th>Email</th>
                    <th style="width:200px">Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($users as $i => $user)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>

                    <td>
                        {{-- 🔥 ADMIN: Edit + Delete --}}
                        @if(auth()->user()->role == 'admin')
                            <button class="btn btn-sm btn-purple"
                                data-bs-toggle="modal"
                                data-bs-target="#edit{{ $user->id }}">
                                <i class="fa-solid fa-pen-to-square"></i> Edit
                            </button>

                            <form method="POST" action="{{ route('users.destroy',$user->id) }}"
                                class="d-inline"
                                onsubmit="return confirm('Yakin hapus user ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">
                                    <i class="fa-solid fa-trash"></i> Delete
                                </button>
                            </form>
                        @endif

                        {{-- 🔥 OPERATOR: Reset Password + Delete --}}
                        @if(auth()->user()->role == 'operator')
                        <div class="d-flex gap-1">
                            <form method="POST" action="{{ route('users.resetPassword', $user->id) }}"
                                onsubmit="return confirm('Reset password user {{ $user->name }} ke password awal?')">
                                @csrf
                                <button class="btn btn-sm btn-warning">
                                    <i class="fa-solid fa-key"></i> Reset
                                </button>
                            </form>

                            <form method="POST" action="{{ route('users.destroy',$user->id) }}"
                                onsubmit="return confirm('Yakin hapus user ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">
                                    <i class="fa-solid fa-trash"></i> Delete
                                </button>
                            </form>
                        </div>
                        @endif
                    </td>
                </tr>

                {{-- MODAL EDIT (ADMIN ONLY) --}}
                @if(auth()->user()->role == 'admin')
                <div class="modal fade" id="edit{{ $user->id }}">
                    <div class="modal-dialog">
                        <div class="modal-content p-4">

                            <h5>Edit User</h5>

                            <form method="POST" action="{{ route('users.update',$user->id) }}">
                                @csrf
                                @method('PUT')

                                <div class="mb-2">
                                    <label class="form-label">Name</label>
                                    <input type="text" name="name"
                                        value="{{ $user->name }}"
                                        class="form-control" required>
                                </div>

                                <div class="mb-2">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email"
                                        value="{{ $user->email }}"
                                        class="form-control" required>
                                </div>

                                <div class="mb-2">
                                    <label class="form-label">Role</label>
                                    <select name="role" class="form-control" required>
                                        <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                                        <option value="operator" {{ $user->role == 'operator' ? 'selected' : '' }}>Operator</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">New Password</label>
                                    <input type="password" class="form-control" id="new_password-{{ $user->id }}"
                                        name="new_password" placeholder="Kosongkan jika tidak ingin mengubah password">
                                    <small class="text-muted">Biarkan kosong jika tidak ingin mengubah password</small>
                                    @error('new_password') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <button class="btn btn-primary">
                                    <i class="fa-solid fa-floppy-disk"></i> Update
                                </button>
                            </form>

                        </div>
                    </div>
                </div>
                @endif

                @empty
                <tr>
                    <td colspan="4" class="text-center">No data</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL ADD -->
<div class="modal fade" id="addModal">
    <div class="modal-dialog">
        <div class="modal-content p-4">

            <h5>Add User</h5>
            <small class="text-muted">Please fill all input form with right value.</small>

            <form method="POST" action="{{ route('users.store') }}">
                @csrf
                <div class="mb-3 mt-3">
                    <label>Name</label>
                    <input type="text" name="name" placeholder="Name"
                        class="form-control mb-2" required>
                </div>

                <div class="mb-3 mt-3">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="Email"
                        class="form-control mb-2" required>
                </div>

                <div class="mb-3 mt-3">
                    <label>Role</label>
                    <select name="role" class="form-control mb-2" required>
                        <option value="">Select Role</option>
                        <option value="admin">Admin</option>
                        <option value="operator">Operator</option>
                    </select>
                </div>

                <button class="btn btn-success">Save</button>
            </form>

        </div>
    </div>
</div>

<style>
    .btn-purple {
        background-color: #6f42c1;
        color: white;
    }

    .btn-purple:hover {
        background-color: #5a32a3;
    }
</style>

@endsection