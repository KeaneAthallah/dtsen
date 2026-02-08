<div x-show="{{ $show }}" x-transition.opacity
    class="fixed inset-0 bg-white bg-opacity-90 flex flex-col items-center justify-center z-50">
    <div class="animate-spin h-14 w-14 border-4 border-blue-500 border-t-transparent rounded-full"></div>
    <p class="mt-4 text-gray-700 font-semibold text-lg">
        {{ $message ?? 'Loading...' }}
    </p>
</div>
