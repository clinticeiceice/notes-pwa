@extends('layouts.app')

@section('content')

<style>
    body {
        background: linear-gradient(135deg, #eff0f3, #838385);
        min-height: 100vh;
    }

    .glass-card {
        width: 100%;
        max-width: 400px;
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border-radius: 16px;
        border: 1px solid rgba(255, 255, 255, 0.25);
        margin-bottom: 15px;
    }

    .glass-input {
        background: rgba(255, 255, 255, 0.25);
        border: none;
        color: #ffffff;
    }

    .glass-input::placeholder {
        color: rgba(20, 3, 70, 0.7);
    }

    .glass-input:focus {
        background: rgba(255, 255, 255, 0.35);
        color: #17023e;
        box-shadow: none;
    }

    .input-group-text {
        background: transparent;
        border: none;
        color: #121212;
    }

    label {
        color: #121111;
    }
</style>



<div class="container vh-100 d-flex flex-column justify-content-center align-items-center">

    
    <div class="glass-card shadow-lg">
        
        <div class="card-body text-center" id="weather">

            @if(isset($weather))
                <h5>{{ $weather['city'] }}</h5>
                <div style="font-size: 1.8rem; font-weight: bold;">
                    {{ $weather['temp'] }}°C
                </div>
                <div style="text-transform: capitalize;">
                    {{ $weather['description'] }}
                </div>
            @else
                <div>Loading weather...</div>
            @endif

        </div>
    </div>

    <div class="glass-card shadow-lg">
        <div class="card-body p-4">
               
            <h3 class="text-center mb-3 fw-bold text-black">
                Login
            </h3>

            <form action="{{ route('login') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fa-solid fa-envelope"></i>
                        </span>
                        <input type="email"
                               name="email"
                               class="form-control glass-input"
                               placeholder="Enter email"
                               value="{{ old('email') }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fa-solid fa-lock"></i>
                        </span>
                        <input type="password"
                               name="password"
                               class="form-control glass-input"
                               placeholder="Enter password">
                    </div>
                </div>

                <button type="submit" class="btn btn-dark w-100 fw-semibold">
                    Login
                </button>
            </form>

            <div class="text-center mt-3">
                <a href="{{ route('register') }}" class="text-decoration-none text-white">
                    Create an Account
                </a>
            </div>
             <button id="installBtn"
                class="btn btn-secondary w-100 mt-3 fw-semibold"
                style="display:none;">
                Install App
            </button>
                
        </div>
        
    </div>

</div>
<script>
document.addEventListener("DOMContentLoaded", function () {

    // WEATHER
    async function loadWeather() {
        try {
            const res = await fetch('/weather');
            const data = await res.json();

            document.getElementById('weather').innerHTML = `
                <h5>${data.name}</h5>
                <div style="font-size:1.8rem;font-weight:bold;">
                    ${data.main.temp}°C
                </div>
                <div style="text-transform: capitalize;">
                    ${data.weather[0].description}
                </div>
            `;
        } catch (error) {
            console.log("Weather error");
        }
    }

    loadWeather();
    setInterval(loadWeather, 60000);

    // PWA INSTALL
    let deferredPrompt;
    const installBtn = document.getElementById('installBtn');

    window.addEventListener('beforeinstallprompt', (e) => {
        e.preventDefault();
        deferredPrompt = e;

        installBtn.style.display = 'block';
    });

    installBtn.addEventListener('click', async () => {
        if (!deferredPrompt) return;

        deferredPrompt.prompt();

        const choiceResult = await deferredPrompt.userChoice;

        if (choiceResult.outcome === 'accepted') {
            console.log('Installed');
        }

        deferredPrompt = null;
        installBtn.style.display = 'none';
    });

});
</script>

@endsection

