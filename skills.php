<?php 
require_once 'config/db.php';
require_once 'includes/header.php'; 

// Fetch skills
$stmt = $pdo->query("SELECT * FROM skills ORDER BY level DESC");
$skills = $stmt->fetchAll();
?>

<section class="page-section" id="skills">
    <div class="container">
        <div class="section-header text-center animate-fade-up">
            <h2 class="section-title">Skills</h2>
            <p class="text-mid-gray mt-3 fs-5">Core competencies and technical capabilities.</p>
        </div>
        
        <div class="row mt-5">
            <div class="col-12 animate-fade-up delay-100">
                <div class="skill-grid">
                    <?php 
                    $delay = 0;
                    foreach($skills as $skill): 
                        $delay += 100;
                    ?>
                        <div class="skill-card-v2 animate-fade-up delay-<?= $delay > 300 ? 300 : $delay ?>">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="skill-icon-wrap">
                                    <?php 
                                        $imgSrc = isset($skill['icon']) ? $skill['icon'] : '';
                                        if(empty($imgSrc) || strpos($imgSrc, 'fa-') !== false) {
                                            $imgSrc = 'data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="50" height="50"><rect width="50" height="50" fill="%23333"/><text x="50%" y="50%" fill="%23fff" font-family="sans-serif" font-size="12" text-anchor="middle" dy=".3em">IMG</text></svg>';
                                        }
                                    ?>
                                    <img src="<?= htmlspecialchars($imgSrc) ?>" alt="icon" style="width: 35px; height: 35px; object-fit: contain;">
                                </div>
                                <span class="badge bg-dark border border-secondary text-light px-3 py-2 rounded-pill fw-bold" style="font-size: 0.85rem;"><?= htmlspecialchars($skill['level']) ?>%</span>
                            </div>
                            
                            <h4 class="text-white mt-2 mb-3 fw-bold fs-4"><?= htmlspecialchars($skill['name']) ?></h4>
                            
                            <div class="skill-progress-track">
                                <div class="skill-progress-fill" data-progress="<?= htmlspecialchars($skill['level']) ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <?php if(empty($skills)): ?>
                    <div class="text-center text-muted fs-5 fst-italic mt-5">No skills found in the database.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Script to animate progress bars when they come into view -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const progressBars = entry.target.querySelectorAll('.skill-progress-fill');
                progressBars.forEach(bar => {
                    bar.style.width = bar.getAttribute('data-progress');
                });
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.2 });

    const skillGrid = document.querySelector('.skill-grid');
    if(skillGrid) observer.observe(skillGrid);
});
</script>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
