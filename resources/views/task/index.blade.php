<!DOCTYPE html>
<html lang="es">
  <head>
    <meta name = "viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="/resources/demos/style.css">
    <base target="_top">
    <link rel="stylesheet" href="{{ asset(path: 'css/style.css') }}">
    <script src="{{ asset(path: 'js/app.js') }}"></script>
  </head>
  <body>

    <!-- Pantallas -->
    <div class="tab">
      <ul>
        <li>
            <button data-tab="first-tab" data-active="true">Formulario</button>
        </li>
        <li>
            <button data-tab="second-tab" data-active="false">Listado</button>
        </li>
      </ul>
      <div class="tabs-content">

        <!-- Primera sección, formulario -->
        <section data-tab="first-tab" data-active="true">        
          <div class = "container">
            <h3>Encuesta de Satisfacción</h3>
            <form action="{{ url('/') }}" method="post">
              @csrf

              <!-- Nombre -->
              <div class = "row">
                <div class = "col-25">
                  <label for = "nombre">Nombre </label>
                </div>
                <div class = "col-75">
                  <input type = "text" id= "nombre" name="nombre" required minlength="3" maxlength="255" {{ old('nombre') }}>
                  @error('nombre')
                    <div class="error">{{ $message }}</div>
                  @enderror
                </div>
              </div>

              <!-- Mail -->
              <div class = "row">
                <div class = "col-25">
                  <label for = "mail" >Correo</label>
                </div>
                <div class = "col-75">
                  <input type="email" id="mail" name="mail" required minlength="5" maxlength="255" {{ old('mail') }}>
                  @error('mail')
                    <div class="error">{{ $message }}</div>
                  @enderror
                </div>
              </div>

              <!-- Calificación -->
              <div class = "row-estrellas">
                <div class = "col-25-calificacion">
                  <label for = "calificacion">Calificación</label>
                </div>
                <div class ="col-75-estrellas">
                  <input type="radio" id="star5" name="calificacion" value="5" checked/>
                  <label for="star5" title="5 estrellas">★</label>
                
                  <input type="radio" id="star4" name="calificacion" value="4" />
                  <label for="star4" title="4 estrellas">★</label>
                
                  <input type="radio" id="star3" name="calificacion" value="3" />
                  <label for="star3" title="3 estrellas">★</label>
                
                  <input type="radio" id="star2" name="calificacion" value="2" />
                  <label for="star2" title="2 estrellas">★</label>
                
                  <input type="radio" id="star1" name="calificacion" value="1" />
                  <label for="star1" title="1 estrella">★</label>
                </div>
              </div>

              <!-- Comentarios -->
              <div class = "row">
                <div class = "col-25">
                  <label for = "comentario">Comentarios</label>
                </div>
                <div class = "col-75">
                  <div class="comment-box">
                    <textarea id="comentarios" name="comentarios" rows="4" 
                              placeholder="Escribe aquí tu opinión o experiencia..." maxlength="500">{{ old('comentarios') }}</textarea>
                  </div>
                  @error('comentarios')
                    <div class="error">{{ $message }}</div>
                  @enderror
                </div>
              </div>

              <!-- Boton enviar -->
              <br>
              <div class = "row">
                <div class = "col-75">
                  <button name="enviar" type="submit" id="test">Enviar</button>
                </div>
              </div>  
            </form>

            <!-- Modal -->
            <div class="modal-content" id="modal-content" data-status="{{ session('status') }}">
              <dialog id="modal">
                  <div class="modal-header">
                    <h2>¡Envío exitoso!</h2>
                  </div>
                  <div class="modal-body">
                    <p class="status">{{ session('status') }} </p>
                    <button class="cerrarModal" id="cerrarModal">Cerrar</button>
                  </div>
              </dialog>
            </div>

          </div>
        </section>

        <!-- Segunda sección, listado de reseñas -->
        <section data-tab="second-tab" data-active="false">
          <div class = "container">
            <div class="table-container">
              <table>
                <thead>
                  <tr>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Calificación</th>
                    <th>Comentarios</th>
                    <th>Fecha</th>
                    <th>Código Kiwi</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($reviews as $review)
                    <tr>
                      <td>{{ $review->nombre }}</td>
                      <td>{{ $review->mail }}</td>
                      <td class="calificacion">{{ $review->calificacion }}</td>
                      <td>{{ $review->comentarios }}</td>
                      <td>{{ $review->created_at }}</td>
                      <td>{{ $review->codigo_kiwi }}</td>
                    </tr>
                  @endforeach
                </tbody>
              </table>  
            </div>
          </div>
        </section>
      </div>
    </div>

  </body>
</html>
