<?php $titulo = "Propiedades"; ?>
<!DOCTYPE html>
<html lang="es">
<?php include("includes/head.php"); ?>
<body>
  <?php include("includes/header.php"); ?>

  <main>
    <h1 class="titulopropiedades">Listado de Propiedades</h1>
  </main>

  <?php include("includes/footer.php"); ?>

  <link rel="stylesheet" href="public/css/chatbot.css">
  <div id="chatbot-icon">💬</div>

  <div id="chatbot-window" class="hidden">
    <div class="chat-header">Asistente Inmobiliario</div>
    <div class="chat-messages" id="chatbot-messages"></div>
    <div class="chat-input">
      <input type="text" id="chatbot-input" placeholder="Escribe tu mensaje...">
      <button id="chatbot-send">Enviar</button>
    </div>
  </div>

  <script src="public/js/chatbot.js"></script>
</body>
</html>