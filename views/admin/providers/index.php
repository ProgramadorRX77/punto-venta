<?php
require_once __DIR__ . '/../../../controllers/ProviderController.php';

$providerController = new ProviderController();
$data = $providerController->index();

$page_title = 'Gestión de Proveedores';
$extra_css = 'datatables.css';
$extra_js = 'admin/providers.js';

include_once __DIR__ . '/../../../includes/header.php';
?>

<div class="admin-container">
    <?php include_once __DIR__ . '/../sidebar.php'; ?>

    <main class="main-content">
        <header class="content-header">
            <h1>Gestión de Proveedores</h1><br>
            <a href="create.php" class="btn-primary">
                <i class="fas fa-plus"></i> Nuevo Proveedor
            </a>
        </header><br>

        <div class="content-body">
            <!-- Search Bar -->
            <div class="search-bar">
                <form method="GET" action="">
                    <input type="text" name="search" placeholder="Buscar por RNC o nombre de empresa..."
                        value="<?php echo htmlspecialchars($data['search']); ?>">
                    <button type="submit">
                        <i class="fas fa-search"></i> Buscar
                    </button>
                    <?php if ($data['search']): ?>
                        <a href="index.php" class="btn-clear">Limpiar</a>
                    <?php endif; ?>
                </form>
            </div>

            <!-- Providers Table -->
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>RNC</th>
                            <th>Empresa</th>
                            <th>Contacto</th>
                            <th>Teléfono</th>
                            <th>Email</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($data['providers'])): ?>
                            <tr>
                                <td colspan="7" class="text-center">No hay proveedores registrados</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($data['providers'] as $provider): ?>
                                <tr>
                                    <td><?php echo $provider['rnc']; ?></td>
                                    <td><strong><?php echo htmlspecialchars($provider['company_name']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($provider['contact_name'] ?? 'N/A'); ?></td>
                                    <td><?php echo $provider['phone'] ?? 'N/A'; ?></td>
                                    <td><?php echo $provider['email'] ?? 'N/A'; ?></td>
                                    <td>
                                        <span
                                            class="status-badge <?php echo $provider['is_active'] ? 'active' : 'inactive'; ?>">
                                            <?php echo $provider['is_active'] ? 'Activo' : 'Inactivo'; ?>
                                        </span>
                                    </td>
                                    <td class="actions">
                                        <a href="edit.php?id=<?php echo $provider['id']; ?>" class="btn-edit" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button
                                            onclick="deleteProvider(<?php echo $provider['id']; ?>, '<?php echo addslashes($provider['company_name']); ?>')"
                                            class="btn-delete" title="Eliminar">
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
    </main>
</div>

<style>
    .btn-primary {
        background: #3498db;
        color: white;
        padding: 10px 20px;
        border-radius: 5px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-primary:hover {
        background: #2980b9;
    }

    .search-bar {
        margin-bottom: 20px;
    }

    .search-bar form {
        display: flex;
        gap: 10px;
    }

    .search-bar input {
        flex: 1;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 14px;
    }

    .search-bar button,
    .btn-clear {
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .search-bar button {
        background: #3498db;
        color: white;
    }

    .btn-clear {
        background: #95a5a6;
        color: white;
    }

    .table-responsive {
        overflow-x: auto;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 8px;
        overflow: hidden;
    }

    .data-table th,
    .data-table td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #ecf0f1;
    }

    .data-table th {
        background: #f8f9fa;
        font-weight: 600;
        color: #2c3e50;
    }

    .data-table tr:hover {
        background: #f8f9fa;
    }

    .status-badge {
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
    }

    .status-badge.active {
        background: #d4edda;
        color: #155724;
    }

    .status-badge.inactive {
        background: #f8d7da;
        color: #721c24;
    }

    .actions {
        display: flex;
        gap: 8px;
    }

    .actions a,
    .actions button {
        padding: 5px 10px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        text-decoration: none;
        font-size: 14px;
        transition: all 0.3s;
    }

    .btn-edit {
        background: #3498db;
        color: white;
    }

    .btn-edit:hover {
        background: #2980b9;
    }

    .btn-delete {
        background: #e74c3c;
        color: white;
    }

    .btn-delete:hover {
        background: #c0392b;
    }

    .pagination {
        display: flex;
        justify-content: center;
        gap: 5px;
        margin-top: 20px;
    }

    .pagination a {
        padding: 8px 12px;
        border: 1px solid #ddd;
        text-decoration: none;
        color: #3498db;
        border-radius: 4px;
        transition: all 0.3s;
    }

    .pagination a:hover {
        background: #3498db;
        color: white;
    }

    .pagination a.active {
        background: #3498db;
        color: white;
        border-color: #3498db;
    }

    .text-center {
        text-align: center;
    }
</style>

<script>
    function deleteProvider(id, name) {
        if (confirm(`¿Está seguro de eliminar el proveedor "${name}"?\nEsta acción no se puede deshacer.`)) {
            fetch('../../../api/providers_api.php', {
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
                        alert('Proveedor eliminado exitosamente');
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    alert('Error al eliminar el proveedor');
                });
        }
    }
</script>

<?php include_once __DIR__ . '/../../../includes/footer.php'; ?>