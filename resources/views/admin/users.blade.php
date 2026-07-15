@extends('admin.include.layout')
@section('admin-content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Product List Table -->
    <div class="row mb-5">
        <div class="col-lg-4">
            <a href="#">
                <div class="card p-1">
                    <div class="row">
                        <div class="col-lg-4">
                            <img src="./assets/img/noneskill.png" alt="Img" style="max-width: 100%;">
                        </div>
                        <div class="col-lg-8" style="align-content:center;">
                            <h5 class="mb-1">None Skilled</h5>
                            <p style="font-size: 12px;">Click to view data related to non-skilled employees.</p>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-lg-4">
            <a href="#">
                <div class="card p-1">
                    <div class="row">
                        <div class="col-lg-4">
                            <img src="./assets/img/skill.png" alt="Img" style="max-width: 100%;">
                        </div>
                        <div class="col-lg-8" style="align-content:center;">
                            <h5 class="mb-1">Skilled</h5>
                            <p style="font-size: 12px;">Click to view data related to skilled employees.</p>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-header p-4">
            <h5 class="card-title mb-0">None Skilled Employee</h5>
        </div>
        <hr class="my-1">
        <div class="card-body table-responsive p-4">
            <table id="UsersDataTable" class="table table-sm table-striped table-hover">
                <thead class="border-top">
                    <tr>
                        <th>Sr. NO.</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Contact No.</th>
                        <th>State</th>
                        <th>City</th>
                        <th>Zip code</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Manish Patel</td>
                        <td>manish@gmail.com</td>
                        <td>+91 8978675645</td>
                        <td>Rajasthan</td>
                        <td>Jaipur</td>
                        <td>307001</td>
                        <td><a href="{{ config('app.url') }}admin/user-profile" class="btn btn-sm rounded-pill btn-icon btn-secondary">
                                <span class="tf-icons fa fa-eye "></span>
                            </a>
                            <button type="button" class="btn btn-sm btn-danger">
                                Deactive
                            </button>
                        </td>
                    </tr>

                    <tr>
                        <td>2</td>
                        <td>Pradeep Lohar</td>
                        <td>pradeep@gmail.com</td>
                        <td>+91 8978675645</td>
                        <td>Gujrat</td>
                        <td>Ahmedabad</td>
                        <td>307090</td>
                        <td>
                            <a href="{{ config('app.url') }}admin/user-profile" class="btn btn-sm rounded-pill btn-icon btn-secondary">
                                <span class="tf-icons fa fa-eye "></span>
                            </a>
                            <button type="button" class="btn btn-sm btn-success">
                                Active
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
<!-- / Content -->
</div>


@endsection