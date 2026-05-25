<?php 
require_once 'config/db.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: portfolio");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ?");
$stmt->execute([$_GET['id']]);
$project = $stmt->fetch();

if (!$project) {
    header("Location: portfolio");
    exit;
}

require_once 'includes/header.php'; 
?>

<section class="page-section" id="project-details" style="padding-top: 120px; padding-bottom: 80px;">
    <div class="container">
        
        <div class="mb-4">
            <a href="portfolio" class="btn btn-outline-secondary rounded-pill border-secondary text-light">
                <i class="fa-solid fa-arrow-left me-2"></i> Back to Portfolio
            </a>
        </div>

        <?php 
        // Parse Images
        $images = [];
        if (!empty($project['image'])) {
            $decoded = json_decode($project['image'], true);
            // Handle double-encoded JSON which results in a string
            if (is_string($decoded)) {
                $decoded2 = json_decode($decoded, true);
                if (is_array($decoded2)) {
                    $decoded = $decoded2;
                }
            }
            if (is_array($decoded)) {
                $images = $decoded;
            } else {
                $images = [$project['image']];
            }
        }
        ?>
        
        <?php if(!empty($images)): ?>
        <!-- Image Carousel -->
        <div id="carouselProject" class="carousel slide mb-5 rounded overflow-hidden shadow-lg animate-fade-up" data-bs-ride="carousel" style="border: 1px solid rgba(255,255,255,0.1);">
            <?php if(count($images) > 1): ?>
            <div class="carousel-indicators">
                <?php foreach($images as $index => $img): ?>
                    <button type="button" data-bs-target="#carouselProject" data-bs-slide-to="<?= $index ?>" class="<?= $index === 0 ? 'active' : '' ?>" aria-current="true"></button>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
            
            <div class="carousel-inner">
                <?php foreach($images as $index => $img): ?>
                <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                    <img src="<?= htmlspecialchars($img) ?>" class="d-block w-100" alt="Project Image" style="max-height: 500px; object-fit: contain; background: #0a0a0a;">
                </div>
                <?php endforeach; ?>
            </div>
            
            <?php if(count($images) > 1): ?>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselProject" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselProject" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <div class="row g-5">
            <div class="col-lg-8 animate-fade-up delay-100">
                <h1 class="text-white fw-bold mb-3"><?= htmlspecialchars($project['title']) ?></h1>
                <div class="d-flex align-items-center mb-5 text-mid fs-5">
                    <i class="fa-regular fa-calendar me-2"></i> <?= htmlspecialchars($project['project_date'] ?: 'N/A') ?>
                </div>
                
                <div class="premium-card border-0">
                    <h4 class="text-white mb-4 d-flex align-items-center">
                        <i class="fa-solid fa-file-lines me-3 text-white"></i> Project Overview
                    </h4>
                    <div class="text-light fs-5" style="line-height: 1.8;">
                        <?= nl2br(htmlspecialchars($project['description'])) ?>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 animate-fade-up delay-200">
                <div class="premium-card mb-4">
                    <h5 class="text-white mb-4 d-flex align-items-center">
                        <i class="fa-solid fa-code me-3 text-white"></i> Technologies
                    </h5>
                    <div class="d-flex flex-wrap gap-2">
                        <?php 
                        $techs = explode(',', $project['tech_stack']);
                        foreach($techs as $tech): 
                            $tech = trim($tech);
                            if(empty($tech)) continue;
                        ?>
                            <span class="badge rounded-pill bg-dark border border-secondary text-light px-3 py-2 fs-6"><?= htmlspecialchars($tech) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="premium-card mb-4">
                    <h5 class="text-white mb-4 d-flex align-items-center">
                        <i class="fa-solid fa-user-tie me-3 text-white"></i> Client
                    </h5>
                    <p class="text-light fs-5 mb-0 fw-medium">
                        <?= htmlspecialchars($project['client'] ?: 'Academic Project / System Prototype') ?>
                    </p>
                </div>
                
                <?php if(!empty($project['url'])): ?>
                <a href="<?= htmlspecialchars($project['url']) ?>" target="_blank" class="btn btn-light text-dark w-100 py-3 rounded-pill fw-bold fs-5 d-flex align-items-center justify-content-center" style="box-shadow: 0 4px 15px rgba(255,255,255,0.1); transition: all 0.3s;" onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 8px 25px rgba(255,255,255,0.2)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(255,255,255,0.1)';">
                    Visit Live Project <i class="fa-solid fa-arrow-up-right-from-square ms-2"></i>
                </a>
                <?php endif; ?>
            </div>
        </div>
        
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
