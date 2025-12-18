@extends('adminWeb.base')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-5">
        <h2 class="text-white fw-bold">User List</h2>
        <a href="{{ route('games.create') }}" class="btn btn-primary p-2">+ Create Game</a>
    </div>

    {{-- Inactive Users --}}
    @if ($users->where('isActive', 0)->isEmpty())
    @else
        <h4 class="text-white">Unconfirmed Users</h4>
        <div class="table-responsive mb-5" style="scrollbar-width: none">
            <table class="table table-dark table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th><i class="mdi mdi-account"></i> Full Name</th>
                        <th><i class="mdi mdi-email"></i> Email</th>
                        <th><i class="mdi mdi-home"></i> Address</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users->where('isActive', 0) as $index => $user)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->alamat }}</td>
                            <td><span class="badge bg-danger p-1 ">Inactive</span></td>
                            <td class="d-flex gap-2">
                                <form action="{{ route('userApproved', $user->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-success">Approve</button>
                                </form>
                                <a href="#" class="btn btn-sm btn-outline-warning">Edit</a>
                                <a href="#" class="btn btn-sm btn-outline-danger">Delete</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    {{-- Active Users --}}
    <h4 class="text-white">Confirmed Users</h4>
    @if ($users->where('isActive', 1)->isEmpty())
        <div class="container my-4">
            <div
                class="text-center py-4 px-3 bg-dark rounded border d-flex justify-content-center align-items-center gap-2">

                <h5 class="mb-0 text-secondary fw-bold">No Active Users Yet</h5>
            </div>
        </div>
    @else
        <div class="table-responsive" style="scrollbar-width: none">
            <table class="table table-dark table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th><i class="mdi mdi-account"></i> Full Name</th>
                        <th><i class="mdi mdi-email"></i> Email</th>
                        <th><i class="mdi mdi-home"></i> Address</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users->where('isActive', 1) as $index => $user)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->alamat }}</td>
                            <td><span class="badge bg-success badge-sm p-1">Active</span></td>
                            <td>
                                <a href="#" class="btn btn-sm btn-outline-warning">Edit</a>
                                <a href="#" class="btn btn-sm btn-outline-danger">Delete</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
