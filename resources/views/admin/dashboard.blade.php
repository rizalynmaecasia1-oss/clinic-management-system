@extends('layouts.app')
@section('title', 'Admin Dashboard')
@section('content')
<div class="card">
    <h2>Admin Dashboard</h2>
    <p>Registered users: <strong>{{ $users }}</strong></p>
    <p>
        @foreach(\App\Models\Appointment::STATUSES as $s)
            {{ ucfirst($s) }}: <strong>{{ $byStatus[$s] ?? 0 }}</strong> &nbsp;
        @endforeach
    </p>
</div>
<div class="card">
    <h3>Recent appointments</h3>
    <table>
        <thead><tr><th>Patient</th><th>Reason</th><th>Schedule</th><th>Status</th></tr></thead>
        <tbody>
        @foreach($recent as $a)
            <tr><td>{{ $a->user->name }}</td><td>{{ $a->reason }}</td><td>{{ $a->scheduled_at->format('M d, Y h:i A') }}</td><td>{{ ucfirst($a->status) }}</td></tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
