{{-- Pharmacy specific product fields. $product is optional (edit form). --}}
@php $p = $product ?? null; @endphp
<div class="col-12"><div class="separator separator-dashed my-3"></div><h5 class="px-9">Pharmacy Details</h5></div>
@foreach ([
    ['generic_name', 'Generic Name', 'e.g. Paracetamol'],
    ['manufacturer', 'Manufacturer / Company', ''],
    ['dosage_form', 'Dosage Form', 'Tablet, Syrup, Injection...'],
    ['strength', 'Strength', 'e.g. 500 mg'],
    ['barcode', 'Barcode (manufacturer)', 'Scan barcode'],
    ['rack_location', 'Rack / Shelf Location', ''],
] as [$field, $label, $ph])
    <div class="col-12 col-md-6">
        <div class="card-body pt-0 pb-2">
            <div class="product fv-row fv-plugins-icon-container">
                <label class="form-label">{{ $label }}</label>
                <input type="text" name="{{ $field }}" class="form-control form-control-sm mb-2"
                    placeholder="{{ $ph }}" value="{{ old($field, $p->{$field} ?? '') }}">
            </div>
        </div>
    </div>
@endforeach
<div class="col-12 col-md-6">
    <div class="card-body pt-0 pb-2">
        <div class="product fv-row fv-plugins-icon-container">
            <label class="form-label">Expiry Alert (days before expiry)</label>
            <input type="number" min="0" name="expiry_alert_days" class="form-control form-control-sm mb-2"
                placeholder="default 90" value="{{ old('expiry_alert_days', $p->expiry_alert_days ?? '') }}">
        </div>
    </div>
</div>
<div class="col-12 col-md-3">
    <div class="card-body py-3">
        <label class="form-check form-switch form-check-custom form-check-solid">
            <input class="form-check-input w-30px h-20px" type="checkbox" value="1" name="is_prescription_required"
                {{ old('is_prescription_required', $p->is_prescription_required ?? 0) ? 'checked' : '' }} />
            <span class="form-check-label text-muted fs-6">Prescription required (Rx)</span>
        </label>
    </div>
</div>
<div class="col-12 col-md-3">
    <div class="card-body py-3">
        <label class="form-check form-switch form-check-custom form-check-solid">
            <input class="form-check-input w-30px h-20px" type="checkbox" value="1" name="is_controlled_drug"
                {{ old('is_controlled_drug', $p->is_controlled_drug ?? 0) ? 'checked' : '' }} />
            <span class="form-check-label text-muted fs-6">Controlled drug</span>
        </label>
    </div>
</div>
<div class="col-12 col-md-6">
    <div class="card-body pt-0 pb-2">
        <label class="form-label">Rack / Shelf</label>
        <select name="shelf_id" class="form-select form-select-sm mb-2">
            <option value="">-- None --</option>
            @foreach (\App\Models\Shelf::with('rack')->where('status', 1)->get() as $shelf)
                <option value="{{ $shelf->id }}" @selected(old('shelf_id', $p->shelf_id ?? null) == $shelf->id)>{{ $shelf->rack?->name }} / {{ $shelf->name }}</option>
            @endforeach
        </select>
    </div>
</div>
