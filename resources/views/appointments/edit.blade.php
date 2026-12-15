@extends('layouts.app')
@section('title', 'Edit Appointment')
@section('content')
<div class="card">
    <h2>Edit Appointment</h2>
    <form method="POST" action="{{ route('appointments.update', $appointment) }}" enctype="multipart/form-data">
        @method('PUT')
        @include('appointments._form')
        <p><button type="submit">Update</button> <a class="btn danger" href="{{ route('appointments.show', $appointment) }}">Cancel</a></p>
    </form>
</div>
@endsection
