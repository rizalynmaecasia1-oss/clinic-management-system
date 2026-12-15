<?php

namespace App\Http\Controllers;

use App\Http\Requests\AppointmentRequest;
use App\Models\Appointment;
use App\Services\AttachmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class AppointmentController extends Controller
{
    public function __construct(private AttachmentService $attachments)
    {
    }

    public function index(Request $request)
    {
        Gate::authorize('viewAny', Appointment::class);

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(Appointment::STATUSES)],
        ]);

        $user = $request->user();
        $query = Appointment::with('user')->latest('scheduled_at');

        // Ownership scope: patients only ever query their own rows
        if (! $user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['search'])) {
            // Parameterized query (bound values) + LIKE wildcards escaped
            $term = '%'.addcslashes($filters['search'], '\\%_').'%';
            $query->where(function ($q) use ($term, $user) {
                $q->where('reason', 'like', $term)->orWhere('notes', 'like', $term);
                if ($user->isAdmin()) {
                    $q->orWhereHas('user', fn ($u) => $u->where('name', 'like', $term));
                }
            });
        }

        return view('appointments.index', [
            'appointments' => $query->paginate(10)->withQueryString(),
            'filters' => $filters,
        ]);
    }

    public function create()
    {
        Gate::authorize('create', Appointment::class);

        return view('appointments.create');
    }

    public function store(AppointmentRequest $request): RedirectResponse
    {
        Gate::authorize('create', Appointment::class);

        $appointment = new Appointment($request->safe()->only(['reason', 'scheduled_at', 'notes']));
        $appointment->user_id = $request->user()->id; // never taken from the request

        if ($request->hasFile('attachment')) {
            $appointment->forceFill($this->attachments->store($request->file('attachment')));
        }
        $appointment->save();

        return redirect()->route('appointments.show', $appointment)->with('status', 'Appointment created.');
    }

    public function show(Appointment $appointment)
    {
        Gate::authorize('view', $appointment);

        return view('appointments.show', compact('appointment'));
    }

    public function edit(Appointment $appointment)
    {
        Gate::authorize('update', $appointment);

        return view('appointments.edit', compact('appointment'));
    }

    public function update(AppointmentRequest $request, Appointment $appointment): RedirectResponse
    {
        Gate::authorize('update', $appointment);

        $appointment->fill($request->safe()->only(['reason', 'scheduled_at', 'notes']));

        if ($request->hasFile('attachment')) {
            $this->attachments->delete($appointment->attachment_path);
            $appointment->forceFill($this->attachments->store($request->file('attachment')));
        }
        $appointment->save();

        return redirect()->route('appointments.show', $appointment)->with('status', 'Appointment updated.');
    }

    public function destroy(Appointment $appointment): RedirectResponse
    {
        Gate::authorize('delete', $appointment);

        $this->attachments->delete($appointment->attachment_path);
        $appointment->delete();

        return redirect()->route('appointments.index')->with('status', 'Appointment deleted.');
    }
}
