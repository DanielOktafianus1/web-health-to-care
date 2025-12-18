@extends('adminWeb.base')
@section('content')
    <div class="d-flex align-items-center mb-4">
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('healthTracker.index') }}" class=" text-decoration-none">
                <h2 class="m-0 text-secondary fw-normal">Health Tracker</h2>
            </a>
            <span class="text-muted">/</span>
            <h2 class="m-0 fw-bold">Update Health Tracker</h2>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('healthTracker.update', $healthTracker->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="p-5 w-100 border rounded-3 mb-5" style="background-color: #1f1f26;"> <!-- card dark -->
            <div class="row">
                <div class="col-12">
                    <!-- Target Check -->
                    <div class="mb-3">
                        <label for="targetCheck" class="form-label text-secondary">Target Check</label>
                        <input type="text" class="form-control h-25 text-light bg-dark border-secondary" id="targetCheck"
                            name="organ" required placeholder="Enter target to check..."
                            value="{{ $healthTracker->organ }}">
                    </div>
                </div>
            </div>

            <!-- Submit Button (optional) -->
            <div class="text-end">
                <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold">Save</button>
            </div>
        </div>
    </form>

@endsection
