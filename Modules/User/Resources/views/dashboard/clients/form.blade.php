@inject("countries","Modules\Area\Entities\Country")
@push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css" />
    <style>
        .image-container img {
            transition: transform 0.3s ease;
            cursor: pointer;
        }

        .image-container:hover img {
            transform: scale(1.05);
            z-index: 10;
        }

        .image-container {
            overflow: hidden;
            border-radius: 6px;
        }
    </style>
@endpush

@if ($model)
    <div class="row text-center mb-4">
        <div class="col-12 image-container" style="display:flex;justify-content: center;">
            <a href="{{ $model?->getFirstMedia('images')?->getUrl() ?? asset('/admin/assets/img/no-profile.jpg') }}" data-lightbox="invoice-image-{{ $model->id }}"
                data-title="{{ $model?->getFirstMedia('images')?->name ?? 'Client' }}">
                <img src="{{ $model?->getFirstMedia('images')?->getUrl() 
                    ?? asset('/admin/assets/img/no-profile.jpg') }}" class="img-thumbnail lozad"
                    style="width:130px;height: 130px;border-radius: 50%;">
            </a>
        </div>
    </div>
@endif

{!! field()->text('name', __('user::dashboard.users.create.form.name')) !!}
<br>
<div class="row">
    <div class="col-lg-6">

        {!! field()->text('email', __('user::dashboard.users.create.form.email')) !!}
    </div>
    <div class="col-lg-6">
        <div class="form-group row">
            <label class="col-md-12">
                {{ __('user::dashboard.clients.form.mobile') }}
            </label>
            <div class="col-md-12">
                <div class="form-group" dir="ltr">
                    <input type="text" onkeyup="refreshMobile()" value="{{ $model->phone }}" name="mobile"
                        id="mobile" data-name="mobile" class="form-control"
                        placeholder="{{ __('user::dashboard.clients.form.mobile') }}">
                    <input type="hidden" name="mobile_country" id="mobile_country"
                        value="{{ $model->phone_code ?? 20 }}">
                    <span class="help-block"></span>
                </div>
                <input type="hidden" id="phone" name="phone" value="{{ $model->phone }}" class="form-control"
                    data-name="phone">
                <input type="hidden" id="phone_code" name="phone_code" value="{{ $model->phone_code }}"
                    class="form-control" data-name="phone">
                <div class="help-block"></div>
            </div>
        </div>
    </div>
</div>
<br>
<hr>
<div class="row">
    <div class="col-lg-6">
        {!! field("search")->number(
            'length', 
            __('Length'), 
            $model?->profile?->length ?? null, 
            [
                'step' => '0.01',
                'min' => 0
            ]) !!}
    </div>
    <div class="col-lg-6">
        {!! field("search")->number(
            'age', 
            __('Age'), 
            $model?->profile?->age ?? null, 
            [
                'min' => 0
            ]) !!}
    </div>
</div>
<div class="row">
    @php
        $countryId = $model?->profile?->country?->id ?? null;
        $stateId = $model?->profile?->state?->id ?? null;
    @endphp
    <div class="col-lg-6">
        {!! field()->select(
            'country_id',
            __('Country'),
            $countries->pluck('title','id')->toArray(),
            $countryId
        ) !!}
    </div>
    <div class="col-lg-6">
        {!! field()->select(
            'state_id',
            __('State'),
            []
        ) !!}
    </div>
</div>
<div class="row">
    <div class="col-lg-6 mt-2">
        {!! field("search")->number(
            'national_id', 
            __('National id'), 
            $model?->profile?->national_id ?? null, 
            ['dir' => 'ltr']
            ) !!}
    </div>
    <div class="col-lg-6 mt-2">
        <label>{{ __('Gender') }}</label>
        <div style="margin-top: 10px; padding-right: 20px;">
            <label for="male">{{ __('Male') }}</label>
            <input type="radio" name="gender" value="male" id="male"
                 {{ $model?->profile?->gender === 'male' ? 'checked' : '' }}>
    
            <label for="female">{{ __('Female') }}</label>
            <input type="radio" name="gender" value="female" id="female" 
                {{ $model?->profile?->gender === 'female' ? 'checked' : '' }}>
    
        </div>
    </div>
