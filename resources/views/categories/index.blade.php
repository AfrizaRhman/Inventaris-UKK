@extends('layouts.app')
@section('content')

<div class="card shadow-sm">

    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0">Category Table</h5>
            <small class="text-muted">Add, delete, update Category</small>
        </div>

        <button class="btn btn-primary btn-sm" onclick="showAddModal()">
            <i class="fa-solid fa-plus"></i> Add Category
        </button>
    </div>

    @if(session('success'))
    <div class="alert alert-success m-3">
        {{ session('success') }}
    </div>
    @endif

    <div class="card-body p-0">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Name</th>
                    <th>Division</th>
                    <th>Total Items</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($categories as $i => $c)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $c->name }}</td>
                    <td>{{ $c->division_pj }}</td>
                    <td>{{ $c->items_count }}</td>

                    <td>
                        <button class="btn btn-sm bg-purple text-white"
                            onclick="showEditModal('{{ $c->id }}','{{ $c->name }}','{{ $c->division_pj }}')">
                            Edit
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">No data</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- ================= MODAL ADD ================= -->
<div class="modal fade" id="addModal">
    <div class="modal-dialog">
        <div class="modal-content p-4">

            <h5>Add Category</h5>
            <small class="text-muted">Please fill all input form with right value.</small>

            <form method="POST" action="{{ route('categories.store') }}">
                @csrf
                <div class="mb-3 mt-3">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control mb-2" placeholder="Name" required>
                </div>

                <div class="mb-3 mt-3">
                    <label>Division</label>
                    <select name="division_pj" class="form-control mb-2" required>
                        <option value="">Select Division</option>
                        <option value="sarpras">Sarpras</option>
                        <option value="tata usaha">Tata Usaha</option>
                        <option value="tefa">Tefa</option>
                    </select>
                </div>

                <button class="btn btn-primary">Save</button>
            </form>

        </div>
    </div>
</div>

<!-- ================= MODAL EDIT ================= -->
<div class="modal fade" id="editModal">
    <div class="modal-dialog">
        <div class="modal-content p-4">

            <h5>Edit Category</h5>

            <form method="POST" id="editForm">
                @csrf
                @method('PUT')

                <input type="text" name="name" id="editName" class="form-control mb-2" required>

                <select name="division_pj" id="editDivision" class="form-control mb-2" required>
                    <option value="sarpras">Sarpras</option>
                    <option value="tata usaha">Tata Usaha</option>
                    <option value="tefa">Tefa</option>
                </select>

                <button class="btn btn-primary">Update</button>
            </form>

        </div>
    </div>
</div>


<!-- ================= SCRIPT ================= -->
<script>
    function showAddModal() {
        new bootstrap.Modal(document.getElementById('addModal')).show();
    }

    function showEditModal(id, name, division) {
        let modal = new bootstrap.Modal(document.getElementById('editModal'));

        document.getElementById('editName').value = name;
        document.getElementById('editDivision').value = division;

        document.getElementById('editForm').action = "/categories/" + id;

        modal.show();
    }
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