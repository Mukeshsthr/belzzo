 <div class="card mb-6">
     <div class="card-body pt-12">
         <div class="customer-avatar-section">
             <div class="d-flex align-items-center flex-column">
                 <img class="img-fluid rounded mb-4" src="{{ config('app.url') }}resources/admin-assets/img/user.png"
                     height="120" width="120" alt="User avatar" />
                 <div class="customer-info text-center mb-6">
                     <h5 class="mb-0">{{ $UserData->name }}</h5>
                     <span>Customer ID #{{ $UserData->user_common_id }}</span>
                 </div>
             </div>
         </div>
         <div class="d-flex justify-content-around flex-wrap mb-6 gap-0 gap-md-3 gap-lg-4">
             @if ($OrderDataCount->TotalOrder)
                 <div class="d-flex align-items-center gap-4 me-5">
                     <div class="avatar">
                         <div class="avatar-initial rounded bg-label-primary"><i class="bx bx-cart bx-lg"></i></div>
                     </div>
                     <div>
                         <h5 class="mb-0">{{ $OrderDataCount->TotalOrder }}</h5>
                         <span>Orders</span>
                     </div>
                 </div>
             @endif

             @if ($OrderDataCount->TotalSpend)
                 <div class="d-flex align-items-center gap-4">
                     <div class="avatar">
                         <div class="avatar-initial rounded bg-label-primary">
                             <i class="bx bx-rupee bx-lg"></i>
                         </div>
                     </div>
                     <div>
                         <h5 class="mb-0">₹ {{ $OrderDataCount->TotalSpend }}</h5>
                         <span>Spent</span>
                     </div>
                 </div>
             @endif

         </div>

         <div class="info-container">
             <h5 class="pb-4 border-bottom text-capitalize mt-6 mb-4">Details</h5>
             <ul class="list-unstyled mb-6">
                 @if ($UserData->email)
                     <li class="mb-2">
                         <span class="h6 me-1">Email:</span>
                         <span>{{ $UserData->email }}</span>
                     </li>
                 @endif

                 @if ($UserData->active_sts)
                     <li class="mb-2">
                         <span class="h6 me-1">Status:</span>
                         @if ($UserData->active_sts == 1)
                             <span class="badge bg-label-success">Active</span>
                         @else
                             <span class="badge bg-label-danger">Deactive</span>
                         @endif

                     </li>
                 @endif

                 @if ($UserData->contact_no)
                     <li class="mb-2">
                         <span class="h6 me-1">Contact:</span>
                         <span>{{ $UserData->contact_no }}</span>
                     </li>
                 @endif



                 @if ($UserData->state)
                     <li class="mb-2">
                         <span class="h6 me-1">State:</span>
                         <span>{{ $UserData->state }}</span>
                     </li>
                 @endif

                 @if ($UserData->city)
                     <li class="mb-2">
                         <span class="h6 me-1">City:</span>
                         <span>{{ $UserData->city }}</span>
                     </li>
             </ul>
             @endif
         </div>
     </div>
 </div>
