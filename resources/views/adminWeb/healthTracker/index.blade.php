@extends('adminWeb.base')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-5">
        <h2 class="text-white fw-bold">Health Tracker</h2>
        <a href="{{ route('healthTracker.create') }}" class="btn btn-primary p-2">+ Add Health Tracker</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <br>

    @if ($healthTrackers->isEmpty())
        <div class="m-auto text-center text-secondary w-50">
            <h1>No Health Tracker Yet</h1>
            <p>There are currently no health tracking records. Please <a href="{{ route('healthTracker.create') }}">add</a>
                a
                new
                entry to begin.</p>
        </div>
    @else
        <div class="table-responsive" style="scrollbar-width: none">
            <table class="table table-dark table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th><i class="mdi mdi-account"></i> Full Name</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($healthTrackers as $index => $healthTracker)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $healthTracker->organ }}</td>
                            <td class="d-flex gap-1">
                                <a href="{{ route('healthTracker.edit', $healthTracker->id) }}"
                                    class="btn btn-sm btn-outline-warning">Edit</a>
                                <form action="{{ route('healthTracker.destroy', $healthTracker->id) }}" method="POST">
                                    @method('DELETE')
                                    @csrf
                                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
