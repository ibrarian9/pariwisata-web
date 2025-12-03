<div>
    <!-- Hero Section -->
    <div class="relative h-[50vh] bg-cover bg-top"
        style="background-image: url('{{ asset('assets/hero-tugu-zapin.png') }}');">
        <div class="absolute inset-0 bg-black/50"></div>
        <div class="relative z-10 flex ms-10 justify-center items-center h-full">
            <h1 class="text-white text-4xl md:text-6xl font-bold">Tentang Kami</h1>
        </div>
    </div>
    
    <div class="max-w-7xl mx-auto px-6 md:px-12 py-16 grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
        <div>
            <h2 class="text-3xl font-bold text-gray-800 mb-6">About Riau</h2>
            <p class="text-gray-600 leading-relaxed mb-4 text-justify">
                Riau adalah provinsi di Indonesia bagian tengah pulau Sumatera yang berbatasan dengan Selat Malaka dan
                memiliki budaya Melayu yang kuat.
            </p>
            <p class="text-gray-600 leading-relaxed text-justify">
                Ibu kotanya adalah Pekanbaru, dan provinsi ini merupakan wilayah
                strategis di jalur perdagangan internasional serta kaya akan sumber daya alam seperti minyak bumi, gas
                alam, dan perkebunan. Riau memiliki sejarah perjuangan untuk menjadi provinsi mandiri, yang diresmikan
                pada 7 Agustus 1957.
            </p>
        </div>
        <div>
            <img src="{{ asset('assets/riau-scaled.jpg') }}" alt="Tentang Kami"
                class="rounded-xl shadow-lg w-full object-cover h-[400px]">
        </div>
    </div>

    <div class="relative z-10 flex items-center justify-center h-full mb-6">
        <img src="{{ asset('assets/Icon-tour.png') }}" alt="Icon Tour">
    </div>

</div>
