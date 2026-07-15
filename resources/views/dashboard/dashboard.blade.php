@extends('./include.layout')

@section('content')
    <script>
        Page_id = "Dashboard-Home";
    </script>

    @php
        use App\Models\tbl_shipping_billing_address;
        use App\Models\tbl_user;
        use Illuminate\Support\Facades\Session;

        $user_id = Session::get('website_user_id');
        $userData = tbl_user::where('user_id', $user_id)->first();
        $addressBook = tbl_shipping_billing_address::where('user_id', $user_id)->latest()->take(2)->get();

        $primaryAddress = $addressBook->first();
        $secondaryAddress = $addressBook->skip(1)->first();

        $formatAddress = function ($address) {
            if (!$address) {
                return collect();
            }

            return collect([
                $address->street_address_1,
                $address->street_address_2,
                trim(($address->city ?? '') . (($address->state ?? '') ? ', ' . $address->state : '') . (($address->pincode ?? '') ? ' ' . $address->pincode : '')),
                $address->country,
            ])->filter(fn ($line) => filled($line));
        };

        $initial = strtoupper(substr($userData->name ?? 'U', 0, 1));
    @endphp

    <style>
        .belzzo-dashboard-shell {
            background:
                radial-gradient(circle at top left, rgba(255, 179, 203, 0.2), transparent 34%),
                radial-gradient(circle at right 15%, rgba(255, 244, 248, 0.96), transparent 26%),
                linear-gradient(180deg, #fffdf9 0%, #fffefb 100%);
            padding: 42px 0 90px;
        }

        .belzzo-dashboard {
            max-width: 1380px;
            margin: 0 auto;
        }

        .belzzo-dashboard *,
        .belzzo-dashboard *::before,
        .belzzo-dashboard *::after {
            box-sizing: border-box;
        }

        .belzzo-dashboard .capsule {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 9px 16px;
            border-radius: 999px;
            background: #e8f6f1;
            color: #44617c;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.18em;
            text-transform: uppercase;
        }

        .belzzo-dashboard .capsule::before {
            content: "";
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #39c89b;
            box-shadow: 0 0 0 6px rgba(57, 200, 155, 0.09);
        }

        .dashboard-hero {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 30px;
            align-items: start;
            margin-bottom: 56px;
        }

        .hero-copy {
            padding: 28px 12px 28px 0;
        }

        .hero-title {
            margin: 28px 0 10px;
            line-height: 0.92;
            display: flex;
            align-items: baseline;
            flex-wrap: wrap;
            gap: 18px;
        }

        .hero-title .hello {
            display: inline-block;
            font-size: clamp(54px, 8vw, 132px);
            font-weight: 800;
            color: #17213a;
            letter-spacing: -0.06em;
        }

        .hero-title .name {
            display: inline-block;
            font-size: clamp(60px, 9vw, 100px);
            font-weight: 800;
            font-style: italic;
            color: #e25396;
            letter-spacing: -0.075em;
        }

        .hero-email {
            color: #8ea0bf;
            font-size: 18px;
            margin-bottom: 26px;
        }

        .hero-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
        }

        .hero-history {
            padding-top: 38px;
        }

        .hero-history .orders-stack {
            gap: 16px;
        }

        .hero-history .order-card {
            grid-template-columns: 86px minmax(0, 1fr) auto;
            padding: 20px 22px;
        }

        .hero-history .order-thumb {
            width: 86px;
            height: 86px;
            border-radius: 24px;
        }

        .hero-history .order-thumb img {
            width: 62px;
            height: 62px;
        }

        .hero-history .order-info {
            gap: 14px;
        }

        .hero-history .order-info strong,
        .hero-history .order-info span {
            font-size: 15px;
        }

        .hero-history .order-action {
            min-width: 110px;
            padding: 14px 20px;
        }

        .stat-pill {
            min-width: 154px;
            padding: 18px 20px;
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.72);
            border: 1px solid rgba(223, 228, 239, 0.92);
            box-shadow: 0 20px 40px rgba(25, 41, 74, 0.06);
        }

        .stat-pill .label {
            display: block;
            color: #94a2bb;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .stat-pill .value {
            color: #17213a;
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -0.04em;
        }

        .setting-card,
        .order-card,
        .place-card {
            border-radius: 36px;
            background: rgba(255, 255, 255, 0.86);
            border: 1px solid rgba(233, 237, 244, 0.95);
            box-shadow: 0 18px 42px rgba(19, 31, 58, 0.06);
        }

        .section-kicker {
            color: #a6b2cb;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.2em;
            text-transform: uppercase;
        }

        .subtle-note {
            color: #93a3bf;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.17em;
            text-transform: uppercase;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.65fr) minmax(300px, 0.75fr);
            gap: 34px 28px;
        }

        .section-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 22px;
        }

        .section-head h2 {
            display: flex;
            align-items: center;
            gap: 18px;
            margin: 0;
            color: #17305b;
            font-size: clamp(32px, 2.6vw, 44px);
            font-weight: 800;
            letter-spacing: -0.05em;
        }

        .section-head h2::after {
            content: "";
            width: 44px;
            height: 1px;
            background: #dbe3f1;
        }

        .section-link {
            color: #eb5b99;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.2em;
            text-transform: uppercase;
        }

        .orders-stack {
            display: grid;
            gap: 18px;
        }

        .order-card {
            /* display: grid; */
            grid-template-columns: 110px minmax(0, 1fr) auto;
            gap: 24px;
            align-items: center;
            padding: 24px 28px;
        }

        .order-thumb {
            width: 110px;
            height: 110px;
            border-radius: 30px;
            background: radial-gradient(circle at top, rgba(255, 255, 255, 0.95), rgba(237, 239, 244, 0.9));
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.85);
            display: grid;
            place-items: center;
            overflow: hidden;
        }

        .order-thumb img {
            width: 80px;
            height: 80px;
            object-fit: contain;
        }

        .order-info {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
        }

        .order-info .eyebrow {
            display: block;
            margin-bottom: 8px;
            color: #a5b2c9;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.18em;
            text-transform: uppercase;
        }

        .order-info strong,
        .order-info span {
            color: #17213a;
            font-size: 17px;
            font-weight: 700;
            line-height: 1.45;
        }

        .order-info .status-live {
            color: #1eb980;
        }

        .order-info .status-cancelled {
            color: #d95b81;
        }

        .order-info .status-neutral {
            color: #8ea0bf;
        }

        .order-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 124px;
            padding: 16px 26px;
            border-radius: 999px;
            background: #18233d;
            color: #fff;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.18em;
            text-transform: uppercase;
        }

        .empty-orders {
            padding: 34px 30px;
            color: #7f91af;
            font-size: 16px;
        }

        .side-stack {
            display: grid;
            gap: 24px;
        }

        .setting-card {
            padding: 30px 30px 24px;
        }

        .setting-list {
            list-style: none;
            margin: 22px 0 0;
            padding: 0;
            display: grid;
            gap: 14px;
        }

        .setting-list a,
        .setting-list button {
            width: 100%;
            border: 0;
            background: transparent;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 0;
            color: #43546f;
            font-size: 17px;
            font-weight: 700;
            border-bottom: 1px solid #edf1f6;
            text-align: left;
        }

        .setting-list li:last-child a {
            border-bottom: 0;
        }

        .signout-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            margin-top: 16px;
            padding: 17px 22px;
            border-radius: 999px;
            background: #ffedf5;
            color: #eb5b99;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.24em;
            text-transform: uppercase;
        }

        .places-wrap {
            margin-top: 24px;
        }

        .places-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
        }

        .place-card {
            position: relative;
            min-height: 290px;
            padding: 28px 38px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .place-card.primary {
            background: #18233d;
            color: #fff;
            border-color: #18233d;
            overflow: hidden;
        }

        .place-card.primary::before {
            content: "";
            position: absolute;
            left: -28px;
            bottom: -42px;
            width: 146px;
            height: 146px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.06);
        }

        .place-card.secondary {
            border-style: dashed;
            border-width: 2px;
            background: rgba(255, 255, 255, 0.55);
        }

        .place-type {
            color: #92a1bc;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.22em;
            text-transform: uppercase;
        }

        .place-card.primary .place-type {
            color: rgba(255, 255, 255, 0.52);
        }

        .place-badge {
            position: absolute;
            top: 26px;
            right: 26px;
            padding: 8px 14px;
            border-radius: 999px;
            background: rgba(235, 91, 153, 0.16);
            color: #ff6faa;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.2em;
            text-transform: uppercase;
        }

        .place-lines {
            margin: 22px 0 26px;
        }

        .place-lines span {
            display: block;
            color: inherit;
            font-size: 17px;
            font-weight: 600;
            line-height: 1.6;
        }

        .place-actions {
            display: flex;
            gap: 28px;
        }

        .place-actions a {
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.18em;
            text-transform: uppercase;
        }

        .place-card.primary .place-actions a:first-child {
            color: #ff6faa;
            box-shadow: inset 0 -2px 0 #ff6faa;
        }

        .place-card.primary .place-actions a:last-child {
            color: rgba(255, 255, 255, 0.45);
        }

        .place-card.secondary .place-actions a:first-child {
            color: #17305b;
            box-shadow: inset 0 -2px 0 #17305b;
        }

        .place-card.secondary .place-actions a:last-child {
            color: #c3cad6;
        }

        .dashboard-footer-space {
            height: 10px;
        }

        @media (max-width: 1199px) {
            .dashboard-hero,
            .dashboard-grid {
                grid-template-columns: 1fr;
            }

            .hero-copy {
                padding-right: 0;
            }
        }

        @media (max-width: 991px) {
            .belzzo-dashboard-shell {
                padding-top: 24px;
            }

            .order-card {
                grid-template-columns: 1fr;
            }

            .order-thumb {
                width: 92px;
                height: 92px;
            }

            .order-info {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }

            .places-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            /* Tighten the hero title on phones */
            .hero-title .hello {
                font-size: clamp(40px, 10vw, 80px);
            }

            .hero-title .name {
                font-size: clamp(44px, 11vw, 80px);
            }

            .hero-email {
                font-size: 15px;
            }
        }

        @media (max-width: 640px) {
            .section-head h2{
font-size:24px;
            }
            
            .setting-card,
            .place-card,
            .order-card {
                border-radius: 22px;
            }

            .setting-card,
            .place-card {
                padding-left: 20px;
                padding-right: 20px;
            }

            /* ── Stat pills — compact 3-column row ── */
            .hero-meta {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 10px;
            }

            .stat-pill {
                min-width: 0;
                padding: 14px 10px;
                border-radius: 18px;
                text-align: center;
                display: flex;
                flex-direction: column;
                align-items: center;
            }

            .stat-pill .label {
                font-size: 9px;
                letter-spacing: 0.1em;
                margin-bottom: 4px;
            }

            .stat-pill .value {
                font-size: 22px;
                letter-spacing: -0.03em;
            }

            /* ── Order card (in hero history) — thumb + info row, button below ── */
            .hero-history .order-card {
                /* display: grid; */
                grid-template-columns: 66px 1fr;
                grid-template-areas:
                    "thumb info"
                    "btn   btn";
                gap: 12px 14px;
                padding: 14px 16px;
                align-items: start;
            }

            .hero-history .order-thumb {
                grid-area: thumb;
                width: 66px;
                height: 66px;
                border-radius: 16px;
            }

            .hero-history .order-thumb img {
                width: 48px;
                height: 48px;
            }

            .hero-history .order-info {
                grid-area: info;
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 8px 6px;
                align-content: start;
            }

            .hero-history .order-info .eyebrow {
                font-size: 9px;
                letter-spacing: 0.1em;
                margin-bottom: 2px;
            }

            .hero-history .order-info strong,
            .hero-history .order-info span {
                font-size: 12px;
                line-height: 1.3;
            }

            .hero-history .order-action {
                grid-area: btn;
                width: 100%;
                min-width: unset;
                border-radius: 12px;
                padding: 12px 10px;
                font-size: 11px;
                letter-spacing: 0.14em;
            }

            /* ── Full-page order cards (orders page) ── */
            .order-card:not(.empty-orders) {
                padding: 16px;
            }

            .order-info {
                grid-template-columns: repeat(2, 1fr);
                gap: 10px;
            }
        }
    </style>

    <div class="page-content belzzo-dashboard-shell">
        <div class="container belzzo-dashboard">
            <section class="dashboard-hero">
                <div class="hero-copy">
                    <h1 class="hero-title">
                        <span class="hello">Hi,</span>
                        <span class="name">{{ $userData->name ?? 'Guest User' }}</span>
                    </h1>
                    <div class="hero-email">{{ $userData->email ?? 'No email available' }}</div>

                    <div class="hero-meta">
                        <div class="stat-pill">
                            <span class="label">Orders</span>
                            <span class="value">{{ $TotalOrder }}</span>
                        </div>
                        <div class="stat-pill">
                            <span class="label">Pending</span>
                            <span class="value">{{ $TotalPendingOrder }}</span>
                        </div>
                        <div class="stat-pill">
                            <span class="label">Wishlist</span>
                            <span class="value">{{ $TotalWishList }}</span>
                        </div>
                    </div>
                </div>

                <div class="hero-history">
                    <div class="section-head">
                        <h2>Order History</h2>
                        <a class="section-link" href="{{ url('dashboard/orders') }}">View All Archives</a>
                    </div>

                    <div class="orders-stack">
                        @forelse ($Orders->take(3) as $order)
                            @php
                                $statusLabel = 'Unknown';
                                $statusClass = 'status-neutral';

                                if ($order->order_status == 1) {
                                    switch ($order->order_activity) {
                                        case 1:
                                            $statusLabel = 'Order Placed';
                                            break;
                                        case 2:
                                            $statusLabel = 'Ready for Shipment';
                                            break;
                                        case 3:
                                            $statusLabel = 'Picked Up';
                                            break;
                                        case 4:
                                            $statusLabel = 'In Transit';
                                            break;
                                        case 5:
                                            $statusLabel = 'Out for Delivery';
                                            break;
                                        case 6:
                                            $statusLabel = 'Delivered';
                                            break;
                                    }

                                    $statusClass = in_array($order->order_activity, [1, 2, 3, 4, 5, 6]) ? 'status-live' : 'status-neutral';
                                } elseif ($order->order_status == 2) {
                                    $statusLabel = \App\Models\tbl_order::cancelledStatusLabelFor(
                                        $order->payment_mode ?? null,
                                        (int) $order->order_activity
                                    );
                                    $statusClass = 'status-cancelled';
                                }
                            @endphp

                            <article class="order-card">
                                <div class="order-thumb">
                                    <img src="{{ config('app.url') }}resources/assets/images/user.png" alt="Order thumbnail">
                                </div>

                                <div class="order-info">
                                    <div>
                                        <span class="eyebrow">Ref.</span>
                                        <strong>#{{ $order->order_no }}</strong>
                                    </div>
                                    <div>
                                        <span class="eyebrow">Arrival</span>
                                        <span>{{ \Carbon\Carbon::parse($order->order_date)->format('M d, Y') }}</span>
                                    </div>
                                    <div>
                                        <span class="eyebrow">Journey</span>
                                        <span class="{{ $statusClass }}">{{ $statusLabel }}</span>
                                    </div>
                                    <div>
                                        <span class="eyebrow">Amount</span>
                                        <strong>&#8377;{{ number_format($order->final_amount, 2) }}</strong>
                                    </div>
                                </div>
								
