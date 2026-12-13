@extends("layouts.site")

@section("contents")
    <!-- Main Content -->
    <div class="container py-5 flex-grow-1 d-flex align-items-center justify-content-center">
        <div class="row w-100 justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card border-0 shadow-sm animate__animated animate__zoomIn">
                    <div class="card-body p-4 p-md-5">
                        <div class="text-center mb-4">
                            <i class="bi bi-person-plus fs-1 text-custom-primary"></i>
                            <h2 class="mt-2 mb-1">Create an Account</h2>
                            <p class="text-muted">Join our community today</p>
                        </div>
                        
                        <form action="{{ route('register.process') }}" method="post" >
                            @csrf
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="firstNameInput" class="form-label fw-bold">First Name</label>
                                    <input type="text" name="fname" class="form-control form-control-lg" id="firstNameInput" placeholder="Chidi" required>
                                    @error("fname")
                                        <p class="alert alert-warning py-2 mb-2">
                                            {{ $message }}
                                        </p>  
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="lastNameInput" class="form-label fw-bold">Last Name</label>
                                    <input type="text" name="lname" class="form-control form-control-lg" id="lastNameInput" placeholder="Okafor" required>
                                    @error("lname")
                                        <p class="alert alert-warning py-2 mb-2">
                                            {{ $message }}
                                        </p>  
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="emailInput" class="form-label fw-bold">Email address</label>
                                <input type="email" name="email" class="form-control form-control-lg" id="emailInput" placeholder="chidi@example.com" required>
                                @error("email")
                                        <p class="alert alert-warning py-2 mb-2">
                                            {{ $message }}
                                        </p>  
                                @enderror
                            </div>
                            
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label for="passwordInput" class="form-label fw-bold mb-1">Password</label>
                                    <input type="password" name="password" class="form-control form-control-lg" id="passwordInput" placeholder="••••••••" required>
                                    @error("password")
                                        <p class="alert alert-warning py-2 mb-2">
                                            {{ $message }}
                                        </p>  
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="confirmPasswordInput" class="form-label fw-bold mb-1">Confirm Password</label>
                                    <input type="password" name="password_confirmation" class="form-control form-control-lg" id="confirmPasswordInput" placeholder="••••••••" required>
                                </div>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="custom-btn custom-btn-lg custom-btn-primary">Create Account</button>
                            </div>
                        </form>
                        
                        <div class="text-center mt-4">
                            <p class="text-muted mb-0">Already have an account? <a href="{{ route('login') }}" class="text-decoration-none fw-bold">Log in</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

   
