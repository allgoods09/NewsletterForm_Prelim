<div class="max-w-md mx-4 mt-8">
    @if($successMessage)
        <div class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 p-3 rounded mb-4 shadow-sm" id="success-message">
            {{ $successMessage }}
        </div>
    @endif

    <form wire:submit.prevent="subscribe" class="space-y-5">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
            <input 
                type="text" 
                wire:model.live.debounce.1000ms="name" 
                autocomplete="name" 
                placeholder="Enter your name"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400 outline-none transition"
            >
            @error('name')
                <span class="text-rose-600 text-xs">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
            <input 
                type="email" 
                wire:model.live.debounce.1000ms="email" 
                placeholder="Enter your email"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400 outline-none transition"
            >
            @error('email')
                <span class="text-rose-600 text-xs">{{ $message }}</span>
            @enderror
        </div>

        <button 
            type="submit" 
            class="w-full bg-indigo-500 text-white font-semibold py-2 rounded-lg shadow hover:bg-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-400 transition"
        >
            Subscribe Now
        </button>
    </form>
</div>

<script>
    window.addEventListener('clear-message', () => {
        setTimeout(() => {
            document.getElementById('success-message')?.remove();
        }, 5000)
    })
</script>