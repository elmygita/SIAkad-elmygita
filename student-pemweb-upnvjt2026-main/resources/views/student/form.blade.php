<div x-show="openCreate" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 px-4" x-cloak>
    <div class="bg-white rounded-2xl shadow-xl max-w-lg w-full p-8" @click.away="openCreate = false">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Add New Student</h2>
        <form action="{{ route('student.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700">Full Name</label>
                <input type="text" name="name" class="w-full mt-1 p-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Email Address</label>
                <input type="email" name="email" class="w-full mt-1 p-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none" required>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Program Studi</label>
                    <select name="prodi" class="w-full mt-1 p-2 border rounded-lg outline-none">
                        <option>Informatika</option>
                        <option>Sistem Informasi</option>
                        <option>Sains Data</option>
                        <option>Bisnis Digital</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Angkatan</label>
                    <input type="number" name="angkatan" placeholder="2024" class="w-full mt-1 p-2 border rounded-lg outline-none">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Status</label>
                    <select name="status" class="w-full mt-1 p-2 border rounded-lg outline-none">
                        <option value="Aktif">Aktif</option>
                        <option value="Non-Aktif">Non-Aktif</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">No. Handphone</label>
                    <input type="text" name="no_hp" class="w-full mt-1 p-2 border rounded-lg outline-none">
                </div>
            </div>
            <div class="flex justify-end gap-3 mt-6">
                <button type="button" @click="openCreate = false" class="px-4 py-2 text-gray-500 hover:text-gray-700">Cancel</button>
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-bold">Save Student</button>
            </div>
        </form>
    </div>
</div>

<div x-show="openEdit" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 px-4" x-cloak>
    <div class="bg-white rounded-2xl shadow-xl max-w-lg w-full p-8" @click.away="openEdit = false">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Edit Student</h2>
        <form :action="`{{ url('student') }}/${student.id}`" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-medium text-gray-700">Full Name</label>
                <input type="text" name="name" x-model="student.name" class="w-full mt-1 p-2 border rounded-lg outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Email Address</label>
                <input type="email" name="email" x-model="student.email" class="w-full mt-1 p-2 border rounded-lg outline-none">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Program Studi</label>
                    <select name="prodi" x-model="student.prodi" class="w-full mt-1 p-2 border rounded-lg outline-none">
                        <option>Informatika</option>
                        <option>Sistem Informasi</option>
                        <option>Sains Data</option>
                        <option>Bisnis Digital</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Angkatan</label>
                    <input type="number" name="angkatan" x-model="student.angkatan" class="w-full mt-1 p-2 border rounded-lg outline-none">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Status</label>
                    <select name="status" x-model="student.status" class="w-full mt-1 p-2 border rounded-lg outline-none">
                        <option value="Aktif">Aktif</option>
                        <option value="Non-Aktif">Non-Aktif</option>
                        <option value="Lulus">Lulus</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">No. Handphone</label>
                    <input type="text" name="no_hp" x-model="student.no_hp" class="w-full mt-1 p-2 border rounded-lg outline-none">
                </div>
            </div>
            <div class="flex justify-end gap-3 mt-6">
                <button type="button" @click="openEdit = false" class="px-4 py-2 text-gray-500 hover:text-gray-700">Cancel</button>
                <button type="submit" class="bg-yellow-500 text-white px-6 py-2 rounded-lg font-bold">Update Data</button>
            </div>
        </form>
    </div>
</div>