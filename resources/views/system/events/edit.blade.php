@extends('layouts.system.master')
@section('title', 'Edit Event')

@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Edit Event</h4>
        </div>
    </div>

    <div class="card">
        @include('layouts.system.alert')
        <div class="card-body">
            <form action="{{ route('admin.events.update', $event->id) }}" method="POST">
                @csrf
                @method('POST')

                <h4 class="card-title">General Info</h4>
                <div class="row">
                    <div class="col-md-6 form-group">
                        <label>Name (EN)</label>
                        <input type="text" name="name_en" class="form-control" value="{{ $event->name_en }}" required>
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Name (AR)</label>
                        <input type="text" name="name_ar" class="form-control" value="{{ $event->name_ar }}" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 form-group">
                        <label>Description (EN)</label>
                        <textarea name="description_en" class="form-control">{{ $event->description_en }}</textarea>
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Description (AR)</label>
                        <textarea name="description_ar" class="form-control">{{ $event->description_ar }}</textarea>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 form-group">
                        <label>Location (EN)</label>
                        <input type="text" name="location_en" class="form-control" value="{{ $event->location_en }}">
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Location (AR)</label>
                        <input type="text" name="location_ar" class="form-control" value="{{ $event->location_ar }}">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3 form-group">
                        <label>Start Date</label>
                        <input type="datetime-local" name="start_date" class="form-control" value="{{ $event->start_date->format('Y-m-d\TH:i') }}" required>
                    </div>
                    <div class="col-md-3 form-group">
                        <label>End Date</label>
                        <input type="datetime-local" name="end_date" class="form-control" value="{{ $event->end_date->format('Y-m-d\TH:i') }}" required>
                    </div>
                    <div class="col-md-3 form-group">
                         <label>Purchase Type</label>
                         <select name="purchase_type" class="form-control">
                             <option value="self" {{ $event->purchase_type == 'self' ? 'selected' : '' }}>Self Only</option>
                             <option value="others" {{ $event->purchase_type == 'others' ? 'selected' : '' }}>Self & Others</option>
                         </select>
                    </div>
                    <div class="col-md-4 form-group">
                        <label>Phone Wallet Number</label>
                        <input type="text" name="phone_wallet_number" class="form-control" value="{{ $event->phone_wallet_number }}">
                    </div>
                    <div class="col-md-4 form-group">
                        <label>Refund Percent (%)</label>
                        <input type="number" min="0" max="100" name="refund_percent" class="form-control" value="{{ old('refund_percent', $event->refund_percent ?? 30) }}">
                    </div>
                    <div class="col-md-4 form-group">
                        <label>Refund Eligibility Period (last date)</label>
                        <input type="date" name="refund_eligibilty_period" class="form-control" value="{{ $event->refund_eligibilty_period ? $event->refund_eligibilty_period->format('Y-m-d') : '' }}">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <label><input type="checkbox" name="require_approval" {{ $event->require_approval ? 'checked' : '' }}> Require Admin Approval</label>
                    </div>
                    <div class="col-md-3">
                        <label><input type="checkbox" name="active_agencies_only" {{ $event->active_agencies_only ? 'checked' : '' }}> Active Agencies Only</label>
                    </div>
                </div>

                <hr>
                <h4 class="card-title">T-Shirt Configuration</h4>
                <div class="row">
                    <div class="col-md-3">
                        <label><input type="checkbox" name="has_tshirt" id="has_tshirt" {{ $event->has_tshirt ? 'checked' : '' }}> Has T-Shirt</label>
                    </div>
                    <div class="col-md-9" id="tshirt_sizes_div" style="{{ $event->has_tshirt ? '' : 'display:none;' }}">
                        <label>Sizes (comma separated, e.g. S,M,L,XL)</label>
                        <input type="text" name="tshirt_sizes" class="form-control" value="{{ is_array($event->tshirt_sizes) ? implode(',', $event->tshirt_sizes) : $event->tshirt_sizes }}">
                    </div>
                </div>

                <hr>
                <h4 class="card-title">Pricing Rates/Terms</h4>
                <div id="rates_container">
                    @foreach($event->rates as $index => $rate)
                    <div class="card border p-3 mb-2 rate-item">
                        <h5>Rate {{ $index + 1 }}
                            <input type="hidden" name="rates[{{ $index }}][id]" value="{{ $rate->id }}">
                            <button type="button" class="btn btn-danger btn-xs pull-right" onclick="this.parentElement.parentElement.remove()">x</button>
                        </h5>
                        <div class="row">
                            <div class="col-md-6"><label>Name (EN)</label><input type="text" name="rates[{{ $index }}][name_en]" class="form-control" value="{{ $rate->name_en }}" required></div>
                            <div class="col-md-6"><label>Name (AR)</label><input type="text" name="rates[{{ $index }}][name_ar]" class="form-control" value="{{ $rate->name_ar }}" required></div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-3"><label>Start</label><input type="datetime-local" name="rates[{{ $index }}][start_date]" class="form-control" value="{{ $rate->start_date->format('Y-m-d\TH:i') }}" required></div>
                            <div class="col-md-3"><label>End</label><input type="datetime-local" name="rates[{{ $index }}][end_date]" class="form-control" value="{{ $rate->end_date->format('Y-m-d\TH:i') }}" required></div>
                            <div class="col-md-3"><label>Price</label><input type="number" step="0.01" name="rates[{{ $index }}][price]" class="form-control" value="{{ $rate->price }}" required></div>
                            <div class="col-md-3 pt-4"><label><input type="checkbox" name="rates[{{ $index }}][allow_installments]" {{ $rate->allow_installments ? 'checked' : '' }} onchange="toggleInstallmentFields(this)"> Allow Installments</label></div>
                        </div>
                        <div class="row mt-2 installment-fields">
                            <div class="col-md-12 text-muted mb-2 installment-msg" style="{{ $rate->allow_installments ? 'display:none;' : 'display:block;' }}">Installments disabled. Enable to edit these fields.</div>
                            <div class="col-md-3"><label>First Payment Type</label>
                                <select name="rates[{{ $index }}][first_payment_type]" class="form-control installment-input" {{ $rate->allow_installments ? 'required' : 'disabled' }}>
                                    <option value="fixed" {{ $rate->first_payment_type == 'fixed' ? 'selected' : '' }}>Fixed Amount</option>
                                    <option value="percent" {{ $rate->first_payment_type == 'percent' ? 'selected' : '' }}>Percentage</option>
                                </select>
                            </div>
                            <div class="col-md-3"><label>First Payment Value</label><input type="number" step="0.01" name="rates[{{ $index }}][first_payment_value]" class="form-control installment-input" value="{{ $rate->first_payment_value }}" {{ $rate->allow_installments ? 'required' : 'disabled' }}></div>
                            <div class="col-md-3"><label>Remaining Deadline</label><input type="datetime-local" name="rates[{{ $index }}][remaining_deadline]" class="form-control installment-input" value="{{ $rate->remaining_deadline ? $rate->remaining_deadline->format('Y-m-d\TH:i') : '' }}" {{ $rate->allow_installments ? 'required' : 'disabled' }}></div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <button type="button" class="btn btn-warning btn-sm" onclick="addRate()">+ Add Rate</button>

                <hr>
                <h4 class="card-title">Registration Fields</h4>
                <div id="fields_container">
                     @foreach($event->fields as $index => $field)
                    <div class="card border p-3 mb-2 field-item">
                        <h5>Field {{ $index + 1 }}
                            <input type="hidden" name="fields[{{ $index }}][id]" value="{{ $field->id }}">
                            <button type="button" class="btn btn-danger btn-xs pull-right" onclick="this.parentElement.parentElement.remove()">x</button>
                        </h5>
                        <div class="row">
                            <div class="col-md-4"><label>Field Name (Internal)</label><input type="text" name="fields[{{ $index }}][field_name]" class="form-control" value="{{ $field->field_name }}" required></div>
                            <div class="col-md-4"><label>Label (EN)</label><input type="text" name="fields[{{ $index }}][label_en]" class="form-control" value="{{ $field->label_en }}" required></div>
                            <div class="col-md-4"><label>Label (AR)</label><input type="text" name="fields[{{ $index }}][label_ar]" class="form-control" value="{{ $field->label_ar }}" required></div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-3"><label>Type</label>
                                <select name="fields[{{ $index }}][type]" class="form-control" onchange="toggleOptions(this)">
                                    <option value="text" {{ $field->type == 'text' ? 'selected' : '' }}>Text</option>
                                    <option value="number" {{ $field->type == 'number' ? 'selected' : '' }}>Number</option>
                                    <option value="date" {{ $field->type == 'date' ? 'selected' : '' }}>Date</option>
                                    <option value="select" {{ $field->type == 'select' ? 'selected' : '' }}>Select (Dropdown)</option>
                                </select>
                            </div>
                            <div class="col-md-3 pt-4"><label><input type="checkbox" name="fields[{{ $index }}][is_required]" {{ $field->is_required ? 'checked' : '' }}> Required</label></div>
                            <div class="col-md-6 options-container" style="{{ $field->type == 'select' ? '' : 'display:none;' }}"><label>Options (comma separated, e.g. Yes,No)</label><input type="text" name="fields[{{ $index }}][options]" class="form-control" value="{{ is_array($field->options) ? implode(',', $field->options) : $field->options }}"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <button type="button" class="btn btn-warning btn-sm" onclick="addField()">+ Add Field</button>

                <div class="form-group mt-4">
                    <button type="submit" class="btn btn-primary">Update Event</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('has_tshirt').addEventListener('change', function() {
            document.getElementById('tshirt_sizes_div').style.display = this.checked ? 'block' : 'none';
        });

        function toggleOptions(select) {
            const row = select.closest('.row');
            const optionsDiv = row.querySelector('.options-container');
            if (select.value === 'select') {
                optionsDiv.style.display = 'block';
            } else {
                optionsDiv.style.display = 'none';
            }
        }

        let rateIndex = {{ $event->rates->count() }};
        function addRate() {
            const html = `
                <div class="card border p-3 mb-2 rate-item">
                    <h5>Rate ${rateIndex + 1} <button type="button" class="btn btn-danger btn-xs pull-right" onclick="this.parentElement.parentElement.remove()">x</button></h5>
                    <div class="row">
                        <div class="col-md-6"><label>Name (EN)</label><input type="text" name="rates[${rateIndex}][name_en]" class="form-control" required></div>
                        <div class="col-md-6"><label>Name (AR)</label><input type="text" name="rates[${rateIndex}][name_ar]" class="form-control" required></div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-3"><label>Start</label><input type="datetime-local" name="rates[${rateIndex}][start_date]" class="form-control" required></div>
                        <div class="col-md-3"><label>End</label><input type="datetime-local" name="rates[${rateIndex}][end_date]" class="form-control" required></div>
                        <div class="col-md-3"><label>Price</label><input type="number" step="0.01" name="rates[${rateIndex}][price]" class="form-control" required></div>
                        <div class="col-md-3 pt-4"><label><input type="checkbox" name="rates[${rateIndex}][allow_installments]" onchange="toggleInstallmentFields(this)"> Allow Installments</label></div>
                    </div>
                    <div class="row mt-2 installment-fields">
                        <div class="col-md-12 text-muted mb-2 installment-msg" style="display:block;">Installments disabled. Enable to edit these fields.</div>
                        <div class="col-md-3"><label>First Payment Type</label>
                            <select name="rates[${rateIndex}][first_payment_type]" class="form-control installment-input" disabled>
                                <option value="fixed">Fixed Amount</option>
                                <option value="percent">Percentage</option>
                            </select>
                        </div>
                        <div class="col-md-3"><label>First Payment Value</label><input type="number" step="0.01" name="rates[${rateIndex}][first_payment_value]" class="form-control installment-input" disabled></div>
                        <div class="col-md-3"><label>Remaining Deadline</label><input type="datetime-local" name="rates[${rateIndex}][remaining_deadline]" class="form-control installment-input" disabled></div>
                    </div>
                </div>
            `;
            document.getElementById('rates_container').insertAdjacentHTML('beforeend', html);
            rateIndex++;
        }

        function toggleInstallmentFields(checkbox) {
            const container = checkbox.closest('.rate-item').querySelector('.installment-fields');
            const inputs = container.querySelectorAll('.installment-input');
            const msg = container.querySelector('.installment-msg');

            if (checkbox.checked) {
                inputs.forEach(input => {
                    input.disabled = false;
                    input.required = true;
                });
                msg.style.display = 'none';
            } else {
                inputs.forEach(input => {
                    input.disabled = true;
                    input.required = false;
                    input.value = ''; // Clear value
                });
                msg.style.display = 'block';
            }
        }

        let fieldIndex = {{ $event->fields->count() }};
        function addField() {
            const html = `
                <div class="card border p-3 mb-2 field-item">
                    <h5>Field ${fieldIndex + 1} <button type="button" class="btn btn-danger btn-xs pull-right" onclick="this.parentElement.parentElement.remove()">x</button></h5>
                    <div class="row">
                        <div class="col-md-4"><label>Field Name (Internal)</label><input type="text" name="fields[${fieldIndex}][field_name]" class="form-control" required></div>
                        <div class="col-md-4"><label>Label (EN)</label><input type="text" name="fields[${fieldIndex}][label_en]" class="form-control" required></div>
                        <div class="col-md-4"><label>Label (AR)</label><input type="text" name="fields[${fieldIndex}][label_ar]" class="form-control" required></div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-3"><label>Type</label>
                            <select name="fields[${fieldIndex}][type]" class="form-control" onchange="toggleOptions(this)">
                                <option value="text">Text</option>
                                <option value="number">Number</option>
                                <option value="date">Date</option>
                                <option value="select">Select (Dropdown)</option>
                            </select>
                        </div>
                        <div class="col-md-3 pt-4"><label><input type="checkbox" name="fields[${fieldIndex}][is_required]"> Required</label></div>
                        <div class="col-md-6 options-container" style="display:none;"><label>Options (comma separated, e.g. Yes,No)</label><input type="text" name="fields[${fieldIndex}][options]" class="form-control"></div>
                    </div>
                </div>
            `;
            document.getElementById('fields_container').insertAdjacentHTML('beforeend', html);
            fieldIndex++;
        }
    </script>
@endsection
