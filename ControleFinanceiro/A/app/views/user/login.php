<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Gestão Financeira Digital - Login</title>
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
                <p class="small mb-0">Controle suas finanças de forma simples e segura</p>
              </div>
            </div>

            <!-- Lado do formulário -->
            <div class="col-md-7 p-4">
              <div class="mb-3 d-flex align-items-center">
                <img src="img/gfd-logo.png" alt="GFD" class="me-3" style="height:40px;width:auto;">
                <div>
                  <h6 class="mb-0">Gestão Financeira Digital</h6>
                  <small class="text-muted">Acesse sua conta</small>
                </div>
              </div>

              <h6 class="text-center mb-3 fw-semibold">Login</h6>

              <form method="POST">
                <div class="form-floating mb-3">
                  <input type="email" class="form-control form-control-lg" id="email" name="email" placeholder="seu@exemplo.com" required>
                  <label for="email">E-mail</label>
                </div>

                <div class="form-floating mb-3">
                  <input type="password" class="form-control form-control-lg" id="password" name="password" placeholder="Digite sua senha" required>
                  <label for="password">Senha</label>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="1" id="remember" name="remember">
                    <label class="form-check-label small" for="remember">Lembrar-me</label>
                  </div>
                  <div>
                    <a href="#" class="link-primary small">Esqueci minha senha</a>
                  </div>
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill shadow-sm">Entrar</button>
              </form>

              <div class="text-center mt-3">
                <a href="register.php" class="link-primary">Cadastre-se</a>
              </div>

              <hr>
              <div class="d-flex justify-content-between align-items-center">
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