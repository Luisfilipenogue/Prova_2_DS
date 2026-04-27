<?php

session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

require __DIR__ . '/conexao.php';

// Busca todas as tarefas
$stmt = $pdo->query("SELECT * FROM tarefas ORDER BY id DESC");
$tarefas = $stmt->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/layout.php';
?>

<div class="container pb-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0"><i class="bi bi-list-task me-2"></i>Minhas Tarefas</h5>
    <a href="nova.php" class="btn btn-dark btn-sm">
      <i class="bi bi-plus-lg me-1"></i>Nova Tarefa
    </a>
  </div>

  <div class="card">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead>
          <tr>
            <th>#</th>
            <th>Título</th>
            <th>Descrição</th>
            <th>Status</th>
            <th class="text-center">Ações</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($tarefas)): ?>
            <tr>
              <td colspan="5" class="text-center text-muted py-4">
                <i class="bi bi-inbox fs-4 d-block mb-1"></i>
                Nenhuma tarefa cadastrada ainda.
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($tarefas as $tarefa): ?>
              <tr>
                <td class="text-muted small"><?= $tarefa["id"] ?></td>
                <td class="fw-semibold"><?= htmlspecialchars($tarefa["titulo"]) ?></td>
                <td class="text-muted small"><?= htmlspecialchars($tarefa["descricao"] ?? "—") ?></td>
                <td>
                  <?php if ($tarefa["status"] === "concluida"): ?>
                    <span class="badge badge-concluida px-3 py-2 rounded-pill">
                      <i class="bi bi-check-circle me-1"></i>Concluída
                    </span>
                  <?php else: ?>
                    <span class="badge badge-pendente px-3 py-2 rounded-pill">
                      <i class="bi bi-hourglass-split me-1"></i>Pendente
                    </span>
                  <?php endif; ?>
                </td>
                <td class="text-center">
                  <a href="editar.php?id=<?= $tarefa["id"] ?>" class="btn btn-outline-secondary btn-sm" title="Editar">
                    <i class="bi bi-pencil"></i> Editar
                  </a>
                  <?php if ($tarefa["status"] !== "concluida"): ?>
                    <a href="concluir.php?id=<?= $tarefa["id"] ?>" class="btn btn-outline-success btn-sm" title="Concluir">
                      <i class="bi bi-check-lg"></i> Concluir
                    </a>
                  <?php endif; ?>
                  <a
                    href="excluir.php?id=<?= $tarefa["id"] ?>"
                    class="btn btn-outline-danger btn-sm"
                    title="Excluir"
                    onclick="return confirm('Deseja realmente excluir esta tarefa?')"
                  >
                    <i class="bi bi-trash"></i> Excluir
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>
