
    @extends("layouts.site")


    @section("contents")
        <!-- Main Content -->
        <div class="container py-5">
            <div class="row">
                <!-- Profile Sidebar -->
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <div class="profile-header text-center">
                        <div class="d-flex justify-content-center mb-3">
                            <div class="profile-avatar">
                                <i class="bi bi-person"></i>
                            </div>
                        </div>
                        <h4 class="mb-1"> {{ auth()->user()->name }} </h4>
                        <p class="text-muted mb-3"> Member Since {{ auth()->user()->created_at }}  </p>
                        <button class="custom-btn custom-btn-outline w-100 mb-2">Edit Profile</button>
                        <form action="{{ route('logout') }}" method="post">
                            @csrf
                            <button class="custom-btn custom-btn-danger w-100">Log Out</button>
                        </form>
                        
                    </div>
                    
                    <div class="card">
                        <div class="card-body">
                            <h6 class="mb-3 text-uppercase fw-bold text-muted">Your Status</h6>
                            <ul class="list-unstyled mb-0">
                                <li class="mb-2">Role:  {{auth()->user()->role }}</li>
                                <li class="mb-2"> Status: {{ auth()->user()->status }}  </li>
                                <li>Selling Status: {{ auth()->user()->can_sell }}  </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Profile Content -->
                <div class="col-lg-8">
                    <ul class="nav nav-tabs mb-4" id="profileTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="active-ads-tab" data-bs-toggle="tab" data-bs-target="#active-ads" type="button" role="tab">Active Ads (2)</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="settings-tab" data-bs-toggle="tab" data-bs-target="#settings" type="button" role="tab">Settings</button>
                        </li>
                    </ul>

                    <div class="tab-content" id="profileTabsContent">
                        <!-- Active Ads Tab -->
                        <div class="tab-pane fade show active" id="active-ads" role="tabpanel">
                            <div class="row g-4">
                                @if (session('success'))
                                    <p class="alert alert-success py-2 text-center">
                                        {{ session("success") }}
                                    </p>
                                @endif
                                @if(auth()->user()->can_sell())
                                <!-- Ad Card 1 -->
                                <div class="col-md-6">
                                    <div class="card h-100">
                                        <img src="img/unsplash_2a8070ca.jpg" class="card-img-top" alt="Laptop">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <span class="badge bg-success">Active</span>
                                                <div class="dropdown">
                                                    <button class="custom-btn btn-link p-0" type="button" data-bs-toggle="dropdown">
                                                        <i class="bi bi-three-dots-vertical"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                        <li><a class="dropdown-item" href="edit.html"><i class="bi bi-pencil me-2"></i>Edit</a></li>
                                                        <li><a class="dropdown-item text-danger" href="#"><i class="bi bi-trash me-2"></i>Delete</a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <h5 class="card-title text-truncate">MacBook Pro M1 2020</h5>
                                            <div class="d-flex justify-content-between align-items-center mt-3">
                                                <span class="ad-price">₦899,000</span>
                                                <span class="text-muted small">Posted on Jun 09, 2026</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Ad Card 2 -->
                                <div class="col-md-6">
                                    <div class="card h-100">
                                        <img src="img/unsplash_b176dbf5.jpg" class="card-img-top" alt="Phone">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <span class="badge bg-success">Active</span>
                                                <div class="dropdown">
                                                    <button class="custom-btn btn-link p-0" type="button" data-bs-toggle="dropdown">
                                                        <i class="bi bi-three-dots-vertical"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                        <li><a class="dropdown-item" href="edit.html"><i class="bi bi-pencil me-2"></i>Edit</a></li>
                                                        <li><a class="dropdown-item text-danger" href="#"><i class="bi bi-trash me-2"></i>Delete</a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <h5 class="card-title text-truncate">iPhone 13 Pro Max</h5>
                                            <div class="d-flex justify-content-between align-items-center mt-3">
                                                <span class="ad-price">₦750,000</span>
                                                <span class="text-muted small">Posted on Jun 06, 2026</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @else
                                    <p class="alert alert-warning py-5 my-5 text-center font-bold">
                                        You have not Updated Your Seller Profile. Update it to start selling
                                    </p>
                                @endif
                                

                            </div>
                        </div>

                        <!-- Settings Tab: seller Profile Tab -->
                        <div class="tab-pane fade" id="settings" role="tabpanel">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body p-4">
                                    <h5 class="mb-4">Seller Profile Setup</h5>
                                    <form method="post" action="{{ route('seller.profile') }}" >
                                        @csrf
                                        <div class="row mb-3">
                                            <div class="col-md-12">
                                                <label class="form-label">Phone</label>
                                                <input type="text" name="phone" class="form-control" value="{{ old('phone', optional(auth()->user()->seller_profile)->phone) }}">
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Address</label>
                                            <input type="text" name="address" class="form-control" value="{{ old('address', optional(auth()->user()->seller_profile)->address) }}">
                                        </div>
                                        <button type="submit" class="custom-btn custom-btn-primary">Save Changes</button>
                                    </form>
                                    <p>Current Seller Status: <span class="text-primary">{{ optional(auth()->user()->seller_profile)->status ?? 'Not set' }} </span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection
