@extends('layouts.app')
@section('title', 'Locker Management')
@section('content')

    {{--
    kalo @include css nya gabisa jalan
    jadi pakai $extends
    --}}

    <!-- title di atas tabel -->

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">{{ $title ?? '' }}</h3>
            <!-- di ambil dari controller -->
        </div>
        <div class="card-body">
            <div class="mb-3" align="right">
                <a href="{{ route('locker.create') }}" class="btn btn-primary">Create New User</a>
            </div>
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Locker Code</th>
                        <th>Major Name</th>
                        <th>Batch</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($lockers as $index => $locker)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $locker->locker_name }}</td>
                            <td>{{ $locker->major_name }}</td>
                            <td>{{ $locker->batch }}</td>
                            <td>
                                @if ($locker->status == 'Available')
                                    <span class="badge text-white bg-primary">{{ $locker->status }}</span>
                                @elseif ($locker->status == 'Unavailable')
                                    <span class="badge text-white bg-secondary">{{ $locker->status }}</span>
                                @elseif ($locker->status == 'Damaged')
                                    <span class="badge text-dark bg-warning">{{ $locker->status }}</span>
                                @elseif ($locker->status == 'Missing')
                                    <span class="badge text-white bg-danger">{{ $locker->status }}</span>
                                @else
                                    <span class="badge text-white bg-secondary">{{ $locker->status ?? 'Unknown' }}</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('locker.edit', $locker->id) }}" class="btn btn-outline-success icon">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('locker.destroy', $locker->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-outline-danger"
                                        onclick="return confirm('Yakin ingin menghapus locker {{ $locker->locker_name }} ?')">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>

                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>


@endsection