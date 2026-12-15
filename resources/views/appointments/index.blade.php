@extends('layouts.app')
@section('title', 'Appointments')
@section('content')
<div class="card">
    <h2>{{ auth()->user()->isAdmin() ? 'All Appointments' : 'My Appointments' }}</h2>
    <form method="GET" action="{{ route('appointments.index') }}" class="row">
        <div style="flex:2"><label for="search">Search</label>
            <input id="search" name="search" value="{{ $filters['search'] ?? '' }}" maxlength="100" placeholder="Reason, notes{{ auth()->user()->isAdmin() ? ', patient' : '' }}"></div>
        <div style="flex:1"><label for="status">Status</label>
            <select id="status" name="status">
                <option value="">All</option>
                @foreach(\App\Models\Appointment::STATUSES as $s)
                    <option value="{{ $s }}" @selected(($filters['status'] ?? '') === $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select></div>
        <button type="submit">Filter</button>
        <a class="btn" href="{{ route('appointments.create') }}">+ New</a>
    </form>
    @error('search')<div class="err">{{ $message }}</div>@enderror
</div>
<div class="card">
    <table>
        <thead><tr>@if(auth()->user()->isAdmin())<th>Patient</th>@endif<th>Reason</th><th>Schedule</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        @forelse($appointments as $a)
            <tr>
                @if(auth()->user()->isAdmin())<td>{{ $a->user->name }}</td>@endif
                <td>{{ $a->reason }}</td>
                <td>{{ $a->scheduled_at->format('M d, Y h:i A') }}</td>
                <td>
                    @if(auth()->user()->isAdmin())
                        <form method="POST" action="{{ route('admin.appointments.status', $a) }}" class="inline">
                            @csrf @method('PATCH')
                            <select name="status">
                                @foreach(\App\Models\Appointment::STATUSES as $s)
                                    <option value="{{ $s }}" @selected($a->status === $s)>{{ ucfirst($s) }}</option>
                                @endforeach
                            </select>
                            <button type="submit">Save</button>
                        </form>
                    @else
                        {{ ucfirst($a->status) }}
                    @endif
                </td>
                <td>
                    <a href="{{ route('appointments.show', $a) }}">View</a>
                    @can('update', $a) | <a href="{{ route('appointments.edit', $a) }}">Edit</a>@endcan
                    @can('delete', $a)
                        <form method="POST" action="{{ route('appointments.destroy', $a) }}" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="danger">Delete</button>
                        </form>
                    @endcan
                </td>
            </tr>
        @empty
            <tr><td colspan="5">No appointments found.</td></tr>
        @endforelse
        </tbody>
    </table>
    <p>{{ $appointments->links() }}</p>
</div>
@endsection
