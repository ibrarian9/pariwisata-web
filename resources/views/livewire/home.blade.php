<div>
    <section class="relative bg-top bg-cover h-[90vh]"
        style="background-image: url({{ asset('assets/hero-tugu-zapin.png') }});">

        <div class="absolute inset-0 bg-black/50"></div>

        <div class="relative z-10 flex flex-col justify-center h-full text-white px-6 md:px-20">
            <h1 class="text-4xl md:text-6xl font-bold mb-4 max-w-2xl">
                Discover Your Next Adventure
            </h1>
            <p class="text-lg md:text-xl mb-8 max-w-2xl">
                Explore breathtaking destinations, create unforgettable memories, and experience the world like never
                before.
            </p>
            <a href="#destinations"
                class="w-fit px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-lg transition">
                Explore Now
            </a>
        </div>
    </section>

    <section id="destinations" class="py-16 bg-gray-100">
        <div class="max-w-7xl mx-auto px-6 md:px-12">
            <!-- Title -->
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800">Top Destinations</h2>
                <p class="mt-3 text-gray-600">Explore the most popular destinations in Riau</p>
            </div>

            <!-- Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($destination as $item)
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

</div>