</div>
<br>
<hr>
<div class="row">
    <div class="col-lg-6">
        {!! field()->password('password', __('user::dashboard.users.create.form.password')), null !!}
    </div>
    <div class="col-lg-6">
        {!! field()->password('password_confirmation', __('user::dashboard.users.create.form.confirm_password')), null !!}
    </div>
</div>
<br>
<hr>
<x-status-input :name="'status'" :title="__('Status')" 
:checked="$model && $model->status == 1 ? 'checked' : (!$model ? 'checked' : '')" />



@if ($model && $model->trashed())
    <x-status-input :name="'trash_restore'" :title="__('page::dashboard.pages.form.restore')" />
@endif

@push('plugin-styles')
    <link rel="stylesheet" href="/packages/intlTelInput/css/intlTelInput.css" />
    <style>
        .iti-arrow {
            display: none;
        }
    </style>
@endpush

@push('script_plugins')
    <script src="/packages/intlTelInput/js/intlTelInput.js"></script>
@endpush

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>

    <script>
        if ($("#mobile").length) {
            var input = document.querySelector("#mobile");
            iti = window.intlTelInput(input, {
                utilsScript: "/packages/intlTelInput/js/utils.js",
                hiddenInput: "mobile",
                autoHideDialCode: true,
                separateDialCode: true,
                initialCountry: "{{ Modules\Area\Entities\Country::whereNotNull('phone_code')->where('phone_code', $model?->phone_code)->first()?->iso2 ?? 'SA' }}",
            });

            input.addEventListener("countrychange", function() {
                $('#mobile_country').val(iti.getSelectedCountryData().dialCode);
                refreshMobile();
            });

            function refreshMobile() {

                $('#phone').val(iti.getNumber(intlTelInputUtils.numberFormat.E164));
                $('#phone_code').val(iti.getSelectedCountryData().dialCode);
            }
        }
    </script>
    <script>

        // Get the select elements
        const countrySelect = $('#country_id');
        const stateSelect = $('#state_id');
        const modelCountryId = @json($countryId);
        const modelStateId = @json($stateId);
        
        // Store initial selected values
        const initialCountryId = countrySelect.val();
        const initialStateId = stateSelect.val();
        
            
        countrySelect.on('change', function() {
            const selectedCountryId = $(this).val();
            setStates(selectedCountryId);
        });
        
        if (initialCountryId && !initialStateId) {
            countrySelect.trigger('change');
        }

        $(document).ready(function() {
            setStates(modelCountryId, modelStateId);
        });

        function setStates(countryId, selectedStateId = null) {
                
                if (countryId) {
                    // Show loading state
                    stateSelect.html('<option value="">{{ __("Loading...") }}</option>');
                    
                    var url = '{{ route("dashboard.states-by-country-id", ":countryId") }}';
                    url = url.replace(':countryId', countryId);
                    
                    // Fetch states for selected country
                    $.ajax({
                        url: url,
                        type: "GET",
                        dataType: "json",
                        success: function(response) {
                            var data = response.data;
                            
                            // Reset states dropdown
                            stateSelect.empty();
                            stateSelect.html('<option value="">{{ __("Loading...") }}</option>');
                            
                            // Add states to dropdown
                            var states = ``;
                            $.each(data, function(key, state) {
                                states += `<option value="${state.id}" ${selectedStateId && selectedStateId == state.id ? 'selected' : ''}>
                                                ${state.title}
                                            </option>`;

                            });
                            
                            stateSelect.html(states);
                        },
                        error: function(xhr, status, error) {
                            console.error("Error loading states:", error);
                            stateSelect.html('<option value="">{{ __("Error loading states") }}</option>');
                        }
                    });
                } else {
                    // If no country selected, empty the states dropdown
                    stateSelect.html('<option value="">{{ __("Select State") }}</option>');
                }
        }
    </script>
@endpush
