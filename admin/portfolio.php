<?php 
require_once 'includes/header.php'; 

try {
    $pdo->exec("ALTER TABLE projects MODIFY image TEXT");
} catch (Exception $e) { }

// Handle Delete Project
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM projects WHERE id = ?");
    $stmt->execute([$id]);
    $_SESSION['success'] = "Project deleted successfully!";
    echo "<script>window.location.href='';</script>";
    exit;
}

// Handle Add/Edit Project
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_project'])) {
    $title = $_POST['title'];
    $url = $_POST['url'];
    $client = $_POST['client'];
    $date = $_POST['date'];
    $category = $_POST['category']; // Maps to category
    $description = $_POST['description'];
    
    // Advanced multi-image logic
    $existingImages = [];
    if (!empty($_POST['project_id'])) {
        $stmtOld = $pdo->prepare("SELECT image FROM projects WHERE id = ?");
        $stmtOld->execute([$_POST['project_id']]);
        $oldImageStr = $stmtOld->fetchColumn();
        if ($oldImageStr) {
            $decoded = json_decode($oldImageStr, true);
            if (is_string($decoded)) {
                $decoded2 = json_decode($decoded, true);
                if (is_array($decoded2)) $decoded = $decoded2;
            }
            if (is_array($decoded)) {
                $existingImages = $decoded;
            } else {
                $existingImages = [$oldImageStr];
            }
        }
    }
    
    // Process image deletions
    if (isset($_POST['delete_images']) && is_array($_POST['delete_images'])) {
        foreach ($_POST['delete_images'] as $indexToDelete) {
            if (isset($existingImages[$indexToDelete])) {
                // Optionally unlink the file here
                unset($existingImages[$indexToDelete]);
            }
        }
        $existingImages = array_values($existingImages); // Re-index
    }
    
    // Check if main image was uploaded
    if (isset($_FILES['main_image']) && $_FILES['main_image']['error'] == 0) {
        if (!is_dir('../assets/images/portfolio')) mkdir('../assets/images/portfolio', 0777, true);
        $filename = time() . '_main_' . basename($_FILES['main_image']['name']);
        $target = '../assets/images/portfolio/' . $filename;
        if (move_uploaded_file($_FILES['main_image']['tmp_name'], $target)) {
            $newMain = 'assets/images/portfolio/' . $filename;
            if (empty($existingImages)) {
                $existingImages[0] = $newMain;
            } else {
                $existingImages[0] = $newMain; // Replace index 0
            }
        }
    }
    
    // Check if carousel images were uploaded
    if (isset($_FILES['carousel_images']) && !empty($_FILES['carousel_images']['name'][0])) {
        if (!is_dir('../assets/images/portfolio')) mkdir('../assets/images/portfolio', 0777, true);
        foreach ($_FILES['carousel_images']['tmp_name'] as $key => $tmp_name) {
            if ($_FILES['carousel_images']['error'][$key] == 0) {
                $filename = time() . '_car_' . $key . '_' . basename($_FILES['carousel_images']['name'][$key]);
                $target = '../assets/images/portfolio/' . $filename;
                if (move_uploaded_file($tmp_name, $target)) {
                    $existingImages[] = 'assets/images/portfolio/' . $filename; // Append
                }
            }
        }
    }
    
    $imagePath = !empty($existingImages) ? json_encode(array_values(array_filter($existingImages))) : "";
    
    if (!empty($_POST['project_id'])) {
        // Edit
        $stmt = $pdo->prepare("UPDATE projects SET title=?, url=?, client=?, project_date=?, tech_stack=?, description=?, image=? WHERE id=?");
        $stmt->execute([$title, $url, $client, $date, $category, $description, $imagePath, $_POST['project_id']]);
        $_SESSION['success'] = "Project updated successfully!";
    } else {
        // Add
        $stmt = $pdo->prepare("INSERT INTO projects (title, url, client, project_date, tech_stack, description, image) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$title, $url, $client, $date, $category, $description, $imagePath]);
        $_SESSION['success'] = "Project added successfully!";
    }
    echo "<script>window.location.href='';</script>";
    exit;
}

// Fetch existing data
$projects = $pdo->query("SELECT * FROM projects ORDER BY id DESC")->fetchAll();

// Check if Edit Mode
$editProject = null;
if (isset($_GET['edit_id'])) {
    $stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ?");
    $stmt->execute([$_GET['edit_id']]);
    $editProject = $stmt->fetch();
}
?>

<div class="page-title">
    <span>MANAGE PORTFOLIO</span>
</div>

