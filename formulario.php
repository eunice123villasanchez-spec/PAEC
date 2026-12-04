<?php
$enviado = false;
$nombre = "";
$edad = "";
$grupo = "";
$residuo = "";
$separa = "";
$compromisos = [];
$comentario = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $enviado = true;
    $nombre = htmlspecialchars(trim($_POST["nombre"] ?? ""));
    $edad = htmlspecialchars(trim($_POST["edad"] ?? ""));
    $grupo = htmlspecialchars(trim($_POST["grupo"] ?? ""));
    $residuo = htmlspecialchars(trim($_POST["residuo"] ?? ""));
    $separa = htmlspecialchars(trim($_POST["separa"] ?? ""));
    $comentario = htmlspecialchars(trim($_POST["comentario"] ?? ""));
    if (!empty($_POST["compromisos"]) && is_array($_POST["compromisos"])) {
        foreach ($_POST["compromisos"] as $comp) {
            $compromisos[] = htmlspecialchars($comp);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Mi Compromiso con el Reciclaje - Eco-Venados</title>
  <style>
    body {
      font-family: Arial, Verdana, sans-serif;
      background-color: #eef7f3;
      color: #19342b;
      margin: 0;
    }
    header {
      background-color: #1e6f50;
      color: #ffffff;
      padding: 18px;
    }
    h1, h2, h3 {
      font-family: Arial, Verdana, sans-serif;
      color: #15523b;
    }
    h1 {
      text-align: center;
      color: #ffffff;
      margin: 0;
    }
    nav {
      background-color: #165266;
      padding: 12px;
      text-align: center;
    }
    nav a {
      color: #ffffff;
      text-decoration: none;
      margin: 0 10px;
      font-weight: bold;
      font-size: 14px;
    }
    main {
      max-width: 920px;
      margin: 24px auto;
      background-color: #ffffff;
      padding: 24px;
      border-radius: 8px;
    }
    .campo {
      margin-bottom: 14px;
    }
    label.titulo-campo {
      display: block;
      font-weight: bold;
      margin-bottom: 5px;
    }
    input[type="text"], input[type="number"], select, textarea {
      width: 100%;
      max-width: 480px;
      padding: 8px;
      font-family: Arial, Verdana, sans-serif;
      border: 1px solid #8fb9a8;
      border-radius: 4px;
    }
    button {
      background-color: #1e6f50;
      color: #ffffff;
      border: none;
      padding: 10px 18px;
      font-family: Arial, Verdana, sans-serif;
      font-size: 14px;
      font-weight: bold;
      border-radius: 4px;
      cursor: pointer;
    }
    .reto-box {
      background-color: #e6f4ea;
      border-left: 5px solid #165266;
      padding: 16px;
      margin-top: 24px;
    }
    .resultado-php {
      background-color: #e3f2fd;
      border-left: 5px solid #1565c0;
      padding: 16px;
      margin-bottom: 20px;
    }
    footer {
      background-color: #19342b;
      color: #ffffff;
      text-align: center;
      padding: 16px;
      margin-top: 28px;
      font-size: 14px;
    }
    footer a { color: #8ce0c3; }
  </style>
</head>
<body>
  <header>
    <h1>Mi Compromiso con el Reciclaje</h1>
  </header>

  <nav>
    <a href="index.html">Inicio</a>
    <a href="que_es_reciclaje.html">¿Qué es reciclar?</a>
    <a href="tipos_residuos.html">Tipos de residuos</a>
    <a href="tres_r.html">Las 3 R</a>
    <a href="problema_ambiental.html">Problema ambiental</a>
    <a href="reciclaje_escuela.html">Escuela</a>
    <a href="reciclaje_comunidad.html">Comunidad</a>
    <a href="formulario.php">Compromiso</a>
  </nav>

  <main>
    <h2>Registro de Compromiso Ecológico</h2>
    <p>
      Completa el formulario para registrar tu <strong>compromiso ambiental</strong> y participar en el <em>Reto Especial Eco-Venados</em>.<br>
      <em>Cada acción suma para transformar nuestro entorno.</em>
    </p>

    <?php if ($enviado): ?>
      <div class="resultado-php">
        <h3>¡Compromiso registrado!</h3>
        <p><strong>Nombre:</strong> <?php echo $nombre; ?></p>
        <p><strong>Edad:</strong> <?php echo $edad; ?></p>
        <p><strong>Grupo:</strong> <?php echo $grupo; ?></p>
        <p><strong>Residuo más frecuente:</strong> <?php echo $residuo; ?></p>
        <p><strong>¿Separas tus residuos?:</strong> <?php echo $separa; ?></p>
        <p><strong>Compromisos ecológicos:</strong> <?php echo !empty($compromisos) ? implode(", ", $compromisos) : "Ninguno seleccionado"; ?></p>
        <p><strong>Comentario o propuesta:</strong> <?php echo $comentario; ?></p>
      </div>
    <?php endif; ?>

    <form action="formulario.php" method="post">
      <div class="campo">
        <label class="titulo-campo" for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" required>
      </div>

      <div class="campo">
        <label class="titulo-campo" for="edad">Edad:</label>
        <input type="number" id="edad" name="edad" min="5" max="110" required>
      </div>

      <div class="campo">
        <label class="titulo-campo" for="grupo">Grupo:</label>
        <input type="text" id="grupo" name="grupo" placeholder="Ej. 3°A" required>
      </div>

      <div class="campo">
        <label class="titulo-campo" for="residuo">Residuo más frecuente:</label>
        <select id="residuo" name="residuo" required>
          <option value="">Selecciona una opción</option>
          <option value="Plástico">Plástico</option>
          <option value="Papel y cartón">Papel y cartón</option>
          <option value="Orgánicos">Orgánicos</option>
          <option value="Metal">Metal</option>
          <option value="Vidrio">Vidrio</option>
        </select>
      </div>

      <div class="campo">
        <span class="titulo-campo">¿Separas tus residuos?</span>
        <label><input type="radio" name="separa" value="Sí" required> Sí</label>
        <label style="margin-left: 12px;"><input type="radio" name="separa" value="No"> No</label>
        <label style="margin-left: 12px;"><input type="radio" name="separa" value="Algunas veces"> Algunas veces</label>
      </div>

      <div class="campo">
        <span class="titulo-campo">Compromisos ecológicos:</span>
        <label><input type="checkbox" name="compromisos[]" value="Separar residuos en casa y escuela"> Separar residuos en casa y escuela</label><br>
        <label><input type="checkbox" name="compromisos[]" value="Usar termo o bolsa reutilizable"> Usar termo o bolsa reutilizable</label><br>
        <label><input type="checkbox" name="compromisos[]" value="Participar en jornadas de limpieza"> Participar en jornadas de limpieza</label><br>
        <label><input type="checkbox" name="compromisos[]" value="No tirar basura en la vía pública"> No tirar basura en la vía pública</label>
      </div>

      <div class="campo">
        <label class="titulo-campo" for="comentario">Comentario o propuesta:</label>
        <textarea id="comentario" name="comentario" rows="4" placeholder="Escribe tu propuesta para mejorar el reciclaje..."></textarea>
      </div>

      <button type="submit">Enviar compromiso</button>
    </form>
    

  <footer>
    <p>
      Referencias APA:
      <a href="https://www.gob.mx/semarnat" target="_blank" rel="noopener noreferrer">SEMARNAT (s. f.)</a> |
      <a href="https://www.unep.org/es" target="_blank" rel="noopener noreferrer">ONU Medio Ambiente (s. f.)</a>
    </p>
  </footer>
