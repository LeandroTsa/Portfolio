<?php 


?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="./css/style.css">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
<script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>

	<title> Bienvenido!</title>
</head>
<body>
	
	<nav class="navbar sm:navbar-expand bg-1 fg-2">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Portfolio</a>
    <button class="btn-icon navbar-toggler" type="button" data-bs-toggle="drawer" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon" aria-hidden="true"></span>
    </button>
    <dialog class="drawer drawer-end" id="navbarNav" aria-labelledby="navbarNavLabel">
      <div class="drawer-header">
        <h5 class="drawer-title" id="navbarNavLabel">Menu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="drawer" aria-label="Close"></button>
      </div>
      <div class="drawer-body">
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="#">Sobre mi</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#"> Mis proyectos</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Contactos</a>
          </li>
        </ul>
      </div>
    </dialog>
  </div>
</nav>

	<div class="titulo">
	<h2 class="m-5 home">Valentin Testa</h2>
</div>

<main>

<div id="present" class="grid text-center grid-cols-2">
	
	<div> Hey, soy Valentin. Hago que las webs funcionen (y se vean bien). Frontend y backend, aunque 
	tambien la robotica, básicamente todo lo que pasa entre que hacés clic y aparece lo que querés ver. Me gusta el código limpio, las cosas simples y aprender un montón. Tengo dos proyectos que lo prueban. Mirá, y si te copa, hablamos.  </div>
	<div> <img src="./images/Old_PC.jpg" class="img-thumbnail" width="200px" height="200px" alt="presentacion"> 
	</div>
</div>
<br><br>
<div class="tech">
<h3> Tecnologias </h3>
</div>
<div class="tecnologias">

<div class="row">
	<div class="col shadow-xl shadow-opacity-50 shadow-primary p-3 bg-body rounded hover-lift text-decoration-none">
	<img src="./images/html-5.png" class="avatar avatar-xl" alt="HTML">html
	</div>

	<div class="col shadow-xl shadow-opacity-50 shadow-primary p-3 bg-body rounded hover-lift text-decoration-none">
		<img src="./images/css-3.png" class="avatar avatar-xl" alt="CSS">css
	</div>

	<div class="col shadow-xl shadow-opacity-50 shadow-primary p-3 bg-body rounded hover-lift text-decoration-none">
		<img src="./images/bootstrap.png" class="avatar avatar-xl" alt="bootstrap">bootstrap
	</div>

</div>
<br>

<div class="row">
	
<div class="col shadow-xl shadow-opacity-50 shadow-primary p-3 bg-body rounded hover-lift text-decoration-none">
	<img src="./images/sql-server.png" class="avatar avatar-xl" alt="sql">sql
</div>
<div class="col shadow-xl shadow-opacity-50 shadow-primary p-3 bg-body rounded hover-lift text-decoration-none">
		<img src="./images/docker.png" class="avatar avatar-xl" alt="docker">docker
	</div>

<div class="col shadow-xl shadow-opacity-50 shadow-primary p-3 bg-body rounded hover-lift text-decoration-none">
		<img src="./images/github.png" class="avatar avatar-xl" alt="github">github
	</div>
</div>
<br>
<div class="row">
	
	<div class="col shadow-xl shadow-opacity-50 shadow-primary p-3 bg-body rounded hover-lift text-decoration-none">
		<img src="./images/new-php-logo.png" class="avatar avatar-xl" alt="php">php</div>
	<div class="col shadow-xl shadow-opacity-50 shadow-primary p-3 bg-body rounded hover-lift text-decoration-none">
		<img src="./images/c-.png" class="avatar avatar-xl" alt="c++">c++</div>
	<div class="col shadow-xl shadow-opacity-50 shadow-primary p-3 bg-body rounded hover-lift text-decoration-none">
		<img src="./images/c-sharp.png" class="avatar avatar-xl" alt="csharp">c#</div>
</div>
</div>

<div class="barraidiomas">
	<h3>Idiomas</h3>
español:
<div class="progress" role="progressbar" aria-label="Success example" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">
  <div class="progress-bar bg-success" style="width: 100%"></div>
</div> Italiano: 
<div class="progress" role="progressbar" aria-label="Warning example" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">
  <div class="progress-bar bg-warning" style="width: 10%"></div>
</div>Ingles: 
<div class="progress" role="progressbar" aria-label="Info example" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100">
  <div class="progress-bar bg-info" style="width: 50%"></div>
</div>

</div>

</main>

<footer class ="d-flex space-x-4 theme-inverse theme-subtle m-5 p-8"> 

<div> <a href=".home"> <img src="./images/terminal-prompt.png" class="avatar avatar-l"> </a> </div>
<div> <a href="mailto:leandrotesta76@outlook.es"> Contactame </a> </div>
<div> <a href="https://github.com/LeandroTsa"> Mi GitHub </a> </div>

</footer>

</body>
</html>

