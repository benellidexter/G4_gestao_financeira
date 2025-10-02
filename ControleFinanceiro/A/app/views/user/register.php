<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cadastro - Gestão Financeira Digital</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body class="bg-light" data-bs-theme="light" style="--bs-primary:#6f42c1;--bs-primary-rgb:111,66,193;">
  <div class="container min-vh-100 d-flex align-items-center justify-content-center">
    <div class="row w-100 justify-content-center">
      <div class="col-11 col-sm-9 col-md-8 col-lg-7 col-xl-6">
        <div class="card shadow rounded-4 overflow-hidden border-0">
          <div class="row g-0">
            <!-- Lado ilustrativo (oculto em telas pequenas) -->
            <div class="col-md-5 d-none d-md-flex bg-primary text-white align-items-center justify-content-center p-4">
              <div class="text-center">
                <img src="img/gfd-logo.png" alt="Gestão Financeira Digital" class="img-fluid mb-3" style="max-width:160px;">
                <h5 class="fw-bold mb-1">Gestão Financeira Digital</h5>
                <p class="small mb-0">Crie sua conta gratuitamente</p>
              </div>
            </div>

            <!-- Lado do formulário -->
            <div class="col-md-7 p-4">
              <div class="mb-3 d-flex align-items-center">
                <img src="img/gfd-logo.png" alt="GFD" class="me-3" style="height:40px;width:auto;">
                <div>
                  <h6 class="mb-0">Gestão Financeira Digital</h6>
                  <small class="text-muted">Cadastre-se</small>
                </div>
              </div>

              <h6 class="text-center mb-3 fw-semibold">Crie sua conta</h6>

              <form action="home.php" method="POST" autocomplete="on" novalidate>
                <div class="mb-3">
                  <label for="name" class="form-label">Nome completo</label>
                  <input type="text" class="form-control" id="name" name="name" placeholder="Seu nome" required>
                </div>

                <div class="mb-3">
                  <label for="email" class="form-label">E-mail</label>
                  <input type="email" class="form-control" id="email" name="email" placeholder="seu@exemplo.com" required>
                </div>

                <div class="row g-2">
                  <div class="col-12 col-md-6">
                    <div class="mb-3">
                      <label for="password" class="form-label">Senha</label>
                      <input type="password" class="form-control" id="password" name="password" placeholder="Crie uma senha" required>
                    </div>
                  </div>
                  <div class="col-12 col-md-6">
                    <div class="mb-3">
                      <label for="password_confirm" class="form-label">Confirmar senha</label>
                      <input type="password" class="form-control" id="password_confirm" name="password_confirm" placeholder="Repita a senha" required>
                    </div>
                  </div>
                </div>


                <button class="btn btn-primary w-100 rounded-pill">Cadastrar</button>
              </form>

              <div class="text-center mt-3">
                <small class="text-muted">Já tem uma conta?</small>
                <a href="login.php" class="link-primary">Entrar</a>
              </div>
              </div>
            </div><!-- /col formulário -->
          </div><!-- /row interno -->
        </div><!-- /card -->
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>

