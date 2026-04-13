@extends('layouts.app')

@section('content')

<div class="card p-3 shadow-sm mb-4">
    
    <div class="d-flex justify-content-between align-items-center">

        <p class="mb-0">Check menu in sidebar</p>

        <div class="dropdown">
            <button class="btn btn-light dropdown-toggle" data-bs-toggle="dropdown">
                {{ auth()->user()->name }}
            </button>

            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="dropdown-item">
                            <i class="fa-solid fa-right-from-bracket"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>

    </div>

</div>

@endsection