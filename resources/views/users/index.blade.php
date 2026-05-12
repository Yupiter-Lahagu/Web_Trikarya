<x-app-layout>
    <div class="p-6 bg-gray-100 min-h-screen">

        <!-- HEADER -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">
                👤 Data Users
            </h1>

            <a href="{{ route('users.create') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow">
                + Tambah User
            </a>
        </div>

        <!-- TABLE CARD -->
        <div class="bg-white shadow-lg rounded-xl overflow-hidden">

            <table class="w-full text-sm text-left">

                <thead class="bg-gray-200 text-gray-700 uppercase text-xs">
                    <tr>
                        <th class="p-3">Nama</th>
                        <th>Email</th>
                        <th>Level</th>
                        <th>Phone</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($users as $user)
                    <tr class="border-b hover:bg-gray-50 transition">

                        <!-- Nama -->
                        <td class="p-3 font-medium text-gray-800">
                            {{ $user->name }}
                        </td>

                        <!-- Email -->
                        <td class="text-gray-600">
                            {{ $user->email }}
                        </td>

                        <!-- LEVEL BADGE -->
                        <td>
                            @if($user->level == 'admin')
                                <span class="px-2 py-1 text-xs bg-red-100 text-red-700 rounded-full">Admin</span>
                            @elseif($user->level == 'guru')
                                <span class="px-2 py-1 text-xs bg-blue-100 text-blue-700 rounded-full">Guru</span>
                            @else
                                <span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded-full">Siswa</span>
                            @endif
                        </td>

                        <!-- PHONE -->
                        <td class="text-gray-600">
                            {{ $user->phone ?? '-' }}
                        </td>

                        <!-- ACTION -->
                        <td class="text-center space-x-2">

                            <a href="{{ route('users.show', $user->id) }}"
                               class="text-green-600 hover:underline">
                                View
                            </a>

                            <a href="{{ route('users.edit', $user->id) }}"
                               class="text-blue-600 hover:underline">
                                Edit
                            </a>

                            <form action="{{ route('users.destroy', $user->id) }}"
                                  method="POST"
                                  class="inline">

                                @csrf
                                @method('DELETE')

                                <button onclick="return confirm('Hapus user ini?')"
                                        class="text-red-600 hover:underline">
                                    Delete
                                </button>

                            </form>

                        </td>

                    </tr>
                    @endforeach

                </tbody>

            </table>

        </div>

    </div>
</x-app-layout>