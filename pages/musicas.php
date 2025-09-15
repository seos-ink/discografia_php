<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Default Records</title>
    <link href="/css/bootstrap.min.css" rel="stylesheet">
    <link href="/css/formularios.css" rel="stylesheet">
</head>
<body>
    
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container-fluid">
          <a class="navbar-brand" href="#">Default Records</a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
              <li class="nav-item">
                <a class="nav-link" href="../index.html">Home</a>
              </li>
              <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="#">Músicas</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="musicos.php">Músicos</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="pages/tabela.php">Instrumentos</a>
              </li>
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                  Mais
                </a>
                <ul class="dropdown-menu">
                  <li><a class="dropdown-item" href="emprestimos.php">Emprestimo</a></li>
                  <li><hr class="dropdown-divider"></li>
                  <li><a class="dropdown-item" href="discos.php">Discos</a></li>
                </ul>
              </li>
            </ul>
            
          </div>
        </div>
      </nav>

      <main class="formulario">
        <div class="container">
          <h1>
            Cadastrar
          </h1>

          <form action="/submit_music" method="POST">
            <div class="mb-3">
              <label for="title" class="form-label">Título da Música</label>
              <input type="text" class="form-control" id="title" name="title" required>
            </div>
            <div class="mb-3">
              <select class="form-select" id="artist" aria-label="Default select example" required>
                <option selected>Artista</option>
                <option value="1">Linkin Park</option>
                <option value="2">Queen</option>
                <option value="3">Three</option>

              </select>
            </div>
            <div class="mb-3">
              <label for="album" class="form-label">Álbum</label>
              <input type="text" class="form-control" id="album" name="album">
            </div>
            <div class="mb-3">
              <label for="genre" class="form-label">Gênero</label>
              <input type="text" class="form-control" id="genre" name="genre">
            </div>
            <div class="mb-3">
              <label for="release_date" class="form-label">Data de Lançamento</label>
              <input type="date" class="form-control" id="release_date" name="release_date">
            </div>
            <button type="submit" class="btn btn-primary">Cadastrar Música</button>

        </div>
      </main>

      <footer>
        <p>&copy; 2024 Default Records. Todos os direitos reservados.</p>
    </footer>

      <script src="../js/bootstrap.bundle.min.js"></script>
</body>
</html>
