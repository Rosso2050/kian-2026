@extends('layouts.system.master')
@section('title', 'Create Event')

@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Create Event</h4>
        </div>
    </div>

    <div class="card">
        @include('layouts.system.alert')
        <div class="card-body">
            <form action="{{ route('admin.events.store') }}" method="POST">
                @csrf

                <h4 class="card-title">General Info</h4>
                <div class="row">
                    <div class="col-md-6 form-group">
                        <label>Name (EN)</label>
                        <input type="text" name="name_en" class="form-control" required>
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Name (AR)</label>
                        <input type="text" name="name_ar" class="form-control" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 form-group">
                        <label>Description (EN)</label>
                        <textarea name="description_en" class="form-control"></textarea>
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Description (AR)</label>
                        <textarea name="description_ar" class="form-control"></textarea>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 form-group">
                        <label>Location (EN)</label>
                        <input type="text" name="location_en" class="form-control">
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Location (AR)</label>
                        <input type="text" name="location_ar" class="form-control">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3 form-group">
                        <label>Start Date</label>
                        <input type="datetime-local" name="start_date" class="form-control" required>
                    </div>
                    <div class="col-md-3 form-group">
                        <label>End Date</label>
                        <input type="datetime-local" name="end_date" class="form-control" required>
                    </div>
                    <div class="col-md-3 form-group">
                         <label>Purchase Type</label>
                         <select name="purchase_type" class="form-control">
                             <option value="self">Self Only</option>
                             <option value="others">Self & Others</option>
                         </select>
                    </div>
                    <div class="col-md-4 form-group">
                        <label>Phone Wallet Number</label>
                        <input type="text" name="phone_wallet_number" class="form-control">
                    </div>
                    <div class="col-md-4 form-group">
                        <label>Refund Percent (%)</label>
                        <input type="number" min="0" max="100" name="refund_percent" class="form-control" value="30">
                    </div>
                    <div class="col-md-4 form-group">
                        <label>Refund Eligibility Period (last date)</label>
                        <input type="date" name="refund_eligibilty_period" class="form-control">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <label><input type="checkbox" name="require_approval"> Require Admin Approval</label>
                    </div>
                    <div class="col-md-3">
                        <label><input type="checkbox" name="active_agencies_only"> Active Agencies Only</label>
                    </div>
                </div>

                <hr>
                <h4 class="card-title">T-Shirt Configuration</h4>
                <div class="row">
                    <div class="col-md-3">
                        <label><input type="checkbox" name="has_tshirt" id="has_tshirt"> Has T-Shirt</label>
                    </div>
                    <div class="col-md-9" id="tshirt_sizes_div" style="display:none;">
                        <label>Sizes (comma separated, e.g. S,M,L,XL)</label>
                        <input type="text" name="tshirt_sizes" class="form-control">
                    </div>
                </div>

                <hr>
                <h4 class="card-title">Pricing Rates/Terms</h4>
                <div id="rates_container">
                    <!-- Dynamic Rates -->
                </div>
                <button type="button" class="btn btn-warning btn-sm" onclick="addRate()">+ Add Rate</button>

                <hr>
                <h4 class="card-title">Registration Fields</h4>
                <div id="fields_container">
                    <!-- Dynamic Fields -->
                </div>
                <button type="button" class="btn btn-warning btn-sm" onclick="addField()">+ Add Field</button>

                <div class="form-group mt-4">
                    <button type="submit" class="btn btn-primary">Save Event</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('has_tshirt').addEventListener('change', function() {
            document.getElementById('tshirt_sizes_div').style.display = this.checked ? 'block' : 'none';
        });

        let rateIndex = 0;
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
                    input.required = true; // Make required when enabled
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

        function toggleOptions(select) {
            const row = select.closest('.row');
            const optionsDiv = row.querySelector('.options-container');
            if (select.value === 'select') {
                optionsDiv.style.display = 'block';
            } else {
                optionsDiv.style.display = 'none';
            }
        }

        let fieldIndex = 0;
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
