@extends('layouts.app')
@section('title', 'New Appointment')
@section('content')
<div class="card">
    <h2>New Appointment</h2>
    <form method="POST" action="{{ route('appointments.store') }}" enctype="multipart/form-data">
        @include('appointments._form')
        <p><button type="submit">Save</button> <a class="btn danger" href="{{ route('appointments.index') }}">Cancel</a></p>
    </form>
</div>
@endsection
