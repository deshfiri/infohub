@php $isEdit = isset($business) && $business->exists; @endphp

<div class="row g-3">
    {{-- Client Details --}}
    <div class="col-12">
        <div class="data-card">
            <div class="card-header fw-semibold"><i class="bi bi-person-badge me-2 text-primary"></i>Client Details</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-medium">Client Name <span class="text-danger">*</span></label>
                        <input type="text" name="client_name" required
                               class="form-control @error('client_name') is-invalid @enderror"
                               value="{{ old('client_name', $business->client_name ?? '') }}">
                        @error('client_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-medium">Country</label>
                        <input type="text" name="country"
                               class="form-control @error('country') is-invalid @enderror"
                               value="{{ old('country', $business->country ?? '') }}">
                        @error('country')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-medium">WhatsApp Number</label>
                        <input type="text" name="whatsapp_number"
                               class="form-control @error('whatsapp_number') is-invalid @enderror"
                               value="{{ old('whatsapp_number', $business->whatsapp_number ?? '') }}">
                        @error('whatsapp_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-medium">DFID Number</label>
                        <input type="text" name="dfid_number"
                               class="form-control font-monospace @error('dfid_number') is-invalid @enderror"
                               value="{{ old('dfid_number', $business->dfid_number ?? '') }}">
                        @error('dfid_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-medium">Serial</label>
                        <input type="text" name="serial"
                               class="form-control @error('serial') is-invalid @enderror"
                               value="{{ old('serial', $business->serial ?? '') }}">
                        @error('serial')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-medium">Joining Date</label>
                        <input type="date" name="joining_date"
                               class="form-control @error('joining_date') is-invalid @enderror"
                               value="{{ old('joining_date', isset($business) && $business->joining_date ? $business->joining_date->format('Y-m-d') : '') }}">
                        @error('joining_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Business Details --}}
    <div class="col-12">
        <div class="data-card">
            <div class="card-header fw-semibold"><i class="bi bi-building me-2 text-primary"></i>Business Details</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-medium">Business Name</label>
                        <input type="text" name="business_name"
                               class="form-control @error('business_name') is-invalid @enderror"
                               value="{{ old('business_name', $business->business_name ?? '') }}">
                        @error('business_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-medium">Business Website</label>
                        <input type="text" name="business_website"
                               class="form-control @error('business_website') is-invalid @enderror"
                               value="{{ old('business_website', $business->business_website ?? '') }}">
                        @error('business_website')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-medium">Payment</label>
                        <select name="payment" class="form-select @error('payment') is-invalid @enderror">
                            <option value="">— Select —</option>
                            <option value="paid"   {{ old('payment', $business->payment ?? '') === 'paid'   ? 'selected' : '' }}>Paid</option>
                            <option value="unpaid" {{ old('payment', $business->payment ?? '') === 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                        </select>
                        @error('payment')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-medium">Category</label>
                        <input type="text" name="category"
                               class="form-control @error('category') is-invalid @enderror"
                               value="{{ old('category', $business->category ?? '') }}">
                        @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-medium">Note</label>
                        <textarea name="note" rows="3"
                                  class="form-control @error('note') is-invalid @enderror"
                                  placeholder="Any additional notes...">{{ old('note', $business->note ?? '') }}</textarea>
                        @error('note')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
