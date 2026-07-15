@extends('./include.layout')
@section('content')
    <script>
        Page_id = "Dashboard-Address";
    </script>

    @include('include.dashboard-theme')

    <div class="page-content belzzo-dash-shell">
        <div class="container belzzo-dash-container">
            <div class="belzzo-dash-hero">
                <div>
                    <span class="belzzo-dash-kicker">Places</span>
                    <h1 class="belzzo-dash-title">Saved <em>Addresses</em></h1>
                    {{-- <p class="belzzo-dash-subtitle">Your saved delivery places, styled with the same dashboard language as the screenshot.</p> --}}
                </div>

                <div class="belzzo-dash-panel belzzo-dash-metric">
                    <div class="belzzo-dash-eyebrow">Address Book</div>
                    <div class="belzzo-dash-big">{{ count($AddressData) }}</div>
                    <p class="belzzo-dash-subtitle mb-0">Delivery locations currently saved</p>
                </div>
            </div>

            <div class="belzzo-dash-grid">
                <aside>
                    @include('include.dashboard-profile')
                </aside>

                <section>
                    <div class="belzzo-dash-head">
                        <h2 class="belzzo-dash-section-title">Places</h2>
                        {{-- <span class="belzzo-dash-link">+ Add Destination</span> --}}
                    </div>

                    @if (!empty($AddressData) && count($AddressData) > 0)
                        <div class="belzzo-dash-address-grid">
                            @foreach ($AddressData as $index => $row)
                                <div class="belzzo-dash-address {{ $index === 0 ? 'primary' : '' }}">
                                    <div>
                                        <span
                                            class="type">{{ $row->address_type == 'SA' ? 'Shipping' : 'Billing' }}</span>
                                        @if ($index === 0)
                                            <span class="badge-note">Primary</span>
                                        @endif

                                        <ul>
                                            <li>{{ trim($row->first_name . ' ' . $row->last_name) }}</li>
                                            <li>{{ $row->street_address_1 }}</li>
                                            @if (!empty($row->street_address_2))
                                                <li>{{ $row->street_address_2 }}</li>
                                            @endif
                                            <li>{{ $row->city }}, {{ $row->state }} {{ $row->pincode }}</li>
                                            <li>{{ $row->country }}</li>
                                            <li>{{ $row->phone_no }}</li>
                                        </ul>
                                    </div>

                                    <div class="belzzo-dash-address-actions">
                                        @if ($row->address_type == 'SA')
                                            <a
                                                href="{{ config('app.url') }}dashboard/edit-shipping-address/{{ base64_encode($row->address_id) }}">Edit</a>
                                        @else
                                            <a
                                                href="{{ config('app.url') }}dashboard/edit-billing-address/{{ base64_encode($row->address_id) }}">Edit</a>
                                        @endif
                                        <a href="javascript:void(0);"
                                            onclick="DeleteAddress({{ $row->address_id }})">Remove</a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="belzzo-dash-card">Address Not Found</div>
                    @endif

                    <div class="belzzo-dash-card mt-4 text-center">
                        <h4 class="mb-3">Add New Shipping Or Billing Address</h4>
                        <div class="d-flex gap-3 justify-content-center flex-wrap">
                            <a href="{{ config('app.url') }}dashboard/add-shipping-address" class="belzzo-dash-btn">Add
                                Shipping Address</a>
                            <a href="{{ config('app.url') }}dashboard/add-billing-address" class="belzzo-dash-btn soft">Add
                                Billing Address</a>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>

    <script>
        function DeleteAddress(row_id) {
            let text = "Are you sure to delete address??";

            if (confirm(text) == true) {
                var data = {
                    'row_id': row_id,
                    'flag': 'D'
                };

                LoaderShow();

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    type: "POST",
                    url: base_url + 'billing-shipping-action',
                    data: data,
                    dataType: "json",
                    success: function(response) {
                        LoaderHide();
                        if (response.status == 1) {

                            showToast(response.message, 'success');

                            setTimeout(() => {
                                location.reload();
                            }, 400);
                        } else {
                           

                            showToast(response.message, 'error');
                        }
                    }
                });
                return false;
            }
        }
    </script>
@endsection
