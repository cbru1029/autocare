@extends('layouts.app')

@section('title', 'Edit Vehicle')

@section('content')

<h1 class="mb-4">Edit Vehicle</h1>

<div class="card shadow-sm">
    <div class="card-body">

        <form method="POST"
              action="{{ route('vehicles.update', $vehicle) }}">

            @csrf
            @method('PUT')

            @include('vehicles.form')

        </form>

    </div>
</div>

@endsection