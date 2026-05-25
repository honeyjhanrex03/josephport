<?php 
require_once 'includes/header.php'; 

// Automatically update the database schema if missing icon column
try {
    $pdo->query("SELECT icon FROM skills LIMIT 1");
} catch (Exception $e) {
    // Column doesn't exist, let's add it to the database safely
    $pdo->exec("ALTER TABLE skills ADD COLUMN icon VARCHAR(255) DEFAULT NULL");
}

// Automatically clear out old FontAwesome classes from the database
$pdo->exec("UPDATE skills SET icon = '' WHERE icon LIKE 'fa-%'");

// Handle Delete Skill
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM skills WHERE id = ?");
    $stmt->execute([$id]);
    $_SESSION['success'] = "Skill deleted successfully!";
    echo "<script>window.location.href='';</script>";
    exit;
}

// Handle Add/Edit Skill
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_skill'])) {
    $name = $_POST['name'];
    $level = $_POST['level'];
    $icon = $_POST['icon_url']; // URL
    
    // Fetch old icon path if editing
    if (!empty($_POST['skill_id'])) {
        $stmtOld = $pdo->prepare("SELECT icon FROM skills WHERE id = ?");
        $stmtOld->execute([$_POST['skill_id']]);
        $oldIcon = $stmtOld->fetchColumn();
        if (empty($icon) && empty($_FILES['icon_file']['name'])) {
            $icon = $oldIcon; // Keep old if nothing new provided
        }
    }
    
    // Handle File Upload
    if (isset($_FILES['icon_file']) && $_FILES['icon_file']['error'] == 0) {
        if (!is_dir('../assets/images/skills')) {
            mkdir('../assets/images/skills', 0777, true);
        }
        $filename = time() . '_' . basename($_FILES['icon_file']['name']);
        $target = '../assets/images/skills/' . $filename;
        if (move_uploaded_file($_FILES['icon_file']['tmp_name'], $target)) {
            $icon = 'assets/images/skills/' . $filename; // Override with uploaded file
        }
    }
    
    if (!empty($_POST['skill_id'])) {
        // Edit
        $stmt = $pdo->prepare("UPDATE skills SET name=?, level=?, icon=? WHERE id=?");
        $stmt->execute([$name, $level, $icon, $_POST['skill_id']]);
        $_SESSION['success'] = "Skill updated successfully!";
    } else {
        // Add
        $stmt = $pdo->prepare("INSERT INTO skills (name, level, icon) VALUES (?, ?, ?)");
        $stmt->execute([$name, $level, $icon]);
        $_SESSION['success'] = "Skill added successfully!";
    }
    echo "<script>window.location.href='';</script>";
    exit;
}

// Fetch existing data
$skills = $pdo->query("SELECT * FROM skills")->fetchAll();

// Check if Edit Mode
$editSkill = null;
if (isset($_GET['edit_id'])) {
    $stmt = $pdo->prepare("SELECT * FROM skills WHERE id = ?");
    $stmt->execute([$_GET['edit_id']]);
    $editSkill = $stmt->fetch();
}
?>

<div class="page-title">
    <span>MANAGE SKILLS</span>
</div>

<div class="admin-card mb-4">
    <h5 class="mb-4"><?= $editSkill ? 'Edit Skill' : 'Add Skill' ?></h5>
    <form action="" method="POST" enctype="multipart/form-data">
        <?php if($editSkill): ?>
            <input type="hidden" name="skill_id" value="<?= $editSkill['id'] ?>">
        <?php endif; ?>
        <div class="row g-4">
            <div class="col-md-4">
                <label class="form-label">Skill Name *</label>
                <input type="text" name="name" class="form-control" required value="<?= $editSkill ? htmlspecialchars($editSkill['name']) : '' ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Proficiency Level (%) *</label>
                <input type="number" name="level" class="form-control" required min="1" max="100" value="<?= $editSkill ? htmlspecialchars($editSkill['level']) : '100' ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Upload Icon Image</label>
                <input type="file" name="icon_file" class="form-control">
                <small class="text-muted">Overrides URL below if selected</small>
            </div>
            <div class="col-12">
                <label class="form-label">OR Enter Image URL (Colored Logo)</label>
                <?php 
                    $iconVal = $editSkill ? htmlspecialchars($editSkill['icon'] ?? '') : '';
                    if(strpos($iconVal, 'fa-') !== false) $iconVal = ''; 
                ?>
                <input type="text" name="icon_url" class="form-control" value="<?= $iconVal ?>" placeholder="e.g. devicon link">
            </div>
            <div class="col-12 mt-4">
                <button type="submit" name="save_skill" class="btn btn-primary">
                    <?= $editSkill ? 'Update Skill' : 'Add Skill' ?>
                </button>
                <?php if($editSkill): ?>
                    <a href="skills" class="btn btn-outline-secondary ms-2">Cancel Edit</a>
                <?php endif; ?>
            </div>
        </div>
    </form>
</div>

<div class="admin-card">
    <h5 class="mb-4">Existing Skills</h5>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th width="10%">Image</th>
                    <th width="40%">Skill Name</th>
                    <th width="30%">Level</th>
                    <th width="20%">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($skills as $skill): ?>
                <tr>
                    <td>
                        <?php 
                            $imgSrc = htmlspecialchars($skill['icon'] ?? '');
                            // If it's an uploaded path, prepend ../
                            if(strpos($imgSrc, 'assets/images/skills/') === 0) {
                                $imgSrc = '../' . $imgSrc;
                            }
                            if(empty($imgSrc) || strpos($imgSrc, 'fa-') !== false) {
                                // Default inline SVG placeholder to avoid broken image links
                                $imgSrc = 'data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="50" height="50"><rect width="50" height="50" fill="%23333"/><text x="50%" y="50%" fill="%23fff" font-family="sans-serif" font-size="12" text-anchor="middle" dy=".3em">IMG</text></svg>';
                            }
                        ?>
                        <img src="<?= $imgSrc ?>" alt="<?= htmlspecialchars($skill['name']) ?>" style="width: 35px; height: 35px; object-fit: contain; border-radius: 4px;">
                    </td>
                    <td><strong><?= htmlspecialchars($skill['name']) ?></strong></td>
                    <td><?= htmlspecialchars($skill['level']) ?>%</td>
                    <td style="white-space: nowrap;">
                        <a href="skills?edit_id=<?= $skill['id'] ?>" class="btn btn-sm btn-primary py-1 px-2"><i class="fa-solid fa-pen-to-square"></i></a>
                        <button onclick="confirmDelete('skills.php?delete=<?= $skill['id'] ?>')" class="btn btn-sm btn-danger py-1 px-2"><i class="fa-solid fa-trash"></i></button>
                    </td>
                </tr>
                <?php endforeach; ?>
                
                <?php if(empty($skills)): ?>
                <tr>
                    <td colspan="4" class="text-center text-muted py-4">No skills recorded yet.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
