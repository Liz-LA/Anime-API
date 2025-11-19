<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AnimeCards - Por Categorías</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <style>
    .loading {
      display: inline-block;
      width: 20px;
      height: 20px;
      border: 3px solid rgba(59, 130, 246, 0.3);
      border-radius: 50%;
      border-top-color: #3b82f6;
      animation: spin 1s ease-in-out infinite;
    }

    @keyframes spin {
      to {
        transform: rotate(360deg);
      }
    }

    .modal {
      display: none;
      position: fixed;
      z-index: 50;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      overflow: auto;
      background-color: rgba(0, 0, 0, 0.7);
      animation: fadeIn 0.3s;
    }

    .modal.active {
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .modal-content {
      background-color: #fefefe;
      margin: auto;
      border-radius: 1rem;
      width: 90%;
      max-width: 800px;
      max-height: 90vh;
      overflow-y: auto;
      animation: slideIn 0.3s;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
      }

      to {
        opacity: 1;
      }
    }

    @keyframes slideIn {
      from {
        transform: translateY(-50px);
        opacity: 0;
      }

      to {
        transform: translateY(0);
        opacity: 1;
      }
    }

    .synopsis {
      max-height: 300px;
      overflow-y: auto;
    }

    .synopsis::-webkit-scrollbar {
      width: 8px;
    }

    .synopsis::-webkit-scrollbar-track {
      background: #f1f1f1;
      border-radius: 10px;
    }

    .synopsis::-webkit-scrollbar-thumb {
      background: #888;
      border-radius: 10px;
    }

    .synopsis::-webkit-scrollbar-thumb:hover {
      background: #555;
    }
  </style>
</head>

<body class="bg-gray-100">
  <div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="text-center mb-8">
      <h1 class="text-5xl font-bold text-gray-800 mb-2">AnimeCards</h1>
      <p class="text-gray-600 text-lg">
        Explorando <span class="font-bold text-blue-600">{{ $totalAnimes }}</span> animes del Top
      </p>
    </div>

    <!-- Navegación rápida de categorías -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8 sticky top-0 z-10">
      <h3 class="text-lg font-semibold mb-3 text-gray-700">Ir a categoría:</h3>
      <div class="flex flex-wrap gap-2">
        @foreach ($categorias as $categoria => $animes)
        <a href="#{{ str_replace(' ', '-', strtolower($categoria)) }}"
          class="px-4 py-2 bg-blue-500 text-white rounded-full hover:bg-blue-600 transition-colors duration-200 text-sm">
          {{ $categoria }} ({{ count($animes) }})
        </a>
        @endforeach
      </div>
    </div>

    <!-- Secciones por categoría -->
    @foreach ($categorias as $categoria => $animes)
    <div class="mb-12" id="{{ str_replace(' ', '-', strtolower($categoria)) }}">
      <div class="flex items-center justify-between mb-6">
        <h2 class="text-3xl font-bold text-gray-700 border-b-4 border-blue-500 inline-block pb-2">
          {{ $categoria }}
          <span class="text-lg text-gray-500 ml-2">({{ count($animes) }})</span>
        </h2>
        <a href="#" class="text-blue-500 hover:text-blue-700 text-sm">↑ Subir</a>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">
        @foreach ($animes as $index => $anime)
        <div class="bg-white rounded-lg shadow-md overflow-hidden transition-all duration-300 hover:scale-105 hover:shadow-xl">
          <!-- Imagen clickeable -->
          <div class="relative overflow-hidden h-64 cursor-pointer" onclick="openModal('modal-{{ $categoria }}-{{ $index }}')">
            <img src="{{ $anime['image'] }}"
              alt="{{ $anime['title'] }}"
              class="w-full h-full object-cover transition-transform duration-300 hover:scale-110"
              loading="lazy">
            <!-- Badge de puntuación en la imagen -->
            <div class="absolute top-2 right-2 bg-yellow-400 text-gray-900 px-3 py-1 rounded-full text-sm font-bold shadow-lg">
              ⭐ {{ $anime['score'] }}
            </div>
            <!-- Indicador de click -->
            <div class="absolute inset-0 bg-black bg-opacity-0 hover:bg-opacity-20 transition-all duration-300 flex items-center justify-center">
              <span class="text-white text-4xl opacity-0 hover:opacity-100 transition-opacity duration-300">👁️</span>
            </div>
          </div>

          <div class="p-4">
            <!-- Título clickeable -->
            <h3 class="text-lg font-semibold mb-2 truncate cursor-pointer hover:text-blue-600 transition-colors"
              title="{{ $anime['title'] }}"
              onclick="openModal('modal-{{ $categoria }}-{{ $index }}')">
              {{ $anime['title'] }}
            </h3>

            <!-- Géneros -->
            <div class="mb-2">
              @foreach(array_slice($anime['genres'], 0, 3) as $genre)
              <span class="inline-block bg-gray-200 rounded-full px-2 py-1 text-xs text-gray-700 mr-1 mb-1">
                {{ $genre }}
              </span>
              @endforeach
            </div>

            <!-- Info adicional -->
            <div class="text-gray-600 text-sm space-y-1">
              <p>
                <span class="font-bold">Puntuación:</span>
                <span class="text-yellow-600 font-semibold">{{ $anime['score'] }} ⭐</span>
              </p>
              <p>
                <span class="font-bold">Episodios:</span> {{ $anime['episodes'] }}
              </p>
              @if($anime['year'] != 'N/A')
              <p>
                <span class="font-bold">Año:</span> {{ $anime['year'] }}
              </p>
              @endif
            </div>

            <!-- Botón ver más -->
            <button onclick="openModal('modal-{{ $categoria }}-{{ $index }}')"
              class="mt-3 w-full bg-blue-500 text-white py-2 rounded-lg hover:bg-blue-600 transition-colors duration-200 text-sm font-semibold">
              Ver más detalles
            </button>
          </div>
        </div>

        <!-- Modal para cada anime -->
        <div id="modal-{{ $categoria }}-{{ $index }}" class="modal" onclick="closeModal('modal-{{ $categoria }}-{{ $index }}')">
          <div class="modal-content" onclick="event.stopPropagation()">
            <div class="relative">
              <!-- Botón cerrar -->
              <button onclick="closeModal('modal-{{ $categoria }}-{{ $index }}')"
                class="absolute top-4 right-4 z-10 bg-red-500 text-white rounded-full w-10 h-10 flex items-center justify-center hover:bg-red-600 transition-colors text-xl font-bold">
                ×
              </button>

              <!-- Imagen header -->
              <div class="relative h-80 overflow-hidden rounded-t-lg">
                <img src="{{ $anime['image'] }}"
                  alt="{{ $anime['title'] }}"
                  class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent"></div>
                <div class="absolute bottom-4 left-4 right-4">
                  <h2 class="text-3xl font-bold text-white drop-shadow-lg">{{ $anime['title'] }}</h2>
                </div>
              </div>

              <!-- Contenido del modal -->
              <div class="p-6">
                <!-- Estadísticas principales -->
                <div class="grid grid-cols-3 gap-4 mb-6">
                  <div class="text-center p-3 bg-yellow-50 rounded-lg">
                    <p class="text-2xl font-bold text-yellow-600">{{ $anime['score'] }}</p>
                    <p class="text-xs text-gray-600">Puntuación</p>
                  </div>
                  <div class="text-center p-3 bg-blue-50 rounded-lg">
                    <p class="text-2xl font-bold text-blue-600">{{ $anime['episodes'] }}</p>
                    <p class="text-xs text-gray-600">Episodios</p>
                  </div>
                  <div class="text-center p-3 bg-green-50 rounded-lg">
                    <p class="text-2xl font-bold text-green-600">{{ $anime['year'] }}</p>
                    <p class="text-xs text-gray-600">Año</p>
                  </div>
                </div>

                <!-- Géneros -->
                <div class="mb-6">
                  <h3 class="text-lg font-bold text-gray-800 mb-3">Géneros</h3>
                  <div class="flex flex-wrap gap-2">
                    @foreach($anime['genres'] as $genre)
                    <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-semibold">
                      {{ $genre }}
                    </span>
                    @endforeach
                  </div>
                </div>

                <!-- Sinopsis -->
                <div class="mb-6">
                  <h3 class="text-lg font-bold text-gray-800 mb-3">Sinopsis</h3>
                  <div class="synopsis bg-gray-50 p-4 rounded-lg">
                    <p class="text-gray-700 leading-relaxed">
                      {{ $anime['synopsis'] }}
                    </p>
                  </div>
                </div>

                <!-- Botón cerrar inferior -->
                <button onclick="closeModal('modal-{{ $categoria }}-{{ $index }}')"
                  class="w-full bg-gray-600 text-white py-3 rounded-lg hover:bg-gray-700 transition-colors duration-200 font-semibold">
                  Cerrar
                </button>
              </div>
            </div>
          </div>
        </div>
        @endforeach
      </div>
    </div>
    @endforeach

    @if(empty($categorias))
    <div class="text-center text-gray-500 text-xl py-12">
      <div class="loading mx-auto mb-4"></div>
      <p>Cargando animes...</p>
    </div>
    @endif
  </div>

  <!-- Botón volver arriba -->
  <button onclick="window.scrollTo({top: 0, behavior: 'smooth'})"
    class="fixed bottom-8 right-8 bg-blue-500 text-white p-4 rounded-full shadow-lg hover:bg-blue-600 transition-colors duration-200 z-40">
    ↑
  </button>

  <script>
    function openModal(modalId) {
      document.getElementById(modalId).classList.add('active');
      document.body.style.overflow = 'hidden';
    }

    function closeModal(modalId) {
      document.getElementById(modalId).classList.remove('active');
      document.body.style.overflow = 'auto';
    }

    // Cerrar modal con tecla ESC
    document.addEventListener('keydown', function(event) {
      if (event.key === 'Escape') {
        const modals = document.querySelectorAll('.modal.active');
        modals.forEach(modal => {
          modal.classList.remove('active');
        });
        document.body.style.overflow = 'auto';
      }
    });
  </script>
</body>

</html>