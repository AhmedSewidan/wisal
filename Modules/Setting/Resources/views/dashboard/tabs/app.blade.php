<div class="tab-pane  show active" id="v-app" role="tabpanel" aria-labelledby="v-app-tab">
    <h6 class="card-title">{{ __('setting::dashboard.settings.form.tabs.app') }}</h6>
    <div class="col-md-10">
        {{-- @foreach (config('laravellocalization.supportedLocales') as $key => $val)
        <div class="form-group mb-2">
            <label class="col-md-3">
                {{ __('setting::dashboard.settings.form.app_name') }} - {{ $key }}
            </label>
            <div class="col-md-9">
                <input type="text" class="form-control" name="app_name[{{$key}}]"
                    value="{{ Setting::get('app_name.'.$key) }}" />
            </div>
        </div>
        @endforeach --}}
        <div class="form-group mb-2">
            <label class="col-md-9">
                {{ __('Requests amount in egypt') }}
            </label>
            <div class="col-md-9">
                <input type="number" class="form-control" name="requests[amount]" min="0"
                    value="{{ Setting::get('requests.amount') }}" />
            </div>
        </div>
        <div class="form-group mb-2">
            <label class="col-md-9">
                {{ __('Requests amount out egypt') }}
            </label>
            <div class="col-md-9">
                <input type="number" class="form-control" name="requests[amount_out_egypt]" min="0"
                    value="{{ Setting::get('requests.amount_out_egypt') }}" />
            </div>
        </div>
        <div class="form-group mb-2">
            <label class="col-md-9">
                {{ __('Requests amount with EG') }}
            </label>
            <div class="col-md-9">
                <input type="number" class="form-control" name="requests[amount_with_egyptian_pound]" min="0"
                    value="{{ Setting::get('requests.amount_with_egyptian_pound') }}" />
            </div>
        </div>
        <div class="form-group mb-2">
            <label class="col-md-9">
                {{ __('setting::dashboard.settings.form.contacts_whatsapp') }}
            </label>
            <div class="col-md-9">
                <input type="text" class="form-control" name="contact_us[whatsapp]"
                    value="{{ Setting::get('contact_us.whatsapp') }}" dir="ltr" />
            </div>
        </div>
        <div class="form-group mb-2">
            <label class="col-md-9">
                @lang('Instapay share link')
            </label>
            <div class="col-md-9">
                <input type="text" class="form-control" name="transactions[insta_share_link]"
                    value="{{ Setting::get('transactions.insta_share_link') }}"
                    placeholder="https://example.com" dir="ltr" />
            </div>
        </div>
        <div class="form-group mb-2">
            <label class="col-md-9">
                @lang('Vodafone share link')
            </label>
            <div class="col-md-9">
                <input type="text" class="form-control" name="transactions[voda_share_link]"
                    value="{{ Setting::get('transactions.voda_share_link') }}"
                    placeholder="https://example.com" dir="ltr" />
            </div>
        </div>
    </div>
    
</div>