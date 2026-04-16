<?php
require_once __DIR__ . '/../../../controllers/BackupController.php';

$backupController = new BackupController();
$backups = $backupController->getBackups();
$stats = $backupController->getStats();

$page_title = 'Gestión de Backups';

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
                <h1>Gestión de Backups</h1>
            </div>
            <div class="user-info">
                <span class="user-name"><?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                <div class="user-avatar">
                    <?php echo strtoupper(substr($_SESSION['full_name'], 0, 1)); ?>
                </div>
            </div>
        </div>

        <div class="content-area">
            <!-- Tarjetas de estadísticas -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <i class="fas fa-database"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['total_backups']; ?></h3>
                        <p>Total Backups</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green">
                        <i class="fas fa-hdd"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['total_size']; ?></h3>
                        <p>Espacio Ocupado</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon orange">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['last_backup']; ?></h3>
                        <p>Último Backup</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon purple">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['disk_free']; ?></h3>
                        <p>Espacio Libre en Disco</p>
                    </div>
                </div>
            </div>

            <!-- Botones de acción -->
            <div class="actions-card">
                <button onclick="createBackup()" class="btn-primary btn-large">
                    <i class="fas fa-plus-circle"></i> Crear Backup Manual
                </button>
                <button onclick="refreshList()" class="btn-secondary">
                    <i class="fas fa-sync-alt"></i> Refrescar
                </button>
            </div>

            <!-- Lista de Backups -->
            <div class="data-card">
                <h3><i class="fas fa-list"></i> Backups Disponibles</h3>
                <div class="table-responsive">
                    <table class="data-table" id="backupsTable">
                        <thead>
                            <tr>
                                <th>Nombre del Archivo</th>
                                <th>Fecha</th>
                                <th>Tamaño</th>
                                <th>Tipo</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($backups)): ?>
                                <tr>
                                    <td colspan="5" class="text-center">No hay backups disponibles. Cree el primer backup.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($backups as $backup): ?>
                                    <tr>
                                        <td>
                                            <code><?php echo $backup['filename']; ?></code>
                                        </td>
                                        <td><?php echo $backup['date']; ?></td>
                                        <td><?php echo $backup['size']; ?></td>
                                        <td>
                                            <span
                                                class="badge <?php echo $backup['type'] == 'Manual' ? 'badge-primary' : 'badge-info'; ?>">
                                                <?php echo $backup['type']; ?>
                                            </span>
                                        </td>
                                        <td class="actions">
                                            <button onclick="downloadBackup('<?php echo $backup['filename']; ?>')"
                                                class="btn-icon btn-download" title="Descargar">
                                                <i class="fas fa-download"></i>
                                            </button>
                                            <button onclick="restoreBackup('<?php echo $backup['filename']; ?>')"
                                                class="btn-icon btn-restore" title="Restaurar">
                                                <i class="fas fa-undo-alt"></i>
                                            </button>
                                            <button onclick="deleteBackup('<?php echo $backup['filename']; ?>')"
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
            </div>
        </div>
    </main>
</div>

<!-- Modal de Progreso -->
<div id="progressModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Procesando...</h3>
        </div>
        <div class="modal-body">
            <div class="progress-container">
                <div class="progress-bar"></div>
                <p class="progress-text">Creando backup, por favor espere...</p>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Confirmación -->
<div id="confirmModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Confirmar Acción</h3>
            <span class="close">&times;</span>
        </div>
        <div class="modal-body">
            <p id="confirmMessage"></p>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-cancel">Cancelar</button>
            <button type="button" class="btn-confirm" onclick="executeConfirmedAction()">Confirmar</button>
        </div>
    </div>
</div>

<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
    }

    .stat-icon.blue {
        background: #eff6ff;
        color: #3b82f6;
    }

    .stat-icon.green {
        background: #ecfdf5;
        color: #10b981;
    }

    .stat-icon.orange {
        background: #fff7ed;
        color: #f59e0b;
    }

    .stat-icon.purple {
        background: #f5f3ff;
        color: #8b5cf6;
    }

    .stat-info h3 {
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 5px;
        color: #1e293b;
    }

    .stat-info p {
        color: #64748b;
        font-size: 14px;
    }

    .actions-card {
        background: white;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 25px;
        display: flex;
        gap: 15px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .btn-large {
        padding: 12px 24px;
        font-size: 16px;
    }

    .btn-primary {
        background: #3b82f6;
        color: white;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
    }

    .btn-primary:hover {
        background: #2563eb;
        transform: translateY(-2px);
    }

    .btn-secondary {
        background: #64748b;
        color: white;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 24px;
        font-size: 16px;
    }

    .data-card {
        background: white;
        border-radius: 16px;
        padding: 25px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .data-card h3 {
        margin-bottom: 20px;
        color: #1e293b;
    }

    .badge {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
    }

    .badge-primary {
        background: #dbeafe;
        color: #1e40af;
    }

    .badge-info {
        background: #e0f2fe;
        color: #075985;
    }

    .btn-icon {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        cursor: pointer;
        transition: all 0.2s;
    }

    .btn-download {
        background: #10b981;
        color: white;
    }

    .btn-download:hover {
        background: #059669;
    }

    .btn-restore {
        background: #f59e0b;
        color: white;
    }

    .btn-restore:hover {
        background: #d97706;
    }

    .btn-delete {
        background: #ef4444;
        color: white;
    }

    .btn-delete:hover {
        background: #dc2626;
    }

    .progress-container {
        text-align: center;
        padding: 20px;
    }

    .progress-bar {
        width: 0%;
        height: 8px;
        background: #3b82f6;
        border-radius: 4px;
        transition: width 0.3s;
        margin: 20px 0;
    }

    .progress-text {
        color: #64748b;
        margin-top: 10px;
    }

    .modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }

    .btn-cancel {
        background: #64748b;
        color: white;
        padding: 8px 16px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
    }

    .btn-confirm {
        background: #ef4444;
        color: white;
        padding: 8px 16px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
    }

    code {
        background: #f1f5f9;
        padding: 4px 8px;
        border-radius: 6px;
        font-size: 12px;
    }
</style>

<script>
    let pendingAction = null;
    let pendingFilename = null;

    function createBackup() {
        document.getElementById('progressModal').style.display = 'flex';

        fetch('../../../api/backup_api.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'create'
                })
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById('progressModal').style.display = 'none';

                if (data.success) {
                    alert('Backup creado exitosamente:\n' + data.filename);
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                document.getElementById('progressModal').style.display = 'none';
                alert('Error al crear el backup');
            });
    }

    function downloadBackup(filename) {
        window.location.href = '../../../api/backup_api.php?action=download&filename=' + encodeURIComponent(filename);
    }

    function restoreBackup(filename) {
        pendingAction = 'restore';
        pendingFilename = filename;
        document.getElementById('confirmMessage').innerHTML = '¿Está seguro de restaurar este backup?<br><br>' +
            '<strong>Archivo:</strong> ' + filename + '<br>' +
            '<strong>Fecha:</strong> ' + new Date().toLocaleString() + '<br><br>' +
            '<span style="color: red;">⚠️ Advertencia: Esta acción sobrescribirá todos los datos actuales.</span>';
        document.getElementById('confirmModal').style.display = 'flex';
    }

    function deleteBackup(filename) {
        pendingAction = 'delete';
        pendingFilename = filename;
        document.getElementById('confirmMessage').innerHTML = '¿Está seguro de eliminar este backup?<br><br>' +
            '<strong>Archivo:</strong> ' + filename + '<br><br>' +
            'Esta acción no se puede deshacer.';
        document.getElementById('confirmModal').style.display = 'flex';
    }

    function executeConfirmedAction() {
        document.getElementById('confirmModal').style.display = 'none';

        if (pendingAction === 'restore') {
            document.getElementById('progressModal').style.display = 'flex';

            fetch('../../../api/backup_api.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        action: 'restore',
                        filename: pendingFilename
                    })
                })
                .then(response => response.json())
                .then(data => {
                    document.getElementById('progressModal').style.display = 'none';
                    if (data.success) {
                        alert('Base de datos restaurada exitosamente');
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    document.getElementById('progressModal').style.display = 'none';
                    alert('Error al restaurar el backup');
                });
        } else if (pendingAction === 'delete') {
            fetch('../../../api/backup_api.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        action: 'delete',
                        filename: pendingFilename
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Backup eliminado exitosamente');
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    alert('Error al eliminar el backup');
                });
        }
    }

    function refreshList() {
        location.reload();
    }

    // Cerrar modales
    document.querySelectorAll('.close, .btn-cancel').forEach(el => {
        el.addEventListener('click', function() {
            document.getElementById('confirmModal').style.display = 'none';
        });
    });

    window.onclick = function(event) {
        if (event.target.classList.contains('modal')) {
            event.target.style.display = 'none';
        }
    }

    // Toggle sidebar
    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.getElementById('sidebar');
    if (menuToggle) {
        menuToggle.addEventListener('click', () => sidebar.classList.toggle('active'));
    }
</script>

<?php include_once __DIR__ . '/../../../includes/footer.php'; ?>