<!DOCTYPE html>
<html lang="es">
  <head>
    <meta name = "viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <link rel="stylesheet" href="/resources/demos/style.css">
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <base target="_top">
    <link rel="stylesheet" href="{{ asset(path: 'css/style.css') }}">
    <script src="{{ asset(path: 'js/app.js') }}"></script>
  </head>
  <body>
    <div class = "container">
      <form action="{{ url('/') }}" method="post">
        @csrf

        <!-- Nombre -->
        <div class = "row">
          <div class = "col-25">
            <label for = "nombre">Nombre </label>
          </div>
          <div class = "col-75">
            <input type = "text" id= "nombre" name="nombre" required maxlength="255">
          </div>
        </div>

        <!-- Mail -->
        <div class = "row">
          <div class = "col-25">
            <label for = "mail" >Correo</label>
          </div>
          <div class = "col-75">
            <input type="email" id="mail" name="mail" required maxlength="255">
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
                        placeholder="Escribe aquí tu opinión o experiencia..." required maxlength="500"></textarea>
            </div>
          </div>
        </div>

        <!-- Boton enviar -->
        <br>
        <div class = "row">
          <div class = "col-75">
            <button name="enviar" type="submit">Enviar</button>
          </div>
        </div>  
      </form>
      <p id="tranquilizador"></p>
      <p id="aviso"></p>
    </div>
    <!-- ***********************************************Inicio del modal***************************************-->
    <!-- The Modal -->
    <div id="myModal" class="modal">
    
      <!-- Modal content -->
      <div class="modal-content">
        <div class="modal-header">
          <span class="close">&times;</span>
          <h2>Universidad Panamericana</h2>
        </div>
        <div class="modal-body">
          <p id="numeroDeDias">Se te agendaron: </p>
        </div>
        <div class="modal-footer">
          <h3>RRHH a tu servicio</h3>
        </div>
      </div>
   
    </div>
  </body>
</html>