<a class="order-action"
   href="{{ url('dashboard/order-details/' . rtrim(base64_encode($order->order_status), '=') . '/' . rtrim(base64_encode($order->order_id), '=')) }}">
    Details
</a>
                            </article>
                        @empty
                            <div class="order-card empty-orders">
                                You have no in-progress orders yet. As soon as you place one, it will appear here.
                            </div>
                        @endforelse
                    </div>
                </div>
            </section>

            <section class="dashboard-grid">
                <div>
                    <div class="places-wrap">
                        <div class="section-head">
                            <h2>Places</h2>
                            <a class="section-link" href="{{ url('dashboard/address') }}">+ Add Destination</a>
                        </div>

                        <div class="places-grid">
                            <article class="place-card primary">
                                <span class="place-type">{{ $primaryAddress ? strtoupper($primaryAddress->address_type ?? 'Home') : 'HOME' }}</span>
                                <span class="place-badge">Primary</span>

                                <div class="place-lines">
                                    @forelse ($formatAddress($primaryAddress) as $line)
                                        <span>{{ $line }}</span>
                                    @empty
                                        <span>No primary address saved yet.</span>
                                        <span>Add your home or delivery address</span>
                                        <span>to complete the dashboard view.</span>
                                    @endforelse
                                </div>

                                <div class="place-actions">
                                    <a href="{{ url('dashboard/address') }}">Edit</a>
                                    <a href="{{ url('dashboard/address') }}">Manage</a>
                                </div>
                            </article>

                            <article class="place-card secondary">
                                <span class="place-type">{{ $secondaryAddress ? strtoupper($secondaryAddress->address_type ?? 'Office') : 'OFFICE' }}</span>

                                <div class="place-lines">
                                    @forelse ($formatAddress($secondaryAddress) as $line)
                                        <span>{{ $line }}</span>
                                    @empty
                                        <span>Add another address for office,</span>
                                        <span>family, or alternate deliveries</span>
                                        <span>from your address book.</span>
                                    @endforelse
                                </div>

                                <div class="place-actions">
                                    <a href="{{ url('dashboard/address') }}">Edit</a>
                                    <a href="{{ url('dashboard/address') }}">Remove</a>
                                </div>
                            </article>
                        </div>
                    </div>
                </div>

                <aside class="side-stack">
                    <div class="setting-card">
                        <div class="section-kicker">Settings</div>
                        <ul class="setting-list">
                            <li><a href="{{ url('dashboard/profile') }}"><span>Account Profile</span></a></li>
                            <li><a href="{{ url('dashboard/orders') }}"><span>All Orders</span><span>{{ $TotalPendingOrder }}</span></a></li>
                            <li><a href="{{ url('dashboard/address') }}"><span>Address</span></a></li>
                            <li><a href="{{ url('dashboard/return-request') }}"><span>Return Orders</span></a></li>
                        </ul>

                        <a class="signout-btn" href="{{ url('logout') }}">Sign Out</a>
                    </div>
                </aside>
            </section>

            <div class="dashboard-footer-space"></div>
        </div>
    </div>
@endsection
