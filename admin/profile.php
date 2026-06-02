<?php 
require_once 'includes/header.php'; 

// Fetch current profile
$stmt = $pdo->query("SELECT * FROM profile LIMIT 1");
$profile = $stmt->fetch();

// If no profile exists, create a dummy one
if (!$profile) {
    $pdo->query("INSERT INTO profile (hero_title) VALUES ('New Profile')");
    $profile = $pdo->query("SELECT * FROM profile LIMIT 1")->fetch();
}

// Handle Update Profile
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_profile'])) {
    $hero_title = $_POST['hero_title'];
    $hero_tagline = $_POST['hero_tagline'];
    $about_text = $_POST['about_text'];
    $career_objective = $_POST['career_objective'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $linkedin = $_POST['linkedin'];
    $github = $_POST['github'] ?? '';
    $course = $_POST['course'] ?? '';
    $year = $_POST['year'] ?? '';
    
    // Handle Image Upload / Deletion
    $imagePath = $profile['image'];
    
    if (isset($_POST['delete_image']) && $_POST['delete_image'] == '1') {
        $imagePath = null;
    }
    
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == 0) {
        $filename = time() . '_' . basename($_FILES['profile_image']['name']);
        $target = '../assets/images/' . $filename;
        if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $target)) {
            $imagePath = 'assets/images/' . $filename;
        }
    }
    
    $updateStmt = $pdo->prepare("UPDATE profile SET hero_title=?, hero_tagline=?, about_text=?, career_objective=?, email=?, phone=?, linkedin=?, github=?, course=?, year=?, image=? WHERE id=?");
    $updateStmt->execute([$hero_title, $hero_tagline, $about_text, $career_objective, $email, $phone, $linkedin, $github, $course, $year, $imagePath, $profile['id']]);
    
    $_SESSION['success'] = "Profile & Settings updated successfully!";
    echo "<script>window.location.href='';</script>";
    exit;
}
?>

<div class="page-title">
    <span>PROFILE & SETTINGS</span>
    <small class="fs-6 text-muted" style="letter-spacing: 0;">Manage your primary identity details</small>
</div>

<form action="" method="POST" enctype="multipart/form-data">
    <!-- Manage Public Content -->
    <div class="admin-card mb-4">
        <h5 class="mb-4">Manage Public Content</h5>
        <div class="row g-4">
            <div class="col-md-6">
                <label class="form-label">Hero Title</label>
                <input type="text" class="form-control" name="hero_title" value="<?= htmlspecialchars($profile['hero_title']) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Hero Tagline</label>
                <input type="text" class="form-control" name="hero_tagline" value="<?= htmlspecialchars($profile['hero_tagline']) ?>" placeholder="e.g. Developer., UI/UX Designer.">
            </div>
            
            <div class="col-md-4">
                <label class="form-label">Course / Degree</label>
                <input type="text" class="form-control" name="course" value="<?= htmlspecialchars($profile['course'] ?? '') ?>" placeholder="e.g. BS in Information Technology">
            </div>
            <div class="col-md-4">
                <label class="form-label">Current Year / Status</label>
                <input type="text" class="form-control" name="year" value="<?= htmlspecialchars($profile['year'] ?? '') ?>" placeholder="e.g. 3rd Year">
            </div>
            <div class="col-md-4">
                <label class="form-label">Profile Image <?= $profile['image'] ? '(Leave blank to keep existing)' : '' ?></label>
                <input type="file" class="form-control" name="profile_image" accept="image/*">
                <?php if($profile['image']): ?>
                    <div class="mt-2 d-flex align-items-center gap-3">
                        <img src="../<?= htmlspecialchars($profile['image']) ?>" alt="Profile" style="height: 50px; border-radius: 4px;">
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="checkbox" name="delete_image" value="1" id="deleteImage">
                            <label class="form-check-label text-danger" for="deleteImage">Remove Image</label>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            <div class="col-12">
                <label class="form-label">About Me Text (Hero Section)</label>
                <textarea class="form-control" name="about_text" rows="3"><?= htmlspecialchars($profile['about_text']) ?></textarea>
            </div>
            <div class="col-12">
                <label class="form-label">Career Objective (About Section)</label>
                <textarea class="form-control" name="career_objective" rows="4"><?= htmlspecialchars($profile['career_objective'] ?? '') ?></textarea>
            </div>
        </div>
    </div>

    <!-- Contact Information -->
    <div class="admin-card">
        <h5 class="mb-4">Contact Information</h5>
        <div class="row g-4">
            <div class="col-md-3">
                <label class="form-label">Email Address</label>
                <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($profile['email']) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Phone Number</label>
                <input type="text" class="form-control" name="phone" value="<?= htmlspecialchars($profile['phone']) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">LinkedIn URL</label>
                <input type="url" class="form-control" name="linkedin" value="<?= htmlspecialchars($profile['linkedin'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">GitHub URL</label>
                <input type="url" class="form-control" name="github" value="<?= htmlspecialchars($profile['github'] ?? '') ?>">
            </div>
            <div class="col-12 text-end mt-4">
                <button type="submit" name="save_profile" class="btn btn-primary"><i class="fa-solid fa-save me-2"></i> Save Changes</button>
            </div>
        </div>
    </div>
</form>

<?php require_once 'includes/footer.php'; ?>
