@extends('pages.admin.admin-page')

@section('title', 'Dashboard - Admin Panel Kost Az-Zahra')

@push('styles')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .chart-container {
            position: relative;
            height: 180px;
        }

        /* SCROLLBAR KHUSUS: Hanya untuk card Aktivitas Booking Terbaru */
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #e2e8f0;
            border-radius: 99px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #cbd5e1;
        }
    </style>
@endpush

@section('content')
    {{-- Menambahkan pb-16 md:pb-24 agar halaman tidak mentok ke bawah browser --}}
    <div class="min-h-screen bg-pink-50 p-6 md:p-10 pb-16 md:pb-24 text-slate-700">

        {{-- Header --}}
        <div class="mb-10">
            <h1 class="text-3xl font-bold gradient-custom-left bg-clip-text text-transparent mb-2">Selamat Datang di Kost
                Az-Zahra</h1>
            <p class="text-sm text-slate-500">Overview performa operasional, hunian, dan keuangan kos hari ini —
                {{ now()->translatedFormat('l, d F Y') }}.</p>
        </div>

        {{-- ── STAT CARDS ── --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">

            {{-- Okupansi --}}
            <div
                class="bg-cupid p-6 rounded-[20px] shadow-[0_4px_20px_rgba(0,0,0,0.02)] hover:shadow-md transition-all duration-300">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-sm text-slate-700 font-medium mb-1">Okupansi Kamar</p>
                        <h3 class="text-3xl font-bold text-slate-900">{{ $persenOkupansi }}%</h3>
                        <p class="text-xs text-pink-600 font-medium mt-2">{{ $kamarTerisi }} dari {{ $totalKamar }} Kamar
                            Terisi</p>
                    </div>
                    <div class="p-3 bg-pink-50 text-pink-600 rounded-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Booking Pending --}}
            <div
                class="bg-mauvelous p-6 rounded-[20px] shadow-[0_4px_20px_rgba(0,0,0,0.02)] hover:shadow-md transition-all duration-300">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-sm text-slate-700 font-medium mb-1">Booking Pending</p>
                        <h3 class="text-3xl font-bold text-slate-900">{{ $bookingPending }}</h3>
                        <p class="text-xs text-amber-100 font-medium mt-2">Perlu Verifikasi Pembayaran</p>
                    </div>
                    <div class="p-3 bg-amber-50 text-amber-600 rounded-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Pendapatan Bulan Ini --}}
            <div
                class="bg-mauve p-6 rounded-[20px] shadow-[0_4px_20px_rgba(0,0,0,0.02)] hover:shadow-md transition-all duration-300">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-sm text-slate-700 font-medium mb-1">Pendapatan Bulan Ini</p>
                        <h3 class="text-2xl font-bold text-slate-900">
                            Rp {{ number_format($pendapatanBulanIni / 1000000, 1, '.', '') }}M
                        </h3>
                        @if ($persenPendapatan >= 0)
                            <p class="text-xs text-purple-700 font-medium mt-2">↑ {{ $persenPendapatan }}% dari bulan lalu
                            </p>
                        @else
                            <p class="text-xs text-rose-700 font-medium mt-2">↓ {{ abs($persenPendapatan) }}% dari bulan
                                lalu</p>
                        @endif
                    </div>
                    <div class="p-3 bg-purple-50 text-purple-600 rounded-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Total Penyewa Aktif --}}
            <div
                class="bg-chetwode-blue bg p-6 rounded-[20px] shadow-[0_4px_20px_rgba(0,0,0,0.02)] hover:shadow-md transition-all duration-300">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-sm text-slate-200 font-medium mb-1">Penyewa Aktif</p>
                        <h3 class="text-3xl font-bold text-slate-100">{{ $totalPenyewa }}</h3>
                        <p class="text-xs text-indigo-100 font-medium mt-2">Total penghuni saat ini</p>
                    </div>
                    <div class="p-3 bg-indigo-50 text-indigo-600 rounded-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>

        </div>

        {{-- ── GRAFIK STATISTIK ── --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-10">

            {{-- Grafik Booking --}}
            <div class="bg-white p-6 rounded-[20px] shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Booking Masuk</h2>
                        <p class="text-xs text-slate-400 mt-0.5">30 hari terakhir</p>
                    </div>
                    <span class="text-xs font-semibold bg-indigo-50 text-indigo-600 px-2.5 py-1 rounded-full">
                        Total: {{ array_sum($grafikBooking->toArray()) }}
                    </span>
                </div>
                <div class="chart-container">
                    <canvas id="chartBooking"></canvas>
                </div>
            </div>

            {{-- Grafik Penyewa --}}
            <div class="bg-white p-6 rounded-[20px] shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Penyewa Baru</h2>
                        <p class="text-xs text-slate-400 mt-0.5">30 hari` terakhir</p>
                    </div>
                    <span class="text-xs font-semibold bg-emerald-50 text-emerald-600 px-2.5 py-1 rounded-full">
                        Total: {{ array_sum($grafikPenyewa->toArray()) }}
                    </span>
                </div>
                <div class="chart-container">
                    <canvas id="chartPenyewa"></canvas>
                </div>
            </div>

            {{-- Grafik Kamar --}}
            <div class="bg-white p-6 rounded-[20px] shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Status Kamar</h2>
                        <p class="text-xs text-slate-400 mt-0.5">Snapshot hari ini</p>
                    </div>
                </div>
                <div class="chart-container">
                    <canvas id="chartKamar"></canvas>
                </div>
            </div>

        </div>

        {{-- ── AKTIVITAS & HUNIAN ── --}}
        {{-- NOTE: Class 'items-start' telah dihapus di bawah agar Grid meregangkan tinggi kedua card sama rata secara otomatis --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- Aktivitas Booking Terbaru --}}
            {{-- Mengubah min-h-[340px] menjadi min-h-[420px] agar lebih panjang ke bawah --}}
            <div
                class="bg-white p-6 rounded-[20px] shadow-[0_4px_20px_rgba(0,0,0,0.02)] lg:col-span-2 min-h-[420px] flex flex-col">
                <h2 class="text-xl font-bold text-slate-900 mb-6">Aktivitas Booking Terbaru</h2>

                @if ($aktivitasTerbaru->isEmpty())
                    <p class="text-sm text-slate-400 text-center py-6 my-auto">Belum ada aktivitas booking.</p>
                @else
                    {{-- max-height dinaikkan ke 320px agar menampung konten list timeline lebih panjang --}}
                    <div class="flow-root overflow-y-auto max-h-[320px] pr-3 pb-2 custom-scrollbar flex-1">
                        <ul id="aktivitas-list" class="mb-0">
                            @foreach ($aktivitasTerbaru as $booking)
                                <li>
                                    <div class="relative pb-8">
                                        @if (!$loop->last)
                                            <span class="absolute top-4 left-4 -ml-px h-full w-px bg-slate-100"
                                                aria-hidden="true"></span>
                                        @endif
                                        <div class="relative flex space-x-3">
                                            <div>
                                                @php
                                                    $statusColor = match ($booking->status_booking) {
                                                        'approved' => 'bg-emerald-50 text-emerald-600',
                                                        'pending' => 'bg-amber-50 text-amber-600',
                                                        'rejected' => 'bg-rose-50 text-rose-500',
                                                        default => 'bg-slate-100 text-slate-400',
                                                    };
                                                @endphp
                                                <span
                                                    class="h-8 w-8 rounded-full {{ $statusColor }} flex items-center justify-center ring-8 ring-white">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                                        </path>
                                                    </svg>
                                                </span>
                                            </div>
                                            <div class="flex-1 min-w-0 pt-1.5 flex justify-between space-x-4">
                                                <div>
                                                    <p class="text-sm text-slate-600">
                                                        Booking oleh <span
                                                            class="font-semibold text-slate-900">{{ $booking->penyewa->nama ?? '-' }}</span>
                                                        untuk <span class="font-medium text-indigo-600">Kamar
                                                            {{ $booking->kamar->nomor_kamar ?? '-' }}</span>
                                                    </p>
                                                    <div class="flex items-center gap-2 mt-1">
                                                        @php
                                                            $badgeColor = match ($booking->status_booking) {
                                                                'approved' => 'bg-emerald-50 text-emerald-700',
                                                                'pending' => 'bg-amber-50 text-amber-700',
                                                                'rejected' => 'bg-rose-50 text-rose-600',
                                                                default => 'bg-slate-100 text-slate-500',
                                                            };
                                                        @endphp
                                                        <span
                                                            class="text-xs px-2 py-0.5 rounded-full font-medium {{ $badgeColor }}">
                                                            {{ ucfirst($booking->status_booking) }}
                                                        </span>
                                                        @if ($booking->pembayaran)
                                                            <span class="text-xs text-slate-400">
                                                                · Rp
                                                                {{ number_format($booking->pembayaran->jumlah_dibayar, 0, ',', '.') }}
                                                                ({{ $booking->pembayaran->status_pembayaran }})
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="text-right text-xs whitespace-nowrap text-slate-400">
                                                    <time class="time-ago"
                                                        data-datetime="{{ \Carbon\Carbon::parse($booking->tanggal_booking)->toISOString() }}">
                                                        {{ \Carbon\Carbon::parse($booking->tanggal_booking)->diffForHumans() }}
                                                    </time>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            {{-- Status Hunian per Lantai --}}
            {{-- Mengubah min-h-[340px] menjadi min-h-[420px] agar pas seimbang rata kanan-kiri --}}
            <div
                class="bg-white p-6 rounded-[20px] shadow-[0_4px_20px_rgba(0,0,0,0.02)] min-h-[420px] flex flex-col justify-between">
                <div>
                    <h2 class="text-xl font-bold text-slate-900 mb-6">Status Hunian</h2>

                    @forelse($statusLantai as $item)
                        <div class="relative pt-1 {{ !$loop->first ? 'mt-6' : '' }}">
                            <div class="flex mb-2 items-center justify-between">
                                <span
                                    class="text-xs font-semibold inline-block py-1 px-3 uppercase rounded-full text-indigo-600 bg-indigo-50">
                                    Lantai {{ $item['lantai'] }}
                                </span>
                                <span class="text-sm font-semibold text-slate-700">
                                    {{ $item['persen'] }}% Terisi
                                </span>
                            </div>
                            <div class="overflow-hidden h-2 mb-1 text-xs flex rounded-full bg-indigo-50">
                                <div style="width:{{ $item['persen'] }}%"
                                    class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center bg-indigo-500 rounded-full transition-all duration-500">
                                </div>
                            </div>
                            <p class="text-xs text-slate-400">{{ $item['terisi'] }} dari {{ $item['total'] }} kamar</p>
                        </div>
                    @empty
                        <p class="text-sm text-slate-400">Data lantai tidak ditemukan.</p>
                    @endforelse
                </div>

                <div class="mt-6 pt-4 border-t border-slate-100 flex justify-center">
                    <a href="{{ route('admin.statuskamar') }}"
                        class="text-sm font-medium text-indigo-600 hover:text-indigo-700 transition-colors flex items-center gap-1">
                        Lihat Denah Interaktif
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                            </path>
                        </svg>
                    </a>
                </div>
            </div>

        </div>

    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const labels = @json($labels);

            const sharedOptions = {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#1e293b',
                        titleColor: '#94a3b8',
                        bodyColor: '#f1f5f9',
                        padding: 10,
                        cornerRadius: 8,
                    }
                },
                scales: {
                    x: {
                        ticks: {
                            maxTicksLimit: 6,
                            color: '#94a3b8',
                            font: {
                                size: 10
                            }
                        },
                        grid: {
                            display: false
                        }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            color: '#94a3b8',
                            font: {
                                size: 10
                            }
                        },
                        grid: {
                            color: '#f1f5f9'
                        }
                    }
                }
            };

            new Chart(document.getElementById('chartBooking'), {
                type: 'bar',
                data: {
                    labels,
                    datasets: [{
                        data: @json($grafikBooking),
                        backgroundColor: 'rgba(99, 102, 241, 0.15)',
                        borderColor: '#6366f1',
                        borderWidth: 2,
                        borderRadius: 6,
                        hoverBackgroundColor: 'rgba(99, 102, 241, 0.3)',
                    }]
                },
                options: sharedOptions
            });

            new Chart(document.getElementById('chartPenyewa'), {
                type: 'line',
                data: {
                    labels,
                    datasets: [{
                        data: @json($grafikPenyewa),
                        borderColor: '#1BE4A1',
                        backgroundColor: 'rgba(23, 207, 146, 0.08)',
                        borderWidth: 2,
                        pointRadius: 3,
                        pointBackgroundColor: '#1BE4A1',
                        tension: 0.4,
                        fill: true,
                    }]
                },
                options: sharedOptions
            });

            new Chart(document.getElementById('chartKamar'), {
                type: 'doughnut',
                data: {
                    labels: ['Terisi', 'Kosong'],
                    datasets: [{
                        data: [{{ $kamarTersisiCount }}, {{ $kamarKosongCount }}],
                        backgroundColor: ['#6366f1', '#e0e7ff'],
                        borderWidth: 0,
                        hoverOffset: 6,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '72%',
                    plugins: {
                        legend: {
                            display: true,
                            position: 'bottom',
                            labels: {
                                color: '#64748b',
                                font: {
                                    size: 11
                                },
                                padding: 12,
                                usePointStyle: true,
                                pointStyleWidth: 8,
                            }
                        },
                        tooltip: {
                            backgroundColor: '#1e293b',
                            bodyColor: '#f1f5f9',
                            padding: 10,
                            cornerRadius: 8,
                        }
                    }
                }
            });

            // ── HELPER: format time ago ──────────────────────────────────────
            function timeAgo(isoString) {
                const now = new Date();
                const past = new Date(isoString);
                const diff = Math.floor((now - past) / 1000);

                if (diff < 60) return 'baru saja';
                if (diff < 3600) return `${Math.floor(diff / 60)} menit yang lalu`;
                if (diff < 86400) return `${Math.floor(diff / 3600)} jam yang lalu`;
                if (diff < 2592000) return `${Math.floor(diff / 86400)} hari yang lalu`;
                if (diff < 31536000) return `${Math.floor(diff / 2592000)} bulan yang lalu`;
                return `${Math.floor(diff / 31536000)} tahun yang lalu`;
            }

            // ── HELPER: badge color ──────────────────────────────────────────
            function badgeColor(status) {
                const map = {
                    approved: 'bg-emerald-50 text-emerald-700',
                    pending: 'bg-amber-50 text-amber-700',
                    rejected: 'bg-rose-50 text-rose-600',
                };
                return map[status] ?? 'bg-slate-100 text-slate-500';
            }

            function iconColor(status) {
                const map = {
                    approved: 'bg-emerald-50 text-emerald-600',
                    pending: 'bg-amber-50 text-amber-600',
                    rejected: 'bg-rose-50 text-rose-500',
                };
                return map[status] ?? 'bg-slate-100 text-slate-400';
            }

            // ── RENDER AKTIVITAS ─────────────────────────────────────────────
            function renderAktivitas(bookings) {
                const ul = document.querySelector('#aktivitas-list');
                if (!ul) return;

                if (!bookings.length) {
                    ul.closest('.flow-root').innerHTML =
                        '<p class="text-sm text-slate-400 text-center py-6 my-auto">Belum ada aktivitas booking.</p>';
                    return;
                }

                ul.innerHTML = bookings.map((b, i) => `
        <li>
            <div class="relative pb-8">
                ${i < bookings.length - 1 ? '<span class="absolute top-4 left-4 -ml-px h-full w-px bg-slate-100" aria-hidden="true"></span>' : ''}
                <div class="relative flex space-x-3">
                    <div>
                        <span class="h-8 w-8 rounded-full ${iconColor(b.status_booking)} flex items-center justify-center ring-8 ring-white">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </span>
                    </div>
                    <div class="flex-1 min-w-0 pt-1.5 flex justify-between space-x-4">
                        <div>
                            <p class="text-sm text-slate-600">
                                Booking oleh <span class="font-semibold text-slate-900">${b.nama}</span>
                                untuk <span class="font-medium text-indigo-600">Kamar ${b.nomor_kamar}</span>
                            </p>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="text-xs px-2 py-0.5 rounded-full font-medium ${badgeColor(b.status_booking)}">
                                    ${b.status_booking.charAt(0).toUpperCase() + b.status_booking.slice(1)}
                                </span>
                                ${b.jumlah_dibayar ? `<span class="text-xs text-slate-400">· Rp ${Number(b.jumlah_dibayar).toLocaleString('id-ID')} (${b.status_pembayaran ?? ''})</span>` : ''}
                            </div>
                        </div>
                        <div class="text-right text-xs whitespace-nowrap text-slate-400">
                            <time class="time-ago" data-datetime="${b.iso}">${timeAgo(b.iso)}</time>
                        </div>
                    </div>
                </div>
            </div>
        </li>
    `).join('');
            }

            // ── POLLING AJAX setiap 30 detik ─────────────────────────────────
            function pollAktivitas() {
                fetch('/dashboard/aktivitas', {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(r => r.json())
                    .then(data => renderAktivitas(data))
                    .catch(err => console.error('Polling aktivitas gagal:', err));
            }

            // Update time-ago setiap 30 detik tanpa fetch
            function updateTimeAgo() {
                document.querySelectorAll('.time-ago').forEach(el => {
                    const iso = el.getAttribute('data-datetime');
                    if (iso) el.innerText = timeAgo(iso);
                });
            }

            pollAktivitas();
            setInterval(pollAktivitas, 30000); // Fetch data baru setiap 30 detik
            setInterval(updateTimeAgo, 30000); // Update label waktu setiap 30 detik

        });
    </script>
@endpush
