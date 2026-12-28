@if (sizeof($metager->getResults()) > 0)
    <link rel="preload" as="image" href="{{ $metager->getResults()[0]->image->image_proxy }}">
@endif
<div class="image-container">
    <div class="images">
        @foreach ($metager->getResults() as $index => $result)
            @include('layouts.image_result', [
                'index' => $index,
                'result' => $result,
            ])
        @endforeach
    </div>
</div>

<div class="image-details">
    <form id="details"></form>
    @for ($i = sizeof($metager->getResults()) - 1; $i >= 0; $i--)
        @php
            $result = $metager->getResults()[$i];
        @endphp
        <input type="radio" name="result" id="result-checkbox-{{ $i }}" form="details">
        <div class="details @if ($i === 0) default @endif" id="result-{{ $i }}">
            <div class="image-container">
                <img srcset="{{ $result->image->image_proxy }}&thumbnail_width=300 300w, {{ $result->image->image_proxy }}&thumbnail_width=400 400w, {{ $result->image->image_proxy }}&thumbnail_width=500 500w, {{ $result->image->image_proxy }}&thumbnail_width=600 600w, {{ $result->image->image_proxy }}&thumbnail_width=700 700w, {{ $result->image->image_proxy }}&thumbnail_width=800 800w, {{ $result->image->image_proxy }}&thumbnail_width=900 900w, {{ $result->image->image_proxy }}&thumbnail_width=1000 1000w"
                    sizes="(min-width:782px) 33vw, 100vw" src="{{ $result->image->image_proxy }}"
                    data-thumbnail="{{ $result->image->thumbnail_proxy }}" alt="{{ $result->titel }}"
                    fetchpriority="high" loading="lazy">
            </div>
            <div class="details">
                <h3 class="title">{{ $result->titel }}</h3>
                <a class="link" @include('parts.result-href', ['target' => $result]) target="{{ $metager->getNewtab() }}"
                    @if ($metager->getNewtab() === '_blank') rel="noopener" @endif>{{ $result->anzeigeLink }}</a>
                <div class="actions">
                    @include('parts.result-proxy-link', ['result' => $result, 'label' => trans('result.image.proxy')])
                    <a href="{{ $result->image->image_proxy }}" target="_blank" rel="noopener"
                        class="result-image-download">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 4v11M7 10l5 5 5-5M5 20h14"/></svg>
                        <span>@lang('result.image.download')</span>
                    </a>
                    @if (sizeof($result->gefVon) === 1)
                        <a class="result-hoster" href="{{ $result->gefVonLink[0] }}"
                            target="{{ $metager->getNewtab() }}"
                            @if ($metager->getNewtab() === '_blank') rel="noopener" @endif
                            tabindex="-1">{{ trans('result.gefVon') . ' ' . $result->gefVon[0] }} </a>
                    @else
                        <details class="result-hoster" title="{{ implode(', ', $result->gefVon) }}"
                            class="result-hoster" tabindex="0">
                            <summary>
                                {{ trans('result.gefVon') . ' ' . sizeof($result->gefVon) . ' ' . trans('result.providers') }}
                            </summary>
                            <ul class="card">
                                @foreach ($result->gefVon as $index => $gefVon)
                                    <li><a class="result-hoster" href="{{ $result->gefVonLink[$index] }}"
                                            target="{{ $metager->getNewtab() }}" rel="noopener"
                                            tabindex="-1">{{ trans('result.gefVon') . ' ' . $result->gefVon[$index] }}
                                        </a></li>
                                @endforeach
                            </ul>
                        </details>
                    @endif
                </div>
                <div class="copyright">@lang('result.image.copyright')</div>
                <button form="details" type="reset" class="btn btn-default">@lang('result.image.close')</button>
            </div>
        </div>
    @endfor
</div>
@if(sizeof($metager->getUserDomainBlacklist()) > 0)
    <div class="alert alert-warning">
        @if(sizeof($metager->getUserDomainBlacklist()) <= 3)
            @lang('metaGer.formdata.domainBlacklist', ['domain' => implode(", ", $metager->getUserDomainBlacklist())])
        @else
            @lang('metaGer.formdata.domainBlacklistCount', ['count' => sizeof($metager->getUserDomainBlacklist())])
        @endif
    </div>
@endif
@if(sizeof($metager->getUserHostBlacklist()) > 0)
    <div class="alert alert-warning">
        @if(sizeof($metager->getUserHostBlacklist()) <= 3)
            @lang('metaGer.formdata.hostBlacklist', ['host' => implode(", ", $metager->getUserHostBlacklist())])
        @else
            @lang('metaGer.formdata.hostBlacklistCount', ['count' => sizeof($metager->getUserHostBlacklist())])
        @endif
    </div>
@endif
@include('parts.pager')