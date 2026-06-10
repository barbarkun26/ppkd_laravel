@extends('layouts.app')
@section('title', 'Create New Student')
@section('content')

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">{{ $title ?? '' }}</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('instructor.update', $edit->id) }}" method="post">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="">Major</label>
                    <select name="major_id" id="" class="form-control">
                        <option value="">Select One</option>
                        @foreach($majors as $major)
                            <option {{ $major->id == $edit->major_id ? 'selected' : '' }} value="{{ $major->id }}">
                                {{ $major->name }}
                            </option>

                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="">Name</label><br>
                    <input type="text" class="form-control" placeholder="Enter Your Phone Number" value="{{ $edit->name }}"
                        name="name">
                </div>
                <div class="mb-3">
                    <label for="">Phone</label><br>
                    <input type="text" class="form-control" placeholder="Enter Your Phone Number" value="{{ $edit->phone }}"
                        name="phone">
                </div>
                <div class="mb-3">
                    <label for="">email</label><br>
                    <input type="email" class="form-control" placeholder="Enter Your Email"
                        value="{{ old('instructor', $edit->user->email) }}" name="email">
                </div>
                <div class="mb-3">
                    <label for="">Password</label><br>
                    <input type="password" class="form-control" placeholder="Enter Your Phone Number"
                        value="{{ $edit->password }}" name="password">
                </div>
                <button class="btn btn-primary" type="submit">Save</button>
                <a href="{{ url()->previous() }}" class="text-secondary">Back</a>

            </form>
        </div>
    </div>

@endsection