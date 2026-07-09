<div class="min-h-screen bg-gray-50" x-data="attendanceApp()">
    {{-- Header MSA --}}
    <div class="bg-[#111111] text-white px-4 py-6">
        <div class="max-w-lg mx-auto text-center">
            <img src="{{ asset('images/msa/logo-white.svg') }}" alt="MSA Automotriz" class="h-12 mx-auto mb-2" onerror="this.style.display='none'">
            <h1 class="text-xl font-bold">Control de Asistencia</h1>
            <p class="text-gray-400 text-sm">{{ auth()->user()->employee?->fullName ?? auth()->user()->name }}</p>
        </div>
    </div>

    <div class="max-w-lg mx-auto px-4 py-6 space-y-4">
        {{-- Estado actual --}}
        <div class="bg-white rounded-2xl shadow-sm p-6 text-center">
            @if($status === 'pending')
                <div class="text-6xl mb-4">⏰</div>
                <h2 class="text-xl font-semibold text-gray-800">Marcar Entrada</h2>
                <p class="text-gray-500 text-sm mt-1">Presiona el botón para registrar tu entrada</p>
            @elseif($status === 'exited')
                <div class="text-6xl mb-4">✅</div>
                <h2 class="text-xl font-semibold text-gray-800">Entrada: {{ $entryTime }}</h2>
                <p class="text-gray-500 text-sm mt-1">Ahora puedes marcar tu salida</p>
            @elseif($status === 'completed')
                <div class="text-6xl mb-4">🎯</div>
                <h2 class="text-xl font-semibold text-gray-800">Jornada completada</h2>
                <p class="text-gray-500 text-sm mt-1">Entrada: {{ $entryTime }} - Salida: {{ $exitTime }}</p>
            @endif
        </div>

        {{-- Botón principal --}}
        @if($status !== 'completed')
            <button
                wire:click="$dispatch('start-scan')"
                class="w-full bg-[#E30613] text-white font-bold py-4 px-6 rounded-2xl text-lg shadow-lg hover:bg-red-700 active:scale-95 transition-all duration-200 flex items-center justify-center gap-3"
            >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                </svg>
                {{ $status === 'pending' ? 'Escanear QR de Entrada' : 'Escanear QR de Salida' }}
            </button>
        @endif

        {{-- Mensajes --}}
        @if($message)
            <div class="rounded-2xl p-4 text-center font-medium {{ $messageType === 'success' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                <p>{{ $message }}</p>
            </div>
        @endif

        {{-- Información de ubicación --}}
        @if($nearestBranch)
            <div class="bg-white rounded-2xl shadow-sm p-4">
                <h3 class="font-semibold text-gray-800 mb-2">📍 Ubicación</h3>
                <p class="text-sm text-gray-600">Sede: {{ $nearestBranch->name }}</p>
                <p class="text-sm text-gray-600">Distancia: {{ $distance }}m</p>
                <p class="text-sm {{ $withinRange ? 'text-green-600' : 'text-red-600' }}">
                    {{ $withinRange ? '✅ Dentro del área permitida' : '❌ Fuera del área permitida' }}
                </p>
            </div>
        @endif

        {{-- Historial rápido --}}
        <div class="bg-white rounded-2xl shadow-sm p-4">
            <h3 class="font-semibold text-gray-800 mb-3">📊 Últimos registros</h3>
            <div wire:key="recent-attendances">
                @foreach(auth()->user()->employee?->attendances()->latest()->take(5)->get() ?? [] as $record)
                    <div class="flex justify-between items-center py-2 border-b border-gray-100 last:border-0">
                        <span class="text-sm text-gray-600">{{ $record->date->format('d/m/Y') }}</span>
                        <span class="text-sm font-medium">
                            {{ $record->entry_time?->format('H:i') }} - {{ $record->exit_time?->format('H:i') ?? '---' }}
                        </span>
                        <span class="text-xs px-2 py-1 rounded-full {{ $record->status === 'ok' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                            {{ $record->status === 'ok' ? 'A tiempo' : 'Tarde' }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- QR Scanner Modal --}}
    <div x-show="showScanner" x-cloak class="fixed inset-0 bg-black bg-opacity-75 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl p-6 w-full max-w-sm">
            <h3 class="text-lg font-bold text-center mb-4">Escanea el código QR</h3>
            <div id="qr-reader" class="w-full aspect-square bg-gray-100 rounded-xl overflow-hidden"></div>
            <p class="text-center text-sm text-gray-500 mt-3">Apunta al código QR de la sede</p>
            <button @click="showScanner = false" class="w-full mt-4 py-3 bg-gray-100 rounded-xl font-medium text-gray-700">Cancelar</button>
        </div>
    </div>

    <script>
        function attendanceApp() {
            return {
                showScanner: false,
                init() {
                    this.$watch('showScanner', value => {
                        if (value) this.startScanner();
                    });

                    window.addEventListener('start-scan', () => {
                        this.showScanner = true;
                    });
                },
                startScanner() {
                    if (typeof Html5Qrcode === 'undefined') {
                        this.loadQrLibrary().then(() => this.initScanner());
                    } else {
                        this.initScanner();
                    }
                },
                async loadQrLibrary() {
                    return new Promise((resolve) => {
                        const script = document.createElement('script');
                        script.src = 'https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js';
                        script.onload = resolve;
                        document.head.appendChild(script);
                    });
                },
                initScanner() {
                    const reader = new Html5Qrcode('qr-reader');
                    reader.start(
                        { facingMode: 'environment' },
                        { fps: 10, qrbox: { width: 250, height: 250 } },
                        qrCode => {
                            reader.stop();
                            this.showScanner = false;
                            @this.dispatch('qr-scanned', { token: qrCode });
                        },
                        () => {}
                    ).catch(err => {
                        console.error('QR Error:', err);
                        this.showScanner = false;
                    });
                }
            }
        }
    </script>
</div>