<div class="w-full max-w-md mx-auto bg-white shadow rounded-xl p-6">
    <h2 class="text-xl font-bold mb-4">Import Family Data (CSV)</h2>

    @if (session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-red-100 text-red-800 p-3 rounded mb-4">
            <ul class="list-disc ml-4">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ $action }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label class="block text-sm font-medium mb-2">Choose CSV File</label>

        <input type="file" name="file" accept=".csv, .txt, .xlsx"
            class="block w-full text-sm border rounded p-2 mb-4" required>

        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded">
            Upload CSV
        </button>
    </form>
</div>
