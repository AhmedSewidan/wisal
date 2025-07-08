<div class="tab-pane fade show active" id="v-general" role="tabpanel"
     aria-labelledby="v-general-tab">
    <h6 class="card-title">{{ __('setting::dashboard.settings.form.tabs.general') }}</h6>
    <div class="col-md-10">
        <div class="form-group row">
            <label class="col-sm-3">
              {{ __('setting::dashboard.settings.form.locales') }}
            </label>
            <div class="col-sm-9">
                <select name="locales[]" id="locales" class="form-control select2" multiple="multiple">
                    @foreach (config('core.available-locales') as $key => $language)
                    <option value="{{ $key }}"
                    @if (in_array($key,array_keys(config('laravellocalization.supportedLocales'))))
                    selected
                    @endif>
                        {{ $language['native'] }}
                    </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-3">
                {{ __('setting::dashboard.settings.form.rtl_locales') }}
            </label>
            <div class="col-md-9">
                <select name="rtl_locales[]" id="rtl_locales" class="form-control select2" multiple="multiple">
                    @foreach (config('core.available-locales') as $key => $language)
                    <option value="{{ $key }}"
                    @if (in_array($key,config('rtl_locales')))
                    selected
                    @endif>
                        {{ $language['native'] }}
                    </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-3">
                {{ __('setting::dashboard.settings.form.default_language') }}
            </label>
            <div class="col-md-9">
                <select name="default_locale" id="default_locale" class="form-control select2">
                    @foreach (config('core.available-locales') as $key => $language)
                    <option value="{{ $key }}"
                    @if (config('default_locale') == $key)
                    selected
                    @endif>
                        {{ $language['native'] }}
                    </option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- <div class="form-group">
            <label class="col-md-3">
                عدد مرات المشاهده
            </label>
            <div class="col-md-9">
                <input type="text" class="form-control" name="lesson[can_show_count]"
                       value="{{ setting('lesson','can_show_count') }}" />
            </div>
        </div> --}}
    </div>
</div>
