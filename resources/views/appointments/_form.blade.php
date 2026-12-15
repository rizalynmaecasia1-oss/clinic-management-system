@csrf
<label for="reason">Reason for visit</label>
<input id="reason" name="reason" value="{{ old('reason', $appointment->reason ?? '') }}" required maxlength="150">
@error('reason')<div class="err">{{ $message }}</div>@enderror

<label for="scheduled_at">Schedule</label>
<input id="scheduled_at" type="datetime-local" name="scheduled_at"
       value="{{ old('scheduled_at', isset($appointment) ? $appointment->scheduled_at->format('Y-m-d\TH:i') : '') }}" required>
@error('scheduled_at')<div class="err">{{ $message }}</div>@enderror

<label for="notes">Notes</label>
<textarea id="notes" name="notes" rows="4" maxlength="1000">{{ old('notes', $appointment->notes ?? '') }}</textarea>
@error('notes')<div class="err">{{ $message }}</div>@enderror

<label for="attachment">Medical document / referral (PDF, JPG, PNG, max 2MB)</label>
<input id="attachment" type="file" name="attachment" accept=".pdf,.jpg,.jpeg,.png">
@error('attachment')<div class="err">{{ $message }}</div>@enderror
