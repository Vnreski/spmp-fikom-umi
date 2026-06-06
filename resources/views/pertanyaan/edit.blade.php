<!DOCTYPE html>
<html>
<head>
    <title>Edit Pertanyaan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-3xl mx-auto mt-10">

    <div class="bg-white shadow-lg rounded-xl p-6">

        <h1 class="text-2xl font-bold mb-6">
            Edit Pertanyaan
        </h1>

        <form action="/admin/pertanyaan/{{ $pertanyaan->id }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="mb-4">

                <label class="block mb-2 font-semibold">
                    Pertanyaan
                </label>

                <textarea
                    name="pertanyaan"
                    rows="4"
                    class="w-full border rounded-lg p-3"
                    required>{{ $pertanyaan->pertanyaan }}</textarea>

            </div>

            <div class="flex gap-3">

                <button
                    class="bg-yellow-500 text-white px-5 py-2 rounded-lg">
                    Update
                </button>

                <a href="/admin/pertanyaan"
                    class="bg-gray-500 text-white px-5 py-2 rounded-lg">
                    Kembali
                </a>

            </div>

        </form>

    </div>

</div>

</body>
</html>