  <div>
      <div class="relative h-[50vh] bg-cover bg-center"
          style="background-image: url('{{ Storage::disk('public')->url($destination->image) }}');">
          <div class="absolute inset-0 bg-black/50"></div>
          <div class="relative z-10 ms-10 flex justify-center items-center h-full">
              <h1 class="text-white text-4xl md:text-6xl font-bold">
                  {{ $destination->name }}
              </h1>
          </div>
      </div>

      <div class="max-w-6xl mx-auto px-6 py-12">
          {{-- Gallery --}}
          <div class="relative w-full overflow-hidden pb-12 group">
              <div class="gallery-scroll flex gap-6 animate-scroll group-hover:animate-scroll-reverse">
                  @if ($destination->gallery != null) 
                      @foreach ($destination->gallery as $image)
                      <div class="relative flex-shrink-0 w-80 h-64 overflow-hidden rounded-xl shadow-md group/item">
                          <img src="{{ Storage::disk('public')->url($image['url']) }}"
                               alt="Gallery {{ $destination->name }}"
                              class="w-full h-full object-cover group-hover/item:scale-110 transition-transform duration-500">
                      </div>
                  @endforeach
                  @endif  
              </div>
          </div>


          <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
              {{-- Bagian Kiri --}}
              <div class="lg:col-span-2 space-y-8">
                  {{-- Penjelasan/Sejarah --}}
                  <section class="prose">
                      {!! $destination->description !!}
                  </section>

                  {{-- Map --}}
                  <section>
                      <h2 class="text-2xl font-semibold text-gray-700 mb-4">Peta Lokasi</h2>
                      <div class="overflow-hidden rounded-xl shadow-md">
                          <iframe src="{{ $destination->map }}" width="100%" height="400" style="border:0;"
                              allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                          </iframe>
                      </div>
                  </section>

              </div>

              {{-- Bagian Kanan (Info Pengunjung) --}}
              <aside class="h-fit bg-white rounded-xl shadow-lg p-6 space-y-6">
                  <h2 class="text-2xl font-bold text-gray-800 border-b pb-3">Info Pengunjung</h2>

                  <div class="space-y-4">
                      <div>
                          <h3 class="text-sm font-medium text-gray-500">Harga Tiket</h3>
                          <div class="text-gray-800 prose">{!! $destination->ticket_price !!}</div>
                      </div>

                      <div>
                          <h3 class="text-sm font-medium text-gray-500 mb-[20px]">Jam Buka</h3>
                          <p class="font-semibold text-gray-800">{{ $destination->opening_hours }}</p>
                      </div>

                      <div>
                          <h3 class="text-sm font-medium text-gray-500">Fasilitas</h3>
                          <div class="text-gray-800 prose">{!! $destination->facilities !!}</div>
                      </div>

                      <div class="pt-4">
                          <a href="https://wa.me/{{ $destination->whatsapp }}" target="_blank"
                              class="flex items-center justify-center gap-2 bg-green-500 hover:bg-green-600 text-white font-medium px-4 py-2 rounded-lg transition">
                              <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="w-5 h-5"
                                  viewBox="0 0 24 24">
                                  <path
                                      d="M20 3.5A10.5 10.5 0 1 0 3.5 20c.3 0 .6 0 .9-.1l1.9.5-1.1-1.8c-.7-1.2-.4-2.7.7-3.6a2.6 2.6 0 0 1 2.5-.4l1.2.4c.5.2 1 .1 1.4-.3l1-1c.5-.5.6-1.2.3-1.8l-.4-1.2a2.6 2.6 0 0 1 .4-2.5c.9-1.1 2.4-1.4 3.6-.7l1.8 1.1-.5-1.9c0-.3.1-.6.1-.9A10.5 10.5 0 0 0 20 3.5z" />
                              </svg>
                              Hubungi via WhatsApp
                          </a>
                      </div>
                  </div>
              </aside>
          </div>
      </div>
  </div>
