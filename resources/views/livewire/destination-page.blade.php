<section>
    <div class="relative h-[50vh] bg-cover bg-top"
        style="background-image: url('{{ asset('assets/hero-tugu-zapin.png') }}')">
        <div class="absolute inset-0 bg-black/50"></div>
        <div class="relative z-10 flex items-center justify-center h-full">
            <h1 class="text-white text-4xl md:text-6xl font-bold">
                Destinations
            </h1>
        </div>
    </div>

    <div class="max-w-6xl mx-auto px-6 py-8">
        <input type="text" wire:model.live="search" placeholder="Search destinations..."
            class="w-full p-3 rounded-lg border focus:ring focus:ring-primary-500">
    </div>

    <!-- Grid -->
    <div class="max-w-6xl mx-auto px-6 pb-16 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach ($destinations as $item)
            <div class="relative rounded-xl overflow-hidden shadow-lg group h-64">
                <img src="{{ Storage::disk('public_uploads')->url('uploads/' . $item->image) }}"
                    alt="{{ $item->name }}"
                    class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                <div class="absolute inset-0 bg-black/50"></div>
                <div class="relative z-10 flex flex-col justify-end h-full p-6 text-white">
                    <h3 class="text-2xl font-bold">{{ $item->name }}</h3>
                    <p class="text-sm">{{ $item->location }}</p>
                    <a href="{{ route('destination.detail', $item->id) }}"
                        class="text-sm font-medium text-blue-400 hover:text-blue-300 transition">
                        Selengkapnya →
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</section>
