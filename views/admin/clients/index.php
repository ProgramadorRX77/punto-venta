<?php
require_once __DIR__ . '/../../../controllers/ClientController.php';

$clientController = new ClientController();
$data = $clientController->index();

$page_title = 'Gestión de Clientes';

include_once __DIR__ . '/../../../includes/header.php';
?>

<div class="admin-wrapper">
    <?php include_once __DIR__ . '/../sidebar.php'; ?>

    <main class="main-content">
        <div class="top-bar">
            <button class="menu-toggle" id="menuToggle">
                <i class="fas fa-bars"></i>
            </button>
            <div class="page-title">
                <h1>Gestión de Clientes</h1>
            </div>
            <div class="user-info">
                <span class="user-name"><?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                <div class="user-avatar">
                    <?php echo strtoupper(substr($_SESSION['full_name'], 0, 1)); ?>
                </div>
            </div>
        </div>

        <div class="content-area">
            <div class="data-card">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h3><i class="fas fa-users"></i> Listado de Clientes</h3>
                    <a href="create.php" class="btn-primary">
                        <i class="fas fa-plus"></i> Nuevo Cliente
                    </a>
                </div>

                <!-- Search Bar -->
                <div class="search-bar">
                    <form method="GET" action="">
                        <input type="text" name="search" placeholder="Buscar por nombre, RNC, teléfono o email..."
                            value="<?php echo htmlspecialchars($data['search']); ?>">
                        <button type="submit">
                            <i class="fas fa-search"></i> Buscar
                        </button>
                        <?php if ($data['search']): ?>
                            <a href="index.php" class="btn-secondary">Limpiar</a>
                        <?php endif; ?>
                    </form>
                </div>

                <!-- Clients Table -->
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>RNC</th>
                                <th>Teléfono</th>
                                <th>Email</th>
                                <th>Dirección</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($data['clients'])): ?>
                                <tr>
                                    <td colspan="7" class="text-center">No hay clientes registrados</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($data['clients'] as $client): ?>
                                    <tr>
                                        <td><?php echo $client['id']; ?></td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($client['name']); ?></strong>
                                        </td>
                                        <td><?php echo $client['rnc'] ?? 'N/A'; ?></td>
                                        <td><?php echo $client['phone'] ?? 'N/A'; ?></td>
                                        <td><?php echo $client['email'] ?? 'N/A'; ?></td>
                                        <td><?php echo $client['address'] ? htmlspecialchars(substr($client['address'], 0, 50)) . (strlen($client['address']) > 50 ? '...' : '') : 'N/A'; ?></td>
                                        <td class="actions">
                                            <a href="view.php?id=<?php echo $client['id']; ?>" class="btn-icon btn-view" title="Ver Detalle">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="edit.php?id=<?php echo $client['id']; ?>" class="btn-icon btn-edit" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button onclick="deleteClient(<?php echo $client['id']; ?>, '<?php echo addslashes($client['name']); ?>')"
                                                class="btn-icon btn-delete" title="Eliminar">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if ($data['totalPages'] > 1): ?>
                    <div class="pagination">
                        <?php for ($i = 1; $i <= $data['totalPages']; $i++): ?>
                            <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($data['search']); ?>"
                                class="<?php echo $i == $data['currentPage'] ? 'active' : ''; ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>

<script>
    function deleteClient(id, name) {
        if (confirm(`¿Está seguro de eliminar el cliente "${name}"?\nEsta acción no se puede deshacer.`)) {
            fetch('../../../api/clients_api.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        action: 'delete',
                        id: id
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Cliente eliminado exitosamente');
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    alert('Error al eliminar el cliente');
                });
        }
    }

    // Toggle sidebar en móvil
    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.getElementById('sidebar');

    if (menuToggle) {
        menuToggle.addEventListener('click', function() {
            sidebar.classList.toggle('active');
        });
    }
</script>

<?php include_once __DIR__ . '/../../../includes/footer.php'; ?>