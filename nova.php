<?php

session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

require __DIR__ . '/conexao.php';

$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titulo    = trim($_POST["titulo"]    ?? "");
    $descricao = trim($_POST["descricao"] ?? "");

    if ($titulo === "") {
        $erro = "O título é obrigatório.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO tarefas (titulo, descricao) VALUES (?, ?)");
        $stmt->execute([$titulo, $descricao]);
        header("Location: index.php");
        exit;
    }
}

include __DIR__ . '/layout.php';
?>

<div class="container pb-5" style="max-width: 640px;">
  <div class="d-flex align-items-center mb-4 gap-2">
    <a href="index.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
    <h5 class="fw-bold mb-0">Nova Tarefa</h5>
  </div>

  <div class="card p-4">
    <?php if ($erro): ?>
      <div class="alert alert-danger d-flex align-items-center gap-2">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <span><?= htmlspecialchars($erro) ?></span>
      </div>
    <?php endif; ?>

    <form method="POST" action="nova.php">
      <div class="mb-3">
        <label for="titulo" class="form-label fw-semibold">Título <span class="text-danger">*</span></label>
        <input
          type="text"
          id="titulo"
          name="titulo"
          class="form-control"
          placeholder="Ex.: Estudar para a prova"
          value="<?= htmlspecialchars($_POST["titulo"] ?? "") ?>"
          required
          autofocus
        >
      </div>

      <div class="mb-4">
        <label for="descricao" class="form-label fw-semibold">Descrição <span class="text-muted small fw-normal">(opcional)</span></label>
        <textarea
          id="descricao"
          name="descricao"
          class="form-control"
          rows="4"
          placeholder="Detalhes da tarefa..."
        ><?= htmlspecialchars($_POST["descricao"] ?? "") ?></textarea>
      </div>

      <div class="d-flex gap-2">
        <button type="submit" class="btn btn-dark fw-semibold px-4">
          <i class="bi bi-floppy me-1"></i>Salvar
        </button>
        <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
      </div>
    </form>
  </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>
