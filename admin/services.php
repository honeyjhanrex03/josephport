<?php 
require_once 'includes/header.php'; 

// Automatically clear out old FontAwesome classes from the database
$pdo->exec("UPDATE services SET icon = '' WHERE icon LIKE 'fa-%'");

// Handle Delete Service
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM services WHERE id = ?");
    $stmt->execute([$id]);
    $_SESSION['success'] = "Service deleted successfully!";
    echo "<script>window.location.href='';</script>";
    exit;
}

// Handle Add/Edit Service
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_service'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $icon = $_POST['icon_url']; // URL
    
    // Fetch old icon path if editing
    if (!empty($_POST['service_id'])) {
        $stmtOld = $pdo->prepare("SELECT icon FROM services WHERE id = ?");
        $stmtOld->execute([$_POST['service_id']]);
        $oldIcon = $stmtOld->fetchColumn();
        if (empty($icon) && empty($_FILES['icon_file']['name'])) {
            $icon = $oldIcon; // Keep old if nothing new provided
        }
    }
    
    // Handle File Upload
    if (isset($_FILES['icon_file']) && $_FILES['icon_file']['error'] == 0) {
        if (!is_dir('../assets/images/services')) {
            mkdir('../assets/images/services', 0777, true);
        }
        $filename = time() . '_' . basename($_FILES['icon_file']['name']);
        $target = '../assets/images/services/' . $filename;
        if (move_uploaded_file($_FILES['icon_file']['tmp_name'], $target)) {
            $icon = 'assets/images/services/' . $filename; // Override with uploaded file
        }
    }
    
    if (!empty($_POST['service_id'])) {
        // Edit
        $stmt = $pdo->prepare("UPDATE services SET name=?, icon=?, description=? WHERE id=?");
        $stmt->execute([$name, $icon, $description, $_POST['service_id']]);
        $_SESSION['success'] = "Service updated successfully!";
    } else {
        // Add
        $stmt = $pdo->prepare("INSERT INTO services (name, icon, description) VALUES (?, ?, ?)");
        $stmt->execute([$name, $icon, $description]);
        $_SESSION['success'] = "Service added successfully!";
    }
    echo "<script>window.location.href='';</script>";
    exit;
}

// Fetch existing data
$services = $pdo->query("SELECT * FROM services")->fetchAll();

// Check if Edit Mode
$editService = null;
if (isset($_GET['edit_id'])) {
    $stmt = $pdo->prepare("SELECT * FROM services WHERE id = ?");
    $stmt->execute([$_GET['edit_id']]);
    $editService = $stmt->fetch();
}
?>

<div class="page-title">
    <span>MANAGE SERVICES</span>
</div>

<div class="admin-card mb-4">
    <h5 class="mb-4"><?= $editService ? 'Edit Service' : 'Add Service' ?></h5>
    <form action="" method="POST" enctype="multipart/form-data">
        <?php if($editService): ?>
            <input type="hidden" name="service_id" value="<?= $editService['id'] ?>">
        <?php endif; ?>
        <div class="row g-4">
            <div class="col-md-4">
                <label class="form-label">Service Name *</label>
                <input type="text" name="name" class="form-control" required value="<?= $editService ? htmlspecialchars($editService['name']) : '' ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Upload Icon Image</label>
                <input type="file" name="icon_file" class="form-control">
                <small class="text-muted">Overrides URL below if selected</small>
            </div>
            <div class="col-md-4">
                <label class="form-label">OR Enter Image URL (Colored Logo)</label>
                <?php 
                    $iconVal = $editService ? htmlspecialchars($editService['icon']) : '';
                    if(strpos($iconVal, 'fa-') !== false) $iconVal = ''; 
                ?>
                <input type="text" name="icon_url" class="form-control" value="<?= $iconVal ?>" placeholder="e.g. devicon link">
            </div>
            <div class="col-12">
                <label class="form-label">Description *</label>
                <textarea name="description" class="form-control" rows="4" required><?= $editService ? htmlspecialchars($editService['description']) : '' ?></textarea>
            </div>
            <div class="col-12 mt-4">
                <button type="submit" name="save_service" class="btn btn-primary">
                    <?= $editService ? 'Update Service' : 'Add Service' ?>
                </button>
                <?php if($editService): ?>
                    <a href="services" class="btn btn-outline-secondary ms-2">Cancel Edit</a>
                <?php endif; ?>
            </div>
        </div>
    </form>
</div>

<div class="admin-card">
    <h5 class="mb-4">Existing Services</h5>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th width="10%">Image</th>
                    <th width="20%">Service Name</th>
                    <th width="50%">Description</th>
                    <th width="20%">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($services as $service): ?>
                <tr>
                    <td>
                        <?php 
                            $imgSrc = htmlspecialchars($service['icon']);
                            if(strpos($imgSrc, 'assets/images/services/') === 0) {
                                $imgSrc = '../' . $imgSrc;
                            }
                            if(empty($imgSrc) || strpos($imgSrc, 'fa-') !== false) {
                                // Default inline SVG placeholder to avoid broken image links
                                $imgSrc = 'data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="50" height="50"><rect width="50" height="50" fill="%23333"/><text x="50%" y="50%" fill="%23fff" font-family="sans-serif" font-size="12" text-anchor="middle" dy=".3em">IMG</text></svg>';
                            }
                        ?>
                        <img src="<?= $imgSrc ?>" alt="<?= htmlspecialchars($service['name']) ?>" style="width: 40px; height: 40px; object-fit: contain; border-radius: 4px;">
                    </td>
                    <td><strong><?= htmlspecialchars($service['name']) ?></strong></td>
                    <td><?= htmlspecialchars($service['description']) ?></td>
                    <td style="white-space: nowrap;">
                        <a href="services?edit_id=<?= $service['id'] ?>" class="btn btn-sm btn-primary py-1 px-2"><i class="fa-solid fa-pen-to-square"></i></a>
                        <button onclick="confirmDelete('services.php?delete=<?= $service['id'] ?>')" class="btn btn-sm btn-danger py-1 px-2"><i class="fa-solid fa-trash"></i></button>
                    </td>
                </tr>
                <?php endforeach; ?>
                
                <?php if(empty($services)): ?>
                <tr>
                    <td colspan="4" class="text-center text-muted py-4">No services recorded yet.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
