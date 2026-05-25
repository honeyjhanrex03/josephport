<?php 
require_once 'config/db.php';
require_once 'includes/header.php'; 

// Fetch services from database
$stmt = $pdo->query("SELECT * FROM services");
$services = $stmt->fetchAll();
?>

<section class="page-section" id="services">
    <div class="container">
        <div class="section-header text-center animate-fade-up">
            <h2 class="section-title">Services</h2>
            <p class="text-mid-gray mt-3 fs-5">Professional offerings and areas of expertise.</p>
        </div>
        
        <div class="row g-4 mt-4">
            <?php 
            $delay = 0;
            foreach($services as $service): 
            ?>
            <div class="col-md-4 animate-fade-up <?= $delay > 0 ? 'delay-'.$delay : '' ?>">
                <div class="premium-card text-center h-100">
                    <?php 
                        $imgSrc = htmlspecialchars($service['icon']);
                        if(empty($imgSrc) || strpos($imgSrc, 'fa-') !== false) {
                            $imgSrc = 'data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="50" height="50"><rect width="50" height="50" fill="%23333"/><text x="50%" y="50%" fill="%23fff" font-family="sans-serif" font-size="12" text-anchor="middle" dy=".3em">IMG</text></svg>';
                        }
                    ?>
                    <div class="mb-4">
                        <img src="<?= $imgSrc ?>" alt="<?= htmlspecialchars($service['name']) ?>" style="width: 50px; height: 50px; object-fit: contain;">
                    </div>
                    <h4 class="text-white mb-3"><?= htmlspecialchars($service['name']) ?></h4>
                    <p class="text-mid-gray" style="line-height: 1.7;">
                        <?= htmlspecialchars($service['description']) ?>
                    </p>
                </div>
            </div>
            <?php 
                $delay += 100;
            endforeach; 
            
            if(empty($services)):
            ?>
                <div class="col-12 text-center text-muted py-5">
                    <p>No services found in the database.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
