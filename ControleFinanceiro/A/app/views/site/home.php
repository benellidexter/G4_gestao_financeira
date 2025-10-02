<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Home - Gestão Financeira Digital</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body class="bg-light" data-bs-theme="light" style="--bs-primary:#6f42c1;--bs-primary-rgb:111,66,193;">
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center" href="home.php">
        <img src="assets/gfd-logo.png" alt="GFD" style="height:32px;width:auto;" class="me-2">
        <span class="fw-semibold">Gestão Financeira Digital</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="nav">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link active" href="home.php">Início</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Transações</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Relatórios</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Configurações</a></li>
        </ul>
        <div class="ms-lg-3 d-flex gap-2">
          <a class="btn btn-outline-primary" href="login.php">Sair</a>
        </div>
      </div>
    </div>
  </nav>

  <!-- Header -->

  <!-- Content -->
  <main class="container my-4">
    <div class="row g-3">
      <!-- Cards de saldo -->
      <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm">
          <div class="card-body">
            <small class="text-muted">Saldo atual</small>
            <h3 class="mb-0">R$ 12.450,00</h3>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm">
          <div class="card-body">
            <small class="text-muted">Receitas do mês</small>
            <h3 class="mb-0 text-success">R$ 5.200,00</h3>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm">
          <div class="card-body">
            <small class="text-muted">Despesas do mês</small>
            <h3 class="mb-0 text-danger">R$ 3.480,00</h3>
          </div>
        </div>
      </div>
    </div>

    <!-- Ações rápidas -->
    <div class="row g-3 mt-1">
      <div class="col-12 col-md-4">
        <div class="card border-primary border-2 h-100">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title">Nova transação</h5>
            <p class="card-text text-muted">Registre uma receita ou despesa em poucos cliques.</p>
            <a href="#" class="btn btn-primary mt-auto">Adicionar</a>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-4">
        <div class="card border-primary border-2 h-100">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title">Relatórios</h5>
            <p class="card-text text-muted">Visualize gráficos e análises do seu mês.</p>
            <a href="#" class="btn btn-primary mt-auto">Abrir</a>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-4">
        <div class="card border-primary border-2 h-100">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title">Metas</h5>
            <p class="card-text text-muted">Defina objetivos de economia e acompanhe o progresso.</p>
            <a href="#" class="btn btn-primary mt-auto">Configurar</a>
          </div>
        </div>
      </div>
    </div>

    <!-- Tabela simples -->
    <div class="card border-0 shadow-sm mt-4">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h5 class="mb-0">Últimas transações</h5>
          <a href="#" class="btn btn-outline-primary btn-sm">Ver todas</a>
        </div>
        <div class="table-responsive">
          <table class="table align-middle">
            <thead>
              <tr>
                <th>Data</th>
                <th>Descrição</th>
                <th>Categoria</th>
                <th class="text-end">Valor</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>30/09/2025</td>
                <td>Salário</td>
                <td>Receita</td>
                <td class="text-end text-success">+ R$ 4.000,00</td>
              </tr>
              <tr>
                <td>28/09/2025</td>
                <td>Mercado</td>
                <td>Alimentação</td>
                <td class="text-end text-danger">- R$ 320,00</td>
              </tr>
              <tr>
                <td>27/09/2025</td>
                <td>Transporte</td>
                <td>Mobilidade</td>
                <td class="text-end text-danger">- R$ 45,90</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </main>   
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>

