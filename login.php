<?php

session_start();
require __DIR__ . '/conexao.php';


if (isset($_SESSION["usuario_id"])) {
    header("Location: index.php");
    exit;
}

$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario = trim($_POST["usuario"] ?? "");
    $senha   = trim($_POST["senha"]   ?? "");

    if ($usuario === "" || $senha === "") {
        $erro = "Preencha todos os campos.";
    } else {
        $stmt = $pdo->prepare("SELECT id, usuario, senha FROM usuarios WHERE usuario = ?");
        $stmt->execute([$usuario]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

       
        if ($user && $user["senha"] === md5($senha)) {
            $_SESSION["usuario_id"] = $user["id"];
            $_SESSION["usuario"]    = $user["usuario"];
            header("Location: index.php");
            exit;
        } else {
            $erro = "Usuário ou senha inválidos.";
        }
    }
}

include __DIR__ . '/layout.php';
?>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
  <div class="card p-4" style="width: 100%; max-width: 420px;">
    <div class="text-center mb-4">
      <i class="bi bi-check2-square fs-1 text-dark"></i>
      <h4 class="mt-2 fw-bold">Gerenciador de Tarefas</h4>
      <p class="text-muted small">Faça login para continuar</p>
    </div>

    <?php if ($erro): ?>
      <div class="alert alert-danger d-flex align-items-center gap-2" role="alert">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <span><?= htmlspecialchars($erro) ?></span>
      </div>
    <?php endif; ?>

    <form method="POST" action="login.php">
      <div class="mb-3">
        <label for="usuario" class="form-label fw-semibold">Usuário</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-person"></i></span>
          <input
            type="text"
            id="usuario"
            name="usuario"
            class="form-control"
            placeholder="Digite seu usuário"
            value="<?= htmlspecialchars($_POST["usuario"] ?? "") ?>"
            required
            autofocus
          >
        </div>
      </div>

      <div class="mb-4">
        <label for="senha" class="form-label fw-semibold">Senha</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-lock"></i></span>
          <input
            type="password"
            id="senha"
            name="senha"
            class="form-control"
            placeholder="Digite sua senha"
            required
          >
        </div>
      </div>

      <button type="submit" class="btn btn-dark w-100 fw-semibold">
        <i class="bi bi-box-arrow-in-right me-1"></i>Entrar
      </button>
    </form>
  </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>
