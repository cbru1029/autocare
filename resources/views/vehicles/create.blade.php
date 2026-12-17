@extends('layouts.app')

@section('title', 'Add Vehicle')

@section('content')

<h1 class="mb-4">Add Vehicle</h1>

<div class="card shadow-sm">
    <div class="card-body">

        <form method="POST"
              action="{{ route('vehicles.store') }}">

            @csrf

            @include('vehicles.form')

        </form>

    </div>
</div>

@endsection