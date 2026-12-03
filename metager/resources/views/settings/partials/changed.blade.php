{{--
    Marks a setting the visitor changed. MetaGer::getSavedSettingCount() counts
    the same things for the badge on the result page's settings button.
    Expects: $item (what changed, for data-changed)
--}}
<span class="tab-dot changed-dot" data-changed="{{ $item }}" aria-hidden="true"></span><span class="visually-hidden">@lang('settings.changed.marker')</span>
