@extends('layouts.app')
@section('title', 'Create New Major')
@section('content')

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">{{ $title ?? '' }}</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('major.update', $edit->id) }}" method="post">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="">Name</label>
                    <input type="text" class="form-control" placeholder="Enter your name" name="name" required
                        value="{{ $edit->name }}">
                </div>
                <div class="mb-3">
                    <label for="">Status</label><br>
                    <input type="radio" placeholder="Enter your email" name="is_active" value="1" {{ $edit->is_active == 1 ? 'checked' : '' }}> Active
                    <input type="radio" placeholder="Enter your email" name="is_active" value="0" {{ $edit->is_active == 0 ? 'checked' : '' }}> InActive
                </div>
                <button class="btn btn-primary" type="submit">Save</button>
                <a href="{{ url()->previous() }}" class="text-secondary">Back</a>
            </form>
        </div>
    </div>

@endsection