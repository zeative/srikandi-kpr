<x-dashboard title="Dashboard">
    <section class="flex flex-col gap-7">
        <div class="grid grid-cols-[repeat(auto-fit,minmax(250px,1fr))] gap-4">
            <div class="flex flex-col justify-between gap-2 bg-white p-6 border rounded">
                <h2 class="font-semibold text-[15px] text-gray-400 uppercase">Total Nasabah</h2>
                <p class="text-3xl font-bold text-blue-500">{{ $totalNasabah }}</p>
            </div>

            <div class="flex flex-col justify-between gap-2 bg-white p-6 border rounded">
                <h2 class="font-semibold text-[15px] text-gray-400 uppercase">Total Admin</h2>
                <p class="text-3xl font-bold text-blue-500">{{ $totalAdmin }}</p>
            </div>

            <div class="flex flex-col justify-between gap-2 bg-white p-6 border rounded">
                <h2 class="font-semibold text-[15px] text-gray-400 uppercase">Total Pengajuan</h2>
                <p class="text-3xl font-bold text-green-500">{{ $totalPengajuan }}</p>
            </div>

            <div class="flex flex-col justify-between gap-2 bg-white p-6 border rounded">
                <h2 class="font-semibold text-[15px] text-gray-400 uppercase">Pengajuan Baru</h2>
                <p class="text-3xl font-bold text-yellow-500">{{ $pengajuanBaru }}</p>
            </div>

            <div class="flex flex-col justify-between gap-2 bg-white p-6 border rounded">
                <h2 class="font-semibold text-[15px] text-gray-400 uppercase">Pengajuan Berhasil</h2>
                <p class="text-3xl font-bold text-green-500">{{ $pengajuanBerhasil }}</p>
            </div>

            <div class="flex flex-col justify-between gap-2 bg-white p-6 border rounded">
                <h2 class="font-semibold text-[15px] text-gray-400 uppercase">Pengajuan Ditolak</h2>
                <p class="text-3xl font-bold text-red-500">{{ $pengajuanDitolak }}</p>
            </div>

            <div class="flex flex-col justify-between gap-2 bg-white p-6 border rounded">
                <h2 class="font-semibold text-[15px] text-gray-400 uppercase">Pengajuan (Karyawan)</h2>
                <p class="text-3xl font-bold text-blue-500">{{ $nasabahKaryawan }}</p>
            </div>

            <div class="flex flex-col justify-between gap-2 bg-white p-6 border rounded">
                <h2 class="font-semibold text-[15px] text-gray-400 uppercase">Pengajuan (Wirausaha)</h2>
                <p class="text-3xl font-bold text-yellow-500">{{ $nasabahWirausaha }}</p>
            </div>
        </div>

        <section class="flex flex-col gap-7">
            <div class="grid grid-cols-[repeat(auto-fit,minmax(350px,1fr))] gap-4">
                <div class="flex flex-col justify-between gap-2 bg-white p-6 border rounded">
                    <h2 class="font-semibold text-[15px] text-gray-400 uppercase">Total Nasabah</h2>
                    <canvas id="nasabahChart"></canvas>
                </div>

                <div class="flex flex-col justify-between gap-2 bg-white p-6 border rounded">
                    <h2 class="font-semibold text-[15px] text-gray-400 uppercase">Status Pengajuan</h2>
                    <canvas id="statusChart"></canvas>
                </div>

                <div class="flex flex-col justify-between gap-2 bg-white p-6 border rounded">
                    <h2 class="font-semibold text-[15px] text-gray-400 uppercase">Jenis Pengajuan</h2>
                    <canvas id="jenisChart"></canvas>
                </div>

                <div class="flex flex-col justify-between gap-2 bg-white p-6 border rounded">
                    <h2 class="font-semibold text-[15px] text-gray-400 uppercase">Proporsi Status Pengajuan</h2>
                    <canvas id="statusProportionChart"></canvas>
                </div>

                <div class="flex flex-col justify-between gap-2 bg-white p-6 border rounded">
                    <h2 class="font-semibold text-[15px] text-gray-400 uppercase">Pengajuan per Kategori</h2>
                    <canvas id="kategoriChart"></canvas>
                </div>
            </div>
        </section>
    </section>
</x-dashboard>

<script>
    const nasabahChart = new Chart(document.getElementById('nasabahChart'), {
        type: 'doughnut',
        data: {
            labels: ['Nasabah', 'Non Nasabah'],
            datasets: [{
                label: 'Total Nasabah',
                data: [{{ $totalNasabah }}, 1000],
                backgroundColor: ['#4CAF50', '#FFC107'],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                },
                tooltip: {
                    enabled: true,
                }
            }
        }
    });

    const statusChart = new Chart(document.getElementById('statusChart'), {
        type: 'bar',
        data: {
            labels: ['Pending', 'Approved', 'Rejected', 'Returned'],
            datasets: [{
                label: 'Status Pengajuan',
                data: [{{ $pengajuanBaru }}, {{ $pengajuanBerhasil }}, {{ $pengajuanDitolak }},
                    {{ $pengajuanDikembalikan }}
                ],
                backgroundColor: '#4CAF50',
                borderColor: '#4CAF50',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false,
                },
                tooltip: {
                    enabled: true,
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    const jenisChart = new Chart(document.getElementById('jenisChart'), {
        type: 'pie',
        data: {
            labels: ['Karyawan', 'Wirausaha'],
            datasets: [{
                label: 'Jenis Pengajuan',
                data: [{{ $nasabahKaryawan }}, {{ $nasabahWirausaha }}],
                backgroundColor: ['#FF5733', '#FFBF00'],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                },
                tooltip: {
                    enabled: true,
                }
            }
        }
    });

    const statusProportionChart = new Chart(document.getElementById('statusProportionChart'), {
        type: 'pie',
        data: {
            labels: ['Pending', 'Approved', 'Rejected', 'Returned'],
            datasets: [{
                label: 'Proporsi Status Pengajuan',
                data: [{{ $pengajuanBaru }}, {{ $pengajuanBerhasil }}, {{ $pengajuanDitolak }},
                    {{ $pengajuanDikembalikan }}
                ],
                backgroundColor: ['#FF7F50', '#4CAF50', '#FF6347', '#FF9A8B'],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                },
                tooltip: {
                    enabled: true,
                }
            }
        }
    });

    const kategoriChart = new Chart(document.getElementById('kategoriChart'), {
        type: 'bar',
        data: {
            labels: ['Karyawan', 'Wirausaha'],
            datasets: [{
                label: 'Pengajuan per Kategori',
                data: [{{ $nasabahKaryawan }}, {{ $nasabahWirausaha }}],
                backgroundColor: ['#FF5733', '#FFBF00'],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            indexAxis: 'y',
            plugins: {
                legend: {
                    display: false,
                },
                tooltip: {
                    enabled: true,
                }
            },
            scales: {
                x: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
