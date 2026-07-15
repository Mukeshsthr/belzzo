@php
    $insights = $deliveryInsights ?? [];
    if (empty($insights) && !empty($shipmentAdminInfo['delivery_insights'])) {
        $insights = $shipmentAdminInfo['delivery_insights'];
    }
    $compact = $compact ?? false;
    $showDeliveryMeta = $showDeliveryMeta ?? false;
    $bannerType = $insights['banner_type'] ?? 'info';

    $bannerTitleNorm = strtolower(trim($insights['banner_title'] ?? ''));
    $filteredAlerts = collect($insights['alerts'] ?? [])->filter(function ($alert) use ($bannerTitleNorm) {
        $alertTitle = strtolower(trim($alert['title'] ?? ''));
        if ($alertTitle === '' || $bannerTitleNorm === '') {
            return true;
        }
        return $alertTitle !== $bannerTitleNorm
            && !str_contains($bannerTitleNorm, $alertTitle)
            && !str_contains($alertTitle, $bannerTitleNorm);
    })->values()->all();

    $hasHero = !empty($insights['banner_message']) || !empty($insights['banner_title']);
    $hasMeta = $showDeliveryMeta && (
        !empty($insights['current_status'])
        || !empty($insights['current_location'])
        || !empty($insights['display_date_formatted'])
        || !empty($insights['pickup_date_formatted'])
        || !empty($insights['last_updated_formatted'])
    );
@endphp

@include('partials.delivery-insights-styles')

@if ($hasHero || !empty($filteredAlerts) || $hasMeta)
    <div class="belzzo-di {{ $compact ? '' : 'belzzo-di--center' }}">
        @if ($hasHero)
            <div class="belzzo-di__hero belzzo-di__hero--{{ $bannerType }}">
                <div class="belzzo-di__icon">
                    <i class="fas {{ $insights['banner_icon'] ?? 'fa-truck' }}"></i>
                </div>
                <div class="belzzo-di__body">
                    <span class="belzzo-di__eyebrow">Delhivery · Live tracking</span>
                    @if (!empty($insights['banner_title']))
                        <h4 class="belzzo-di__title">{{ $insights['banner_title'] }}</h4>
                    @endif
                    @if (!empty($insights['banner_message']))
                        <p class="belzzo-di__message">{{ $insights['banner_message'] }}</p>
                    @endif
                    @if (!empty($insights['banner_sub_message']))
                        <p class="belzzo-di__sub">{{ $insights['banner_sub_message'] }}</p>
                    @endif
                </div>
                @if (!empty($insights['display_date_formatted']) && empty($insights['is_delivered']))
                    <div class="belzzo-di__edd">
                        <span class="belzzo-di__edd-label">Expected by</span>
                        <span class="belzzo-di__edd-date">{{ $insights['display_date_formatted'] }}</span>
                    </div>
                @endif
            </div>
        @endif

        @if (!empty($filteredAlerts))
            <div class="belzzo-di__alerts">
                @foreach ($filteredAlerts as $alert)
                    @php $aType = $alert['type'] ?? 'info'; @endphp
                    <div class="belzzo-di__alert belzzo-di__alert--{{ $aType }}">
                        <div class="belzzo-di__alert-icon">
                            <i class="fas {{ $alert['icon'] ?? 'fa-info-circle' }}"></i>
                        </div>
                        <div>
                            @if (!empty($alert['title']))
                                <p class="belzzo-di__alert-title">{{ $alert['title'] }}</p>
                            @endif
                            @if (!empty($alert['message']))
                                <p class="belzzo-di__alert-text">{{ $alert['message'] }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        @if ($hasMeta)
            <div class="belzzo-di__meta">
                <div class="belzzo-di__meta-grid">
                    @if (!empty($insights['current_status']))
                        <div>
                            <span class="belzzo-di__meta-item-label">Status</span>
                            <span class="belzzo-di__meta-item-value">{{ $insights['current_status'] }}</span>
                        </div>
                    @endif
                    @if (!empty($insights['current_location']))
                        <div>
                            <span class="belzzo-di__meta-item-label">Location</span>
                            <span class="belzzo-di__meta-item-value">{{ $insights['current_location'] }}</span>
                        </div>
                    @endif
                    @if (!empty($insights['display_date_formatted']) && empty($insights['is_delivered']))
                        <div>
                            <span class="belzzo-di__meta-item-label">Expected delivery</span>
                            <span class="belzzo-di__meta-item-value">
                                {{ $insights['display_date_formatted'] }}
                                @if (!empty($insights['is_delayed']))
                                    <span class="belzzo-di__badge">Delayed</span>
                                @endif
                            </span>
                        </div>
                    @endif
                    @if (!empty($insights['pickup_date_formatted']))
                        <div>
                            <span class="belzzo-di__meta-item-label">Pickup date</span>
                            <span class="belzzo-di__meta-item-value">{{ $insights['pickup_date_formatted'] }}</span>
                        </div>
                    @endif
                    @if (!empty($insights['transport_mode']))
                        <div>
                            <span class="belzzo-di__meta-item-label">Transport</span>
                            <span class="belzzo-di__meta-item-value">{{ $insights['transport_mode'] }}</span>
                        </div>
                    @endif
                    @if (!empty($insights['last_updated_formatted']))
                        <div>
                            <span class="belzzo-di__meta-item-label">Last updated</span>
                            <span class="belzzo-di__meta-item-value">{{ $insights['last_updated_formatted'] }}</span>
                        </div>
                    @endif
                    @if (!empty($insights['courier_instruction']) && empty($insights['is_out_for_delivery']))
                        <div style="grid-column: 1 / -1;">
                            <span class="belzzo-di__meta-item-label">Courier message</span>
                            <span class="belzzo-di__meta-item-value">{{ $insights['courier_instruction'] }}</span>
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </div>
@endif
