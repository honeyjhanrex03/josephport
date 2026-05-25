<?php 
require_once 'config/db.php';
require_once 'includes/header.php'; 

// Fetch projects (Experience)
$stmt = $pdo->query("SELECT * FROM projects");
$projects = $stmt->fetchAll();
?>

<section class="page-section" id="portfolio">
    <div class="container">
        <div class="section-header text-center animate-fade-up">
            <h2 class="section-title">Portfolio & Achievements</h2>
            <p class="text-mid-gray mt-3 fs-5">Showcasing my experience and recognition.</p>
        </div>
        
        <div class="row g-4 mt-4">
            <?php foreach($projects as $project): ?>
            <div class="col-md-6 col-lg-4 animate-fade-up">
                <a href="project?id=<?= $project['id'] ?>" class="text-decoration-none text-reset h-100 d-block">
                    <div class="premium-card h-100 d-flex flex-column p-0 overflow-hidden" style="transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                        <?php 
                        $coverImg = '';
                        if (!empty($project['image'])) {
                            $decoded = json_decode($project['image'], true);
                            if (is_string($decoded)) {
                                $decoded2 = json_decode($decoded, true);
                                if (is_array($decoded2)) $decoded = $decoded2;
                            }
                            $coverImg = is_array($decoded) ? $decoded[0] : $project['image'];
                        }
                        if ($coverImg):
                        ?>
                        <img src="<?= htmlspecialchars($coverImg) ?>" alt="Project Cover" class="w-100" style="height: 200px; object-fit: cover; border-bottom: 1px solid rgba(255,255,255,0.1);">
                        <?php endif; ?>
                        
                        <div class="p-4 d-flex flex-column flex-grow-1">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <h4 class="text-white fs-4 fw-bold"><?= htmlspecialchars($project['title']) ?></h4>
                            </div>
                        <div class="mb-3">
                            <span class="badge bg-dark border border-secondary text-mid me-2"><?= htmlspecialchars($project['project_date'] ?: 'Academic Project') ?></span>
                        </div>
                        <h5 class="text-light fs-6 mb-2"><?= htmlspecialchars($project['client'] ?: 'Academic Project') ?></h5>
                        <p class="text-mid fs-6 mb-4 flex-grow-1" style="line-height: 1.8; display: -webkit-box; -webkit-line-clamp: 3; line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                            <?= htmlspecialchars($project['description']) ?>
                        </p>
                            <div class="text-end mt-auto pt-3 border-top border-secondary border-opacity-25">
                                <span class="text-white small fw-bold"><i class="fa-solid fa-arrow-right"></i> View Details</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
            
            <?php if(empty($projects)): ?>
                <div class="col-12 text-center text-muted py-5">No projects found.</div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
