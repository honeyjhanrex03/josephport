<?php 
require_once '../config/db.php';

// Handle AJAX Sort Request
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'update_order') {
    $order = $_POST['order'] ?? [];
    foreach($order as $index => $id) {
        $stmt = $pdo->prepare("UPDATE certificates SET display_order = ? WHERE id = ?");
        $stmt->execute([$index, $id]);
    }
    header('Content-Type: application/json');
    echo json_encode(['success' => true]);
    exit;
}

require_once 'includes/header.php'; 

// Automatically update the database schema if missing columns for advanced certificate view
try {
    $pdo->query("SELECT month FROM certificates LIMIT 1");
} catch (Exception $e) {
    // Columns don't exist, let's add them to the database safely
    $pdo->exec("ALTER TABLE certificates 
                ADD COLUMN month VARCHAR(50) DEFAULT NULL,
                ADD COLUMN year VARCHAR(50) DEFAULT NULL,
                ADD COLUMN image VARCHAR(255) DEFAULT NULL,
                ADD COLUMN keywords VARCHAR(255) DEFAULT NULL,
                ADD COLUMN description TEXT DEFAULT NULL");
}

try {
    $pdo->query("SELECT display_order FROM certificates LIMIT 1");
} catch (Exception $e) {
    $pdo->exec("ALTER TABLE certificates ADD COLUMN display_order INT DEFAULT 0");
}

// Handle Delete Certificate
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM certificates WHERE id = ?");
    $stmt->execute([$id]);
    $_SESSION['success'] = "Certificate deleted successfully!";
    echo "<script>window.location.href='';</script>";
    exit;
}

// Handle Add/Edit Certificate
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_cert'])) {
    $title = $_POST['title'];
    $issuer = $_POST['issuer'];
    $month = $_POST['month'];
    $year = $_POST['year'];
    $keywords = $_POST['keywords'];
    $description = $_POST['description'];
    $display_order = $_POST['display_order'] ?? 0;
    
    // Simple image logic: if there is a file, handle it. Else keep old or leave blank.
    $imagePath = "";
    if (!empty($_POST['cert_id'])) {
        // Fetch old image just in case
        $stmtOld = $pdo->prepare("SELECT image FROM certificates WHERE id = ?");
        $stmtOld->execute([$_POST['cert_id']]);
        $imagePath = $stmtOld->fetchColumn();
    }
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        // Create directory if not exists
        if (!is_dir('../assets/images/certificates')) {
            mkdir('../assets/images/certificates', 0777, true);
        }
        $filename = time() . '_' . basename($_FILES['image']['name']);
        $target = '../assets/images/certificates/' . $filename;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            $imagePath = 'assets/images/certificates/' . $filename;
        }
    }
    
    if (!empty($_POST['cert_id'])) {
        // Edit
        $stmt = $pdo->prepare("UPDATE certificates SET title=?, issuer=?, month=?, year=?, image=?, keywords=?, description=?, display_order=? WHERE id=?");
        $stmt->execute([$title, $issuer, $month, $year, $imagePath, $keywords, $description, $display_order, $_POST['cert_id']]);
        $_SESSION['success'] = "Certificate updated successfully!";
    } else {
        // Add
        $stmt = $pdo->prepare("INSERT INTO certificates (title, issuer, month, year, image, keywords, description, display_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$title, $issuer, $month, $year, $imagePath, $keywords, $description, $display_order]);
        $_SESSION['success'] = "Certificate added successfully!";
    }
    echo "<script>window.location.href='';</script>";
    exit;
}

// Fetch existing data
$certificates = $pdo->query("SELECT * FROM certificates ORDER BY display_order ASC, year DESC, id DESC")->fetchAll();

// Check if Edit Mode
$editCert = null;
if (isset($_GET['edit_id'])) {
    $stmt = $pdo->prepare("SELECT * FROM certificates WHERE id = ?");
    $stmt->execute([$_GET['edit_id']]);
    $editCert = $stmt->fetch();
}
?>

<div class="page-title">
    <span>MANAGE CERTIFICATES</span>
</div>

