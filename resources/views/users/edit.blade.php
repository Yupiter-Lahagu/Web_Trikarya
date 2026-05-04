<x-app-layout>
<div class="p-6 max-w-2xl mx-auto">

    <h1 class="text-2xl font-bold mb-4">✏️ Edit User</h1>

    <form action="{{ route('users.update', $user->id) }}" method="POST"
          class="bg-white p-6 rounded-lg shadow space-y-4">

        @csrf
        @method('PUT')

        <input type="text" name="name" value="{{ $user->name }}"
               class="w-full border p-2 rounded">

        <input type="email" name="email" value="{{ $user->email }}"
               class="w-full border p-2 rounded">

        <select name="level" class="w-full border p-2 rounded">
            <option value="admin" {{ $user->level == 'admin' ? 'selected' : '' }}>Admin</option>
            <option value="guru" {{ $user->level == 'guru' ? 'selected' : '' }}>Guru</option>
            <option value="siswa" {{ $user->level == 'siswa' ? 'selected' : '' }}>Siswa</option>
        </select>

        <input type="text" name="phone" value="{{ $user->phone }}"
               class="w-full border p-2 rounded">

        <textarea name="alamat"
                  class="w-full border p-2 rounded">{{ $user->alamat }}</textarea>

        <button class="bg-green-600 text-white px-4 py-2 rounded">
            Update
        </button>

    </form>

</div>
</x-app-layout>