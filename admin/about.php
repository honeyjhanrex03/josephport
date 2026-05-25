<?php 
require_once 'includes/header.php'; 

// Handle Delete Education
if (isset($_GET['delete_edu'])) {
    $id = $_GET['delete_edu'];
    $stmt = $pdo->prepare("DELETE FROM education WHERE id = ?");
    $stmt->execute([$id]);
    $_SESSION['success'] = "Education record deleted successfully!";
    echo "<script>window.location.href='';</script>";
    exit;
}

// Handle Delete Experience
if (isset($_GET['delete_exp'])) {
    $id = $_GET['delete_exp'];
    $stmt = $pdo->prepare("DELETE FROM experience WHERE id = ?");
    $stmt->execute([$id]);
    $_SESSION['success'] = "Experience record deleted successfully!";
    echo "<script>window.location.href='';</script>";
    exit;
}

// Handle Add/Edit Education
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_edu'])) {
    $degree = $_POST['degree'];
    $institution = $_POST['institution'];
    $year = $_POST['year'];
    
    if (!empty($_POST['edu_id'])) {
        // Edit
        $stmt = $pdo->prepare("UPDATE education SET degree=?, institution=?, year=? WHERE id=?");
        $stmt->execute([$degree, $institution, $year, $_POST['edu_id']]);
        $_SESSION['success'] = "Education updated successfully!";
    } else {
        // Add
        $stmt = $pdo->prepare("INSERT INTO education (degree, institution, year) VALUES (?, ?, ?)");
        $stmt->execute([$degree, $institution, $year]);
        $_SESSION['success'] = "Education added successfully!";
    }
    echo "<script>window.location.href='';</script>";
    exit;
}

// Fetch existing data
$educationList = $pdo->query("SELECT * FROM education")->fetchAll();
$experienceList = $pdo->query("SELECT * FROM experience")->fetchAll();

// Check if Edit Mode
$editEdu = null;
if (isset($_GET['edit_edu_id'])) {
    $stmt = $pdo->prepare("SELECT * FROM education WHERE id = ?");
    $stmt->execute([$_GET['edit_edu_id']]);
    $editEdu = $stmt->fetch();
}
?>

<div class="page-title">
    <span>MANAGE ABOUT PAGE</span>
</div>

<div class="row g-4">
    <!-- Education Section -->
    <div class="col-lg-6">
        <div class="admin-card">
            <h5 class="mb-4"><?= $editEdu ? 'Edit Education' : 'Add Education' ?></h5>
            <form action="" method="POST">
                <?php if($editEdu): ?>
                    <input type="hidden" name="edu_id" value="<?= $editEdu['id'] ?>">
                <?php endif; ?>
                <div class="mb-3">
                    <label class="form-label">Degree / Course *</label>
                    <input type="text" name="degree" class="form-control" required value="<?= $editEdu ? htmlspecialchars($editEdu['degree']) : '' ?>" placeholder="e.g. BS Information Systems">
                </div>
                <div class="mb-3">
                    <label class="form-label">Institution / School *</label>
                    <input type="text" name="institution" class="form-control" required value="<?= $editEdu ? htmlspecialchars($editEdu['institution']) : '' ?>" placeholder="e.g. Davao del Norte State College">
                </div>
                <div class="mb-4">
                    <label class="form-label">Year / Status *</label>
                    <input type="text" name="year" class="form-control" required value="<?= $editEdu ? htmlspecialchars($editEdu['year'] ?: $editEdu['badge']) : '' ?>" placeholder="e.g. 2020 - 2024 or Currently Enrolled">
                </div>
                <button type="submit" name="save_edu" class="btn btn-primary w-100">
                    <?= $editEdu ? 'Update Education' : 'Add Education' ?>
                </button>
                <?php if($editEdu): ?>
                    <a href="about" class="btn btn-outline-secondary w-100 mt-2">Cancel Edit</a>
                <?php endif; ?>
            </form>
        </div>
        
        <div class="admin-card">
            <h5 class="mb-4">Existing Education</h5>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Year</th>
                            <th>Degree / Institution</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($educationList as $edu): ?>
                        <tr>
                            <td><?= htmlspecialchars($edu['year'] ?: $edu['badge']) ?></td>
                            <td>
                                <strong><?= htmlspecialchars($edu['degree']) ?></strong><br>
                                <small class="text-muted"><?= htmlspecialchars($edu['institution']) ?></small>
                            </td>
                            <td>
                                <a href="about?edit_edu_id=<?= $edu['id'] ?>" class="btn btn-sm btn-primary py-1 px-2"><i class="fa-solid fa-pen-to-square"></i></a>
                                <button onclick="confirmDelete('about.php?delete_edu=<?= $edu['id'] ?>')" class="btn btn-sm btn-danger py-1 px-2"><i class="fa-solid fa-trash"></i></button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($educationList)): ?>
                            <tr><td colspan="3" class="text-center text-muted">No education records found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Experience Section (UI Ready for identical logic) -->
    <div class="col-lg-6">
        <div class="admin-card">
            <h5 class="mb-4">Add Experience</h5>
            <form action="" method="POST">
                <div class="mb-3">
                    <label class="form-label">Role / Job Title *</label>
                    <input type="text" class="form-control" placeholder="e.g. Web Developer">
                </div>
                <div class="mb-3">
                    <label class="form-label">Date / Duration *</label>
                    <input type="text" class="form-control" placeholder="e.g. June 2023 - Present">
                </div>
                <div class="mb-4">
                    <label class="form-label">Description / Tasks *</label>
                    <textarea class="form-control" rows="3" placeholder="Describe your tasks..."></textarea>
                </div>
                <button type="submit" class="btn btn-primary w-100" disabled>Add Experience (Coming Soon)</button>
            </form>
        </div>
        
        <div class="admin-card">
            <h5 class="mb-4">Existing Experience</h5>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Role & Description</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($experienceList as $exp): ?>
                            <tr>
                                <td><?= htmlspecialchars($exp['duration']) ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($exp['role']) ?></strong><br>
                                    <small class="text-muted"><?= htmlspecialchars($exp['description']) ?></small>
                                </td>
                                <td>
                                    <button onclick="confirmDelete('about.php?delete_exp=<?= $exp['id'] ?>')" class="btn btn-sm btn-danger py-1 px-2"><i class="fa-solid fa-trash"></i></button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if(empty($experienceList)): ?>
                            <tr><td colspan="3" class="text-center text-muted">No experience records found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
