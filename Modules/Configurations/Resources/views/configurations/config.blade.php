<div class="card main-card mb-3">
    <div class="card-body">
        <h4 class="card-title">
            {{ __('configurations::lang.name') }}
        </h4>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label for="config_app_name">{{ __('configurations::lang.app-name') }}</label>

                    <span class="font-weight-bold" data-toggle="tooltip" data-placement="top"
                        title="{{ __('configurations::lang.title-company-name') }}">
                        <i class="fas fa-question-circle"></i>
                    </span>
                    <input type="text" name="config_app_name" class="form-control"
                        placeholder="{{ __('configurations::lang.enter-company-name') }}"
                        value="{{ getConfig('config_app_name') ?? old('config_app_name') }}">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label for="config_app_lang">{{ __('configurations::lang.app-lang') }}</label>
                    <span class="font-weight-bold" data-toggle="tooltip" data-placement="top"
                        title="{{ __('configurations::lang.title-application-language') }}">
                        <i class="fas fa-question-circle"></i>
                    </span>
                    <select class="form-control" name="config_app_lang">
                        <option disabled value="">{{ __('configurations::lang.application-language') }}</option>
                        <option value="{{ __('configurations::lang.en') }}"
                            {{getConfig('config_app_lang') == 'en' ? 'selected' : ''}}>
                            {{ __('configurations::lang.en') }}</option>
                        <option value="{{ __('configurations::lang.fr') }}"
                            {{getConfig('config_app_lang') == 'fr' ? 'selected' : ''}}>
                            {{ __('configurations::lang.fr') }}</option>
                    </select>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label for="config_app_timestamp">{{ __('configurations::lang.app-timestamp') }}</label>
                    <span class="font-weight-bold" data-toggle="tooltip" data-placement="top"
                        title="{{ __('configurations::lang.title-application-timestamp') }}">
                        <i class="fas fa-question-circle"></i>
                    </span>
                    <select class="form-control search-dropdown" name="config_app_timestamp">
                        <option disabled value="">{{ __('configurations::lang.application-timestamp') }}</option>
                        @foreach ($timezones as $ts)
                        <option value="{{$ts->name}}"
                            {{getConfig('config_app_timestamp') == $ts->name ? 'selected' : ''}}>{{$ts->name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label for="config_app_favicon_icon ">{{ __('configurations::lang.app-favicon-icon') }}</label>
                    <span class="font-weight-bold" data-toggle="tooltip" data-placement="top"
                        title="{{ __('configurations::lang.title-favicon-icon') }}">
                        &#63;
                    </span>
                    <input type="file" name="config_app_favicon_icon" class="form-control mb-3">
                </div>

                <div class="valid-feedback">
                    {{ __('global-lang.looks-good') }}
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group mt-3">
                    @if(getConfig('config_app_favicon_icon') != '')
                    <img src="{{getConfig('config_app_favicon_icon')}}" class="mt-4" height="50" width="50" />
                    @endif
                    @if ($errors->has('config_app_favicon_icon'))
                    <span class="text-danger">{{ $errors->first('config_app_favicon_icon') }}</span>
                    @endif
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label for="config_login_image ">{{ __('configurations::lang.app-login-image') }}</label>
                    <span class="font-weight-bold" data-toggle="tooltip" data-placement="top"
                        title="{{ __('configurations::lang.title-login-image') }}">
                        &#63;
                    </span>
                    <input type="file" name="config_login_image" class="form-control mb-3">
                </div>

                <div class="valid-feedback">
                    {{ __('global-lang.looks-good') }}
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group mt-3">
                    @if(getConfig('config_login_image') != '')
                    <img src="{{getConfig('config_login_image')}}" class="mt-4" height="50" width="50" />
                    @endif
                    @if ($errors->has('config_login_image'))
                    <span class="text-danger">{{ $errors->first('config_login_image') }}</span>
                    @endif
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label for="config_login_image ">Certificate Download Quality</label>
                    <span class="font-weight-bold" data-toggle="tooltip" data-placement="top"
                        title="Set Certificate Download Quality">
                        &#63;
                    </span>
                    <select class="form-control" name="config_certificate_quality">
                        <option {{(getConfig('config_certificate_quality') == '0.5') ? 'selected' : ''}} value="0.5">Low</option>
                        <option {{(getConfig('config_certificate_quality') == '0.7') ? 'selected' : ''}} value="0.7">Medium</option>
                        <option {{(getConfig('config_certificate_quality') == '1.0') ? 'selected' : ''}} value="1.0">High</option>
                    </select>
                </div>

                <div class="valid-feedback">
                    {{ __('global-lang.looks-good') }}
                </div>
            </div>
        </div>
    </div>
</div>
