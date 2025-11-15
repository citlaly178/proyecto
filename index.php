

<?php
// index.php
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Sistema de Gestión Escolar</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      background: linear-gradient(180deg, #eac6ff, #f3e6ff);
      color: #333;
      text-align: center;
    }

    header {
      background-color: #c93bdb;
      color: white;
      padding: 30px 0;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
      border-bottom-left-radius: 30px;
      border-bottom-right-radius: 30px;
    }

    header h1 {
      margin: 0;
      font-size: 2.2em;
    }

    header p {
      margin-top: 5px;
      font-size: 1.1em;
      opacity: 0.9;
    }

    .container {
      margin-top: 40px;
    }

    nav {
      margin-bottom: 30px;
    }

    nav a {
      display: inline-block;
      margin: 10px;
      padding: 12px 25px;
      text-decoration: none;
      color: white;
      background: #9b4de0;
      border-radius: 25px;
      box-shadow: 0 3px 5px rgba(0,0,0,0.2);
      transition: 0.3s ease;
    }

    nav a:hover {
      background: #7b2fb8;
      transform: scale(1.05);
    }

    h2 {
      color: #5a008f;
      margin-bottom: 10px;
    }

    .card {
      width: 50%;
      margin: 0 auto;
      background: white;
      padding: 20px;
      border-radius: 20px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    ul {
      list-style: none;
      padding: 0;
      margin: 20px 0;
    }

    ul li {
      margin: 10px 0;
      font-size: 1.1em;
    }

    ul a {
      color: #7b2fb8;
      font-weight: bold;
      text-decoration: none;
    }

    ul a:hover {
      text-decoration: underline;
    }

    .footer {
      margin-top: 50px;
      padding: 15px;
      font-size: 0.9em;
      color: #555;
    }
  </style>
</head>
<body>
  <div class="header">
    <h1>Alumnos</h1>
    <ul>
    <h2>Bienvenido</h2>
  </div>

  <div class="container">
    <nav>
      <a href="alumnos_insertar.php">Insertar Alumno</a>
    </nav>

      <li>Insertar nuevo alumno → <a href="alumnos_insertar.php">Insertar</a></li>
      <li>Ver / Editar / Eliminar alumnos → <a href="alumnos_listar.php">Listar</a></li>
      <a href="citlali.html" class="btn btn-list">Regresar al inicio</a>
    </ul>
  </div>
</body>
</html>
