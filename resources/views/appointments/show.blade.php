@extends('layouts.app')
@section('title', 'Appointment')
@section('content')
<div class="card">
    <h2>Appointment #{{ $appointment->id }}</h2>
    <p><strong>Patient:</strong> {{ $appointment->user->name }}</p>
    <p><strong>Reason:</strong> {{ $appointment->reason }}</p>
    <p><strong>Schedule:</strong> {{ $appointment->scheduled_at->format('M d, Y h:i A') }}</p>
    <p><strong>Status:</strong> {{ ucfirst($appointment->status) }}</p>
    <p><strong>Notes:</strong> {{ $appointment->notes ?: '-' }}</p>
    <p><strong>Attachment:</strong>
        @if($appointment->attachment_path)
            <a href="{{ route('appointments.attachment', $appointment) }}">{{ $appointment->attachment_name }}</a>
        @else - @endif
    </p>
    <a class="btn" href="{{ route('appointments.index') }}">Back</a>
    @can('update', $appointment)<a class="btn" href="{{ route('appointments.edit', $appointment) }}">Edit</a>@endcan
</div>
@endsection