<div class="admin-card mb-4">
    <h5 class="mb-4"><?= $editCert ? 'Edit Certificate' : 'Add Certificate' ?></h5>
    <form action="" method="POST" enctype="multipart/form-data">
        <?php if($editCert): ?>
            <input type="hidden" name="cert_id" value="<?= $editCert['id'] ?>">
        <?php endif; ?>
        <div class="row g-4">
            <div class="col-12">
                <label class="form-label">Title *</label>
                <input type="text" name="title" class="form-control" required value="<?= $editCert ? htmlspecialchars($editCert['title']) : '' ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Issued By *</label>
                <input type="text" name="issuer" class="form-control" required value="<?= $editCert ? htmlspecialchars($editCert['issuer']) : '' ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Month *</label>
                <select name="month" class="form-select" required>
                    <option value="">Select Month</option>
                    <?php 
                    $months = ['January','February','March','April','May','June','July','August','September','October','November','December'];
                    foreach($months as $m) {
                        $selected = ($editCert && $editCert['month'] == $m) ? 'selected' : '';
                        echo "<option value=\"$m\" $selected>$m</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Year *</label>
                <input type="number" name="year" class="form-control" required value="<?= $editCert ? htmlspecialchars($editCert['year']) : date('Y') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Certificate Image <?= $editCert && $editCert['image'] ? '(Leave blank to keep existing)' : '*' ?></label>
                <input type="file" name="image" class="form-control" <?= $editCert ? '' : 'required' ?>>
                <small class="text-muted">JPG/PNG only, max 2MB</small>
            </div>
            <div class="col-md-12">
                <label class="form-label">Keywords (comma-separated)</label>
                <input type="text" name="keywords" class="form-control" value="<?= $editCert ? htmlspecialchars($editCert['keywords']) : '' ?>" placeholder="e.g. .NET Framework, C# Programming">
            </div>
            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="4"><?= $editCert ? htmlspecialchars($editCert['description']) : '' ?></textarea>
            </div>
            <div class="col-12 mt-4">
                <button type="submit" name="save_cert" class="btn btn-primary">
                    <?= $editCert ? 'Update Certificate' : 'Add Certificate' ?>
                </button>
                <?php if($editCert): ?>
                    <a href="certificates" class="btn btn-outline-secondary ms-2">Cancel Edit</a>
                <?php endif; ?>
            </div>
        </div>
    </form>
</div>

<div class="admin-card">
    <h5 class="mb-4">Existing Certificates</h5>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th style="width: 40px;"></th>
                    <th>Image</th>
                    <th>Title & Issuer</th>
                    <th>Date</th>
                    <th>Keywords</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="sortable-certificates">
                <?php foreach($certificates as $cert): ?>
                <tr data-id="<?= $cert['id'] ?>" style="cursor: grab;">
                    <td class="text-center"><i class="fa-solid fa-grip-vertical text-muted fs-5 drag-handle"></i></td>
                    <td>
                        <?php if($cert['image']): ?>
                            <img src="../<?= htmlspecialchars($cert['image']) ?>" alt="cert" style="width:60px; height:auto; border-radius:4px; border:1px solid #444;">
                        <?php else: ?>
                            <div class="bg-dark text-muted text-center rounded" style="width:60px; height:40px; line-height:40px;">No Img</div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <strong><?= htmlspecialchars($cert['title']) ?></strong><br>
                        <small class="text-muted"><?= htmlspecialchars($cert['issuer']) ?></small>
                    </td>
                    <td><?= htmlspecialchars($cert['month']) ?> <?= htmlspecialchars($cert['year']) ?></td>
                    <td><small><?= htmlspecialchars($cert['keywords']) ?></small></td>
                    <td style="white-space: nowrap;">
                        <a href="certificates?edit_id=<?= $cert['id'] ?>" class="btn btn-sm btn-primary py-1 px-2"><i class="fa-solid fa-pen-to-square"></i></a>
                        <button onclick="confirmDelete('certificates.php?delete=<?= $cert['id'] ?>')" class="btn btn-sm btn-danger py-1 px-2"><i class="fa-solid fa-trash"></i></button>
                    </td>
                </tr>
                <?php endforeach; ?>
                
                <?php if(empty($certificates)): ?>
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">No certificates recorded yet.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var el = document.getElementById('sortable-certificates');
    if(el) {
        Sortable.create(el, {
            animation: 150,
            handle: '.drag-handle',
            ghostClass: 'bg-dark',
            onEnd: function () {
                var order = [];
                el.querySelectorAll('tr[data-id]').forEach(function(row) {
                    order.push(row.getAttribute('data-id'));
                });
                
                var formData = new FormData();
                formData.append('action', 'update_order');
                order.forEach(function(id) {
                    formData.append('order[]', id);
                });
                
                fetch('certificates', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: 'Order saved automatically!',
                            showConfirmButton: false,
                            timer: 2000,
                            background: '#1a1a1a',
                            color: '#fff'
                        });
                    }
                });
            }
        });
    }
});
</script>

<?php require_once 'includes/footer.php'; ?>
