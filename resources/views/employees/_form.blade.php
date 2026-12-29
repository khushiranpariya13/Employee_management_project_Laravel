<div class="form-grid">
<div class="field"><label>Employee ID *</label><input name="employee_code" value="{{ old('employee_code',$employee->employee_code) }}" placeholder="EMP-001" required>@error('employee_code')<small class="field-error">{{ $message }}</small>@enderror</div>
<div class="field"><label>Full name *</label><input name="name" value="{{ old('name',$employee->name) }}" required>@error('name')<small class="field-error">{{ $message }}</small>@enderror</div>
<div class="field"><label>Email *</label><input type="email" name="email" value="{{ old('email',$employee->email) }}" required>@error('email')<small class="field-error">{{ $message }}</small>@enderror</div>
<div class="field"><label>Phone</label><input name="phone" value="{{ old('phone',$employee->phone) }}"></div>
<div class="field"><label>Department</label><select name="department_id"><option value="">Unassigned</option>@foreach($departments as $d)<option value="{{ $d->id }}" @selected(old('department_id',$employee->department_id)==$d->id)>{{ $d->name }}</option>@endforeach</select></div>
<div class="field"><label>Designation *</label><input name="designation" value="{{ old('designation',$employee->designation) }}" required></div>
<div class="field"><label>Monthly salary (₹) *</label><input type="number" min="0" step="0.01" name="salary" value="{{ old('salary',$employee->salary ?? 0) }}" required></div>
<div class="field"><label>Joining date *</label><input type="date" name="joining_date" value="{{ old('joining_date',$employee->joining_date?->format('Y-m-d')) }}" required></div>
<div class="field"><label>Status *</label><select name="status"><option @selected(old('status',$employee->status ?? 'Active')==='Active')>Active</option><option @selected(old('status',$employee->status ?? 'Active')==='Inactive')>Inactive</option></select></div></div>
<div class="actions-inline"><button class="btn">Save employee</button><a class="btn outline" href="{{ route('employees.index') }}">Cancel</a></div>
