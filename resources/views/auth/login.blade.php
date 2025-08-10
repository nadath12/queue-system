@push('styles')
    <link rel="stylesheet" href="{{ asset('flexy/assets/css/styles.min.css') }}">
@endpush
<x-guest-layout>
    <div class="container min-vh-100 d-flex align-items-center justify-content-center">
        <div class="row justify-content-center w-100">
            <div class="col-md-8 col-lg-6 ">
                <div class="card mb-0">
                    <div class="card-body">
                        <div class="text-center py-3 w-100">
                            <img src="{{ asset('flexy/assets/images/logos/logo.svg') }}" alt="Logo">
                        </div>
                        <p class="text-center">Your Social Campaigns</p>

{{-- Pesan error --}}
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="email" class="form-label">Username</label>
                                <input type="email" class="form-control" id="email" name="email" required autofocus>
                            </div>
                            <div class="mb-4">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" required autocomplete="current-password">
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <div class="form-check">
                                    {{-- <input class="form-check-input primary" type="checkbox" id="remember" name="remember">
                                    <label class="form-check-label text-dark" for="remember">
                                        Remember this Device
                                    </label> --}}
                                </div>
                                @if (Route::has('password.request'))
                                    <a class="text-primary fw-bold" href="{{ route('password.request') }}">Lupa Password?</a>
                                @endif
                            </div>
                            <button type="submit" class="btn btn-primary w-100 py-2 fs-4 mb-4 rounded-2">Sign In</button>
                            <div class="d-flex align-items-center justify-content-center">
                                <a href="{{ url('/auth/google') }}" class="btn btn-outline-danger w-100 py-2 fs-5 fw-bold rounded-2">
        <img src="https://www.svgrepo.com/show/475656/google-color.svg" alt="Google" style="height:24px;vertical-align:middle;margin-right:8px;">Masuk dengan Google 
    </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>