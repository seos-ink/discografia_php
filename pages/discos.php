<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Discografia</title>
    <link href="/css/bootstrap.min.css" rel="stylesheet">
    <link href="/css/formularios.css" rel="stylesheet">
</head>
<body>
    
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container-fluid">
          <a class="navbar-brand" href="#">Discografia</a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
              <li class="nav-item">
                <a class="nav-link" href="../index.html">Home</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="musicas.php">Músicas</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="musicos.php">Músicos</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="instrumentos.php">Instrumentos</a>
              </li>
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                  Mais
                </a>
                <ul class="dropdown-menu">
                  <li><a class="dropdown-item" href="emprestimos.php">Emprestimo</a></li>
                  <li><a class="dropdown-item active" aria-current="page" href="#">Discos</a></li>
                </ul>
              </li>
            </ul>
          </div>
        </div>
      </nav>

      <main class="formulario">
        <div class="container">
          <h1>
            Cadastrar Discos
          </h1>

          <form action="/submit_disc" method="POST">
            <div class="mb-3">
              <label for="title" class="form-label">Título do Disco</label>
              <input type="text" class="form-control" id="title" name="title" required>
            </div>
            <div class="mb-3">
              <label for="artist" class="form-label">Artista</label>
              <input type="text" class="form-control" id="artist" name="artist" required>
            </div>
            <div class="mb-3">
              <label for="year" class="form-label">Ano de Lançamento</label>
              <input type="date" class="form-control" id="year" name="year" required>
            </div>
            <div class="mb-3">
                <select class="form-select" id="artist" aria-label="Default select example" required>
                    <option selected>Formato</option>
                    <option value="1">CD</option>
                    <option value="2">Vinil</option>
                    <option value="3">.mp4</option>
                    <option value="4">Virtual (Spotfiy, Dezzer etc.)</option>
                    <option value="5">Pendrive</option>
                  </select>
              </div>
            <button type="submit" class="btn btn-primary">Cadastrar</button>
          </form>
        </div>
      </main>

    <style>
        body {
            background-image: url('../img/disco.jpg');
            background-repeat: no-repeat;
            background-size: cover;
            color: var(--fontColor1);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
    </style>

    <footer>
        <p>&copy; 2024 Discografia. Todos os direitos reservados.</p>
    </footer>

    <script src="../js/bootstrap.bundle.min.js"></script>
</body>
</html>