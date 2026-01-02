<x-guest-layout>
    @section('title', 'Welcome')

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">

                        @if(isset($readmeContent))
                            {{-- README view --}}
                            {!! $readmeContent !!}
                        @else
                            {{-- APPLICATION UI --}}
                            <h1 class="mb-3">Welcome to the Application</h1>

                            <a href="{{ route('login') }}" class="btn btn-primary">
                                Login
                            </a>

                            <a href="{{ route('otp.login') }}" class="btn btn-outline-secondary ms-2">
                                Login with OTP
                            </a>
                        @endif

                    </div>
                </div>
            </div>
        </div>
    </div>

</x-guest-layout>

