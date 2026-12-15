<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', [
            'byStatus' => Appointment::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
            'users' => User::count(),
            'recent' => Appointment::with('user')->latest()->limit(5)->get(),
        ]);
    }

    public function updateStatus(Request $request, Appointment $appointment): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::in(Appointment::STATUSES)]]);

        $appointment->forceFill($data)->save();
        Log::info('Appointment status changed', ['appointment' => $appointment->id, 'by' => $request->user()->id, 'status' => $data['status']]);

        return back()->with('status', 'Status updated.');
    }
}