<div class="admin-card mb-4">
    <h5 class="mb-4"><?= $editProject ? 'Edit Project' : 'Add Project' ?></h5>
    <form action="" method="POST" enctype="multipart/form-data">
        <?php if($editProject): ?>
            <input type="hidden" name="project_id" value="<?= $editProject['id'] ?>">
        <?php endif; ?>
        <div class="row g-4">
            <div class="col-md-6">
                <label class="form-label">Project Title *</label>
                <input type="text" name="title" class="form-control" required value="<?= $editProject ? htmlspecialchars($editProject['title']) : '' ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Project URL / Link</label>
                <input type="url" name="url" class="form-control" value="<?= $editProject ? htmlspecialchars($editProject['url']) : '' ?>" placeholder="https://...">
            </div>
            <div class="col-md-6">
                <label class="form-label">Client</label>
                <input type="text" name="client" class="form-control" value="<?= $editProject ? htmlspecialchars($editProject['client']) : '' ?>" placeholder="e.g. DNSC">
            </div>
            <div class="col-md-6">
                <label class="form-label">Project Date</label>
                <input type="text" name="date" class="form-control" value="<?= $editProject ? htmlspecialchars($editProject['project_date']) : '' ?>" placeholder="e.g. May 2024">
            </div>
            <div class="col-12">
                <label class="form-label">Category / Tech Stack</label>
                <input type="text" name="category" class="form-control" value="<?= $editProject ? htmlspecialchars($editProject['tech_stack']) : '' ?>" placeholder="e.g. filter-web, Web Development">
            </div>
            <div class="col-12">
            <div class="col-12">
                <label class="form-label fw-bold">Main Project Image (Replaces First Image)</label>
                <div class="d-flex align-items-center bg-dark bg-opacity-50 p-2 rounded border border-secondary border-opacity-25">
                    <input type="file" name="main_image" class="form-control bg-transparent text-white border-0" style="flex-grow: 1;">
                </div>
                <small class="text-muted d-block mt-1">Leave empty to keep existing main image</small>
            </div>
            
            <?php 
            if ($editProject && !empty($editProject['image'])) {
                $decoded = json_decode($editProject['image'], true);
                if (is_string($decoded)) {
                    $decoded2 = json_decode($decoded, true);
                    if (is_array($decoded2)) $decoded = $decoded2;
                }
                
                $currentImages = is_array($decoded) ? $decoded : [$editProject['image']];
                
                if (!empty($currentImages)):
            ?>
            <div class="col-12">
                <label class="form-label fw-bold">Manage Existing Images</label>
                <div class="d-flex flex-wrap gap-3 p-3 bg-dark bg-opacity-50 border border-secondary border-opacity-25 rounded">
                    <?php foreach($currentImages as $idx => $imgStr): ?>
                        <div class="position-relative" style="width: 120px;">
                            <img src="../<?= htmlspecialchars($imgStr) ?>" alt="Project Image" class="img-fluid rounded border border-secondary w-100" style="height: 80px; object-fit: cover;">
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" name="delete_images[]" value="<?= $idx ?>" id="delImg<?= $idx ?>">
                                <label class="form-check-label text-danger small" for="delImg<?= $idx ?>">Delete</label>
                            </div>
                            <?php if($idx === 0): ?>
                                <span class="badge bg-primary position-absolute top-0 start-0 m-1">Main</span>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php 
                endif;
            }
            ?>
            <div class="col-12">
                <label class="form-label fw-bold">Add More Images (Carousel)</label>
                <div class="d-flex align-items-center bg-dark bg-opacity-50 p-2 rounded border border-secondary border-opacity-25">
                    <input type="file" name="carousel_images[]" multiple class="form-control bg-transparent text-white border-0" style="flex-grow: 1;">
                </div>
                <small class="text-muted d-block mt-1">JPG/PNG only, max 2MB each. These will be added to the existing carousel.</small>
            </div>
            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="4"><?= $editProject ? htmlspecialchars($editProject['description']) : '' ?></textarea>
            </div>
            <div class="col-12 mt-4">
                <button type="submit" name="save_project" class="btn btn-primary">
                    <?= $editProject ? 'Update Project' : 'Add Project' ?>
                </button>
                <?php if($editProject): ?>
                    <a href="portfolio" class="btn btn-outline-secondary ms-2">Cancel Edit</a>
                <?php endif; ?>
            </div>
        </div>
    </form>
</div>

<div class="admin-card">
    <h5 class="mb-4">Existing Projects</h5>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Project Info</th>
                    <th>Category</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($projects as $proj): ?>
                <tr>
                    <td>
                        <?php if($proj['image']): 
                            $imgSrc = $proj['image'];
                            $decoded = json_decode($imgSrc, true);
                            if (is_array($decoded) && !empty($decoded)) $imgSrc = $decoded[0];
                        ?>
                            <img src="../<?= htmlspecialchars($imgSrc) ?>" alt="proj" style="width:80px; height:auto; border-radius:4px; border:1px solid #444;">
                        <?php else: ?>
                            <div class="bg-dark text-muted text-center rounded" style="width:80px; height:50px; line-height:50px;">No Img</div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <strong><?= htmlspecialchars($proj['title']) ?></strong><br>
                        <small class="text-muted"><?= htmlspecialchars($proj['client']) ?> • <?= htmlspecialchars($proj['project_date']) ?></small>
                    </td>
                    <td><small><?= htmlspecialchars($proj['tech_stack']) ?></small></td>
                    <td style="white-space: nowrap;">
                        <a href="portfolio?edit_id=<?= $proj['id'] ?>" class="btn btn-sm btn-primary py-1 px-2"><i class="fa-solid fa-pen-to-square"></i></a>
                        <button onclick="confirmDelete('portfolio.php?delete=<?= $proj['id'] ?>')" class="btn btn-sm btn-danger py-1 px-2"><i class="fa-solid fa-trash"></i></button>
                    </td>
                </tr>
                <?php endforeach; ?>
                
                <?php if(empty($projects)): ?>
                <tr>
                    <td colspan="4" class="text-center text-muted py-4">No projects recorded yet.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
