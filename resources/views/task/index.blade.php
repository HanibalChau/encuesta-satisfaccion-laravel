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
  </head>
  <body>
    <div class = "container">
      <form action="{{ url('/') }}" method="post">
        @csrf
        <div class = "row">
          <div class = "col-25">
            <label for = "nombre">Nombre </label>
          </div>
          <div class = "col-75">
            <input type = "text" id= "nombre" name="nombre">
          </div>
        </div>
        <div class = "row">
          <div class = "col-25">
            <label for = "mail" >Correo</label>
          </div>
          <div class = "col-75">
            <input type = "text" id = "mail" name="mail">
          </div>
        </div>
        <div class ="row">
          <div class = "col-25">
           <label for = "calificacion">Calificación</label>
	  </div>
          <div class = "col-75">
            <input type="text" id="calificacion"  name="calificacion" >
          </div>
        </div>
        <div class = "row">
          <div class = "col-25">
	    <label for = "comentario">Comentarios</label>
          </div>
          <div class = "col-75">
            <input type = "text" id = "comentarios" name="comentarios">
          </div>
        </div>
        <div class = "row">
          <div class = "col-25">
            <label for = "dumi4" ></label>
          </div>
          <div class = "col-75">
            <button name="enviar" type="submit">Enviar</button>
          </div>
        </div>
      </form>
        <table border="1">
	  <tr>
	    <td>
	    </td>
	  </tr>
	</table>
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
