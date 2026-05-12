<x-app-layout>
<div class="p-6 max-w-2xl mx-auto">

    <h1 class="text-2xl font-bold mb-4">➕ Tambah User</h1>

    <form action="{{ route('users.store') }}" method="POST" class="bg-white p-6 rounded-lg shadow space-y-4">

        @csrf

        <input type="text" name="name" placeholder="Nama"
               class="w-full border p-2 rounded">

        <input type="email" name="email" placeholder="Email"
               class="w-full border p-2 rounded">

        <input type="password" name="password" placeholder="Password"
               class="w-full border p-2 rounded">

        <select name="level" class="w-full border p-2 rounded">
            <option value="admin">Admin</option>
            <option value="guru">Guru</option>
            <option value="siswa">Siswa</option>
        </select>

        <input type="text" name="phone" placeholder="Phone"
               class="w-full border p-2 rounded">

        <textarea name="alamat" placeholder="Alamat"
                  class="w-full border p-2 rounded"></textarea>

        <button class="bg-blue-600 text-white px-4 py-2 rounded">
            Simpan
        </button>

    </form>

</div>
</x-app-layout>