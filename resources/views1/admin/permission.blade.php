@extends('admin.include.layout')
@section('admin-content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Product List Table -->
    <div class="card">
        <div class="card-header p-4">
            <div class="row">
                <div class="col-lg-6">
                    <h5 class="card-title mb-0">Permission</h5>
                </div>
                <div class="col-lg-6" style="text-align: right;">
                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#JobLevelAdd"><i class='bx bx-plus'></i> Add</button>
                </div>
            </div>
        </div>
        <hr class="my-1">
        <div class="card-body table-responsive p-4">
            <table id="PermissionDataTable" class="table table-sm table-striped table-hover">
                <thead class="border-top">
                    <tr>
                        <th>Sr. No.</th>
                        <th>Permmision Name</th>
                        <th>Created Date </th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>User-add</td>
                        <td>14-04-2021, 8:43 PM</td>
                        <td><button type="button" class="btn btn-sm rounded-pill btn-icon btn-warning">
                                <span class="tf-icons bx bx-edit-alt bx-18px"></span>
                            </button>
                            <button type="button" class="btn btn-sm rounded-pill btn-icon btn-danger">
                                <span class="tf-icons bx bx-trash bx-18px"></span>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>User-Remove</td>
                        <td>14-04-2021, 8:43 PM</td>
                        <td>
                            <button type="button" class="btn btn-sm rounded-pill btn-icon btn-warning">
                                <span class="tf-icons bx bx-edit-alt bx-18px"></span>
                            </button>
                            <button type="button" class="btn btn-sm rounded-pill btn-icon btn-danger">
                                <span class="tf-icons bx bx-trash bx-18px"></span>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>Blog-add</td>
                        <td>14-04-2021, 8:43 PM</td>
                        <td><button type="button" class="btn btn-sm rounded-pill btn-icon btn-warning">
                                <span class="tf-icons bx bx-edit-alt bx-18px"></span>
                            </button>
                            <button type="button" class="btn btn-sm rounded-pill btn-icon btn-danger">
                                <span class="tf-icons bx bx-trash bx-18px"></span>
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


<!-- Modal -->
<div class="modal fade" id="JobLevelAdd" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="JobLevelAddTitle">Add Permission</h5>
                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-lg-12">
                        <label for="nameBackdrop" class="form-label mb-2">Name</label>
                        <input
                            type="text"
                            id="nameBackdrop"
                            class="form-control"
                            placeholder="Enter Name" />
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
                    Close
                </button>
                <button type="button" class="btn btn-primary">Save</button>
            </div>
        </form>
    </div>
</div>

@endsection