@extends('layouts.app')

@section('content')
    <div class="container">
        <h3 class="mb-4">My Profile</h3>

        <div class="card">
            <div class="card-body">
                <h5 class="card-title">User Information</h5>

                <p>
                    <strong>Name:</strong>
                    {{ Auth::user()->name }}
                </p>

                <p>
                    <strong>Email:</strong>
                    {{ Auth::user()->email }}
                </p>
            </div>
        </div>
    </div>
@endsection
