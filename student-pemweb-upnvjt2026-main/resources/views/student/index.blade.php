<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIAkad: Sistem Informasi Akademik</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-gray-100 min-h-screen">

    <div x-data="{
        openCreate: false,
        openEdit: false,
        student: { id: '', name: '', email: '', prodi: '', angkatan: '', status: '', no_hp: '' }
    }">

        <div class="max-w-7xl mx-auto py-10 px-6">

            <div class="flex items-center justify-between mb-8">
                <div>
                    <h1 class="text-4xl font-bold text-gray-800">SIAkad</h1>
                    <p class="text-gray-500 mt-2">Sistem Informasi Akademik</p>
                </div>

                <button
                    @click="openCreate = true"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg font-semibold transition shadow-lg shadow-blue-200">
                    + Add Student
                </button>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-10">
                <div class="overflow-x-auto">
                    <div class="min-w-[1100px]">
                        <div class="grid grid-cols-7 bg-gray-50 border-b px-6 py-4 font-bold text-gray-600 text-xs uppercase tracking-wider">
                            <div>Name</div>
                            <div>Email</div>
                            <div>Program Studi</div>
                            <div class="text-center">Angkatan</div>
                            <div class="text-center">Status</div>
                            <div>No. HP</div>
                            <div class="text-center">Action</div>
                        </div>

                        @forelse($students as $student)
                            <div class="grid grid-cols-7 items-center px-6 py-4 border-b hover:bg-blue-50/30 transition text-sm text-gray-700">
                                <div class="font-semibold text-gray-800">{{ $student->name }}</div>
                                <div class="truncate pr-4 text-gray-500">{{ $student->email }}</div>
                                <div>{{ $student->prodi ?? '-' }}</div>
                                <div class="text-center">{{ $student->angkatan ?? '-' }}</div>
                                <div class="flex justify-center">
                                    <span class="px-3 py-1 rounded-full text-xs font-medium 
                                        {{ ($student->status ?? '') == 'Aktif' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                        {{ $student->status ?? 'Non-Aktif' }}
                                    </span>
                                </div>
                                <div>{{ $student->no_hp ?? '-' }}</div>

                                <div class="flex justify-center gap-2">
                                    <button
                                        @click="
                                            openEdit = true;
                                            student.id = '{{ $student->id }}';
                                            student.name = '{{ $student->name }}';
                                            student.email = '{{ $student->email }}';
                                            student.prodi = '{{ $student->prodi }}';
                                            student.angkatan = '{{ $student->angkatan }}';
                                            student.status = '{{ $student->status }}';
                                            student.no_hp = '{{ $student->no_hp }}';"
                                        class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1.5 rounded-md text-xs font-bold transition">
                                        Ubah Data
                                    </button>

                                    <form action="{{ route('student.destroy', $student->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-md text-xs font-bold transition">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="p-10 text-center text-gray-400 text-sm">Belum ada data mahasiswa.</div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <h2 class="text-md font-bold mb-4 text-gray-700 text-center">Jumlah Mahasiswa Tiap Prodi</h2>
                    <canvas id="chartProdi"></canvas>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <h2 class="text-md font-bold mb-4 text-gray-700 text-center">Jumlah Mahasiswa Tiap Angkatan</h2>
                    <canvas id="chartAngkatan"></canvas>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <h2 class="text-md font-bold mb-4 text-gray-700 text-center">Jumlah Mahasiswa Lulus Tiap Angkatan</h2>
                    <canvas id="chartLulus"></canvas>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <h2 class="text-md font-bold mb-4 text-gray-700 text-center">Status Mahasiswa</h2>
                    <div class="flex justify-center" style="max-height: 250px;">
                        <canvas id="chartStatus"></canvas>
                    </div>
                </div>

            </div>

            {{-- Include Form Modal --}}
            @include('student.form')

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const blueColor = '#3b82f6';
            const lightBlue = '#93c5fd';

            // 1. Chart Prodi
            new Chart(document.getElementById('chartProdi'), {
                type: 'bar',
                data: {
                    labels: @json($labels),
                    datasets: [{
                        label: 'Jumlah Mahasiswa',
                        data: @json($data),
                        backgroundColor: blueColor,
                        borderRadius: 5
                    }]
                }
            });

            // 2. Chart Angkatan
            new Chart(document.getElementById('chartAngkatan'), {
                type: 'line',
                data: {
                    labels: @json($angkatanLabels),
                    datasets: [{
                        label: 'Jumlah Mahasiswa',
                        data: @json($angkatanTotals),
                        borderColor: blueColor,
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        fill: true,
                        tension: 0.4
                    }]
                }
            });

            // 3. Chart Lulus
            new Chart(document.getElementById('chartLulus'), {
                type: 'bar',
                data: {
                    labels: @json($lulusLabels),
                    datasets: [{
                        label: 'Mahasiswa Lulus',
                        data: @json($lulusTotals),
                        backgroundColor: lightBlue,
                        borderRadius: 5
                    }]
                }
            });

            // 4. Chart Status
            new Chart(document.getElementById('chartStatus'), {

                type: 'pie',

                data: {

                    labels: @json($statusLabels),

                    datasets: [{

                        label: 'Status Mahasiswa',

                        data: @json($statusTotals)

                    }]
                },

                options: {
                    responsive: true
                }

            });
            
        });
    </script>
</body>
</html>