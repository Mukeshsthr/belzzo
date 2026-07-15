@php
    use Illuminate\Support\Facades\Session;
    
    $user_id = Session::get('website_user_id');
    $userData = App\Models\tbl_user::where('user_id', $user_id)->first();
@endphp

<div class="belzzo-dash-panel belzzo-dash-sidebar">
    <div class="profile-head">
        <div class="user-thumb">
            <img class="rounded-circle" src="{{ config('app.url') }}resources/assets/images/user.png" alt="{{ $userData->name ?? 'User' }}">
        </div>
        <h5 class="title mb-0">{{ $userData->name }}</h5>
        <span class="text">{{ $userData->email }}</span>
    </div>
    <div class="account-nav">
        <div class="nav-title">Dashboard</div>
        <ul>
            <li><a href="{{ config('app.url') }}dashboard/home"><i class="fa fa-tachometer"></i> Dashboard</a></li>
            <li><a href="{{ config('app.url') }}dashboard/orders"><i class="fa fa-shopping-bag"></i> All Orders</a></li>
            <li><a href="{{ config('app.url') }}dashboard/return-request"><i class="fa fa-undo"></i> Return Request</a></li>
        </ul>
        <div class="nav-title">Account Settings</div>
        <ul class="account-info-list">
            <li><a href="{{ config('app.url') }}dashboard/profile"><i class="fa fa-user"></i> Profile</a></li>
            <li><a href="{{ config('app.url') }}dashboard/address"><i class="fa fa-map-marker"></i> Address</a></li>
            <li><a href="{{ config('app.url') }}logout"><i class="fa fa-sign-out"></i> Logout</a></li>
        </ul>
    </div>
</div>
