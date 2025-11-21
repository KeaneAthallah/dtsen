<div x-data="{ show: false }" x-init="setTimeout(() => show = true, 100)"
    class="min-h-[75vh] bg-gray-50 flex flex-col items-center justify-center p-6 text-center text-gray-800">

    <div x-show="show" x-transition:enter="transition ease-out duration-700"
        x-transition:enter-start="opacity-0 translate-y-6 scale-90"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        class="bg-white shadow-xl rounded-3xl p-10 max-w-lg w-full border border-gray-200">

        <h1 class="text-4xl font-extrabold text-indigo-600 mb-4 tracking-wide">
            🚧 Under Development
        </h1>

        <p class="text-gray-600 mb-8 leading-relaxed">
            We’re currently building something awesome.<br>
            Please check back soon!
        </p>

        <!-- Cool Loader -->
        <div class="relative mx-auto w-24 h-12">
            <div class="absolute inset-0 flex space-x-2 justify-center items-center">
                <div class="w-3 h-3 bg-indigo-500 rounded-full animate-bounce"></div>
                <div class="w-3 h-3 bg-indigo-400 rounded-full animate-bounce delay-150"></div>
                <div class="w-3 h-3 bg-indigo-300 rounded-full animate-bounce delay-300"></div>
            </div>
        </div>

        <!-- Typing animation -->
        <div
            class="mt-6 text-indigo-500 font-mono text-sm overflow-hidden whitespace-nowrap border-r-2 border-indigo-500 w-fit mx-auto animate-typing">
            <span>&lt;loading new features... /&gt;</span>
        </div>
    </div>
</div>

<!-- Extra Animations -->
<style>
    @keyframes typing {
        from {
            width: 0;
        }

        to {
            width: 100%;
        }
    }

    .animate-typing {
        width: 0;
        animation: typing 2.5s steps(30, end) infinite alternate;
    }
</style>
