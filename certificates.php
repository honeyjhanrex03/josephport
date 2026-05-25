<?php 
require_once 'config/db.php';
require_once 'includes/header.php'; 

// Fetch certificates
$stmt = $pdo->query("SELECT * FROM certificates ORDER BY display_order ASC, year DESC, id DESC");
$certificates = $stmt->fetchAll();
?>

<section class="page-section" id="certificates">
    <div class="container">
        <div class="section-header text-center animate-fade-up">
            <h2 class="section-title">Certificates</h2>
            <p class="text-mid-gray mt-3 fs-5">Professional trainings and certifications.</p>
        </div>
        
        <div class="row g-5 mt-4">
            <?php 
            $delay = 0;
            foreach($certificates as $cert): 
            ?>
            <div class="col-lg-6 animate-fade-up <?= $delay > 0 ? 'delay-'.$delay : '' ?>">
                <div class="cert-card">
                    <?php if(!empty($cert['image'])): ?>
                        <div class="cert-img-wrapper" onclick="openCertModal('<?= htmlspecialchars($cert['image']) ?>')">
                            <img src="<?= htmlspecialchars($cert['image']) ?>" alt="Certificate Image">
                        </div>
                    <?php endif; ?>
                    
                    <h3 class="text-white cert-title"><?= htmlspecialchars($cert['title']) ?></h3>
                    
                    <div class="cert-meta">
                        <?php if(!empty($cert['issuer'])): ?>
                            <span><i class="fa-solid fa-building"></i> <?= htmlspecialchars($cert['issuer']) ?></span>
                        <?php endif; ?>
                        
                        <?php if(!empty($cert['month']) || !empty($cert['year'])): ?>
                            <span><i class="fa-regular fa-calendar"></i> <?= htmlspecialchars($cert['month']) ?> <?= htmlspecialchars($cert['year']) ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <?php if(!empty($cert['description'])): ?>
                        <p class="cert-desc"><?= nl2br(htmlspecialchars($cert['description'])) ?></p>
                    <?php endif; ?>
                    
                    <?php if(!empty($cert['keywords'])): ?>
                        <div class="cert-keywords">
                            <?php 
                            $tags = explode(',', $cert['keywords']);
                            foreach($tags as $tag): 
                                $tag = trim($tag);
                                if(empty($tag)) continue;
                            ?>
                                <span class="cert-keyword"><?= htmlspecialchars($tag) ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php 
                $delay += 100;
                if($delay > 300) $delay = 0;
            endforeach; 
            
            if(empty($certificates)):
            ?>
                <div class="col-12 text-center text-muted py-5">
                    <p class="fs-4 fst-italic">No certificates found in the database.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- The Modal -->
<div id="certModal" class="cert-modal">
  <span class="cert-modal-close" onclick="closeCertModal()">&times;</span>
  <img class="cert-modal-content" id="certModalImg">
</div>

<script>
// Move the modal out of the <main> transition wrapper to fix position: fixed scrolling issues
document.addEventListener("DOMContentLoaded", function() {
    document.body.appendChild(document.getElementById("certModal"));
});

function openCertModal(imageSrc) {
    var modal = document.getElementById("certModal");
    var modalImg = document.getElementById("certModalImg");
    modal.style.display = "flex";
    modalImg.src = imageSrc;
    // Prevent body scroll
    document.body.style.overflow = "hidden";
}

function closeCertModal() {
    var modal = document.getElementById("certModal");
    modal.style.display = "none";
    // Restore body scroll
    document.body.style.overflow = "auto";
}

// Close modal when clicking outside the image
document.getElementById('certModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeCertModal();
    }
});
</script>


<?php require_once 'includes/footer.php'; ?>
