<?php
// layout.php
// Uso: chame include 'layout.php'; no topo de cada página
// Para fechar, chame include 'footer.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gerenciador de Tarefas</title>
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { background-color: #f0f2f5; }
    .navbar-brand { font-weight: 700; letter-spacing: 1px; }
    .card { border: none; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,.08); }
    .table thead th { background-color: #343a40; color: #fff; }
    .badge-pendente  { background-color: #ffc107; color: #000; }
    .badge-concluida { background-color: #198754; color: #fff; }
  </style>
</head>
<body>

<?php if (isset($_SESSION["usuario"])): ?>
<nav class="navbar navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand"><i class="bi bi-check2-square me-2"></i>Tarefas</a>
    <div class="d-flex align-items-center gap-3">
      <span class="text-white"><i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($_SESSION["usuario"]) ?></span>
      <a href="logout.php" class="btn btn-outline-light btn-sm"><i class="bi bi-box-arrow-right me-1"></i>Sair</a>
    </div>
  </div>
</nav>
<?php endif; ?>
