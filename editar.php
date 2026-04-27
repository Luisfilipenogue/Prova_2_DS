<?php

session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

require __DIR__ . '/conexao.php';

$id = intval($_GET["id"] ?? 0);

if ($id <= 0) {
    header("Location: index.php");
    exit;
}


$stmt = $pdo->prepare("SELECT * FROM tarefas WHERE id = ?");
$stmt->execute([$id]);
$tarefa = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$tarefa) {
    header("Location: index.php");
    exit;
}

$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titulo    = trim($_POST["titulo"]    ?? "");
    $descricao = trim($_POST["descricao"] ?? "");
    $status    = $_POST["status"] ?? "pendente";

    if (!in_array($status, ["pendente", "concluida"])) {
        $status = "pendente";
    }

    if ($titulo === "") {
        $erro = "O título é obrigatório.";
    } else {
        $stmt = $pdo->prepare("UPDATE tarefas SET titulo = ?, descricao = ?, status = ? WHERE id = ?");
        $stmt->execute([$titulo, $descricao, $status, $id]);
        header("Location: index.php");
        exit;
    }

   
    $tarefa["titulo"]    = $titulo;
    $tarefa["descricao"] = $descricao;
    $tarefa["status"]    = $status;
}

include __DIR__ . '/layout.php';
?>

<div class="container pb-5" style="max-width: 640px;">
  <div class="d-flex align-items-center mb-4 gap-2">
    <a href="index.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
    <h5 class="fw-bold mb-0">Editar Tarefa</h5>
  </div>

  <div class="card p-4">
    <?php if ($erro): ?>
      <div class="alert alert-danger d-flex align-items-center gap-2">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <span><?= htmlspecialchars($erro) ?></span>
      </div>
    <?php endif; ?>

    <form method="POST" action="editar.php?id=<?= $id ?>">
      <div class="mb-3">
        <label for="titulo" class="form-label fw-semibold">Título <span class="text-danger">*</span></label>
        <input
          type="text"
          id="titulo"
          name="titulo"
          class="form-control"
          value="<?= htmlspecialchars($tarefa["titulo"]) ?>"
          required
          autofocus
        >
      </div>

      <div class="mb-3">
        <label for="descricao" class="form-label fw-semibold">Descrição</label>
        <textarea
          id="descricao"
          name="descricao"
          class="form-control"
          rows="4"
        ><?= htmlspecialchars($tarefa["descricao"] ?? "") ?></textarea>
      </div>

      <div class="mb-4">
        <label for="status" class="form-label fw-semibold">Status</label>
        <select id="status" name="status" class="form-select">
          <option value="pendente"  <?= $tarefa["status"] === "pendente"  ? "selected" : "" ?>>⏳ Pendente</option>
          <option value="concluida" <?= $tarefa["status"] === "concluida" ? "selected" : "" ?>>✅ Concluída</option>
        </select>
      </div>

      <div class="d-flex gap-2">
        <button type="submit" class="btn btn-dark fw-semibold px-4">
          <i class="bi bi-floppy me-1"></i>Salvar alterações
        </button>
        <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
      </div>
    </form>
  </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>
