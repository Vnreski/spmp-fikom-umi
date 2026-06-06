<x-app-layout>

<div class="max-w-3xl mx-auto py-8 px-6">

    <div class="bg-white rounded-xl shadow-lg overflow-hidden">

        <div class="bg-yellow-500 px-6 py-4">

            <h1 class="text-2xl font-bold text-white">
                Edit Data Dosen
            </h1>

        </div>

        <div class="p-6">

            <form action="{{ route('dosen.update',$dosen->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="mb-5">

                    <label class="block font-semibold mb-2">
                        Nama Dosen
                    </label>

                    <input
                        type="text"
                        name="nama_dosen"
                        value="{{ $dosen->nama_dosen }}"
                        class="w-full border rounded-lg px-4 py-3"
                        required>

                </div>

                <div class="mb-5">

                    <label class="block font-semibold mb-2">
                        NIDN
                    </label>

                    <input
                        type="text"
                        name="nidn"
                        value="{{ $dosen->nidn }}"
                        class="w-full border rounded-lg px-4 py-3"
                        required>

                </div>

                <div class="flex gap-3">

                    <button
                        type="submit"
                        class="bg-yellow-500 hover:bg-yellow-600 text-white px-5 py-3 rounded-lg">

                        Update

                    </button>

                    <a href="{{ route('dosen.index') }}"
                       class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-3 rounded-lg">

                        Kembali

                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

</x-app-layout>