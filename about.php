<?php 
require_once 'config/db.php';
require_once 'includes/header.php'; 

// Fetch full profile
$stmt = $pdo->query("SELECT * FROM profile LIMIT 1");
$profile = $stmt->fetch();

// Fetch education
$stmtEdu = $pdo->query("SELECT * FROM education");
$educationList = $stmtEdu->fetchAll();

// Fetch awards
$stmtAwards = $pdo->query("SELECT * FROM awards");
$awards = $stmtAwards->fetchAll();
?>

<section class="page-section" id="about">
    <div class="container">
        
        <!-- Profile Header Section -->
        <div class="row align-items-center mb-5 pb-5 border-bottom border-secondary border-opacity-25 animate-fade-up">
            <div class="col-lg-4 mb-4 mb-lg-0 text-center text-lg-start">
                <?php if(!empty($profile['image'])): ?>
                    <img src="<?= htmlspecialchars($profile['image']) ?>" alt="Profile Picture" class="img-fluid rounded-4 shadow-lg border border-secondary border-opacity-50" style="max-height: 400px; object-fit: cover;">
                <?php else: ?>
                    <div class="bg-dark rounded-4 d-flex align-items-center justify-content-center shadow-lg border border-secondary border-opacity-50" style="height: 350px;">
                        <i class="fa-solid fa-user text-muted" style="font-size: 5rem;"></i>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="col-lg-8 ps-lg-5">
                <h1 class="text-white fw-bold display-4 mb-2"><?= htmlspecialchars($profile['hero_title'] ?? 'Your Name') ?></h1>
                <h3 class="text-light mb-4"><?= htmlspecialchars($profile['course'] ?? 'Your Course / Degree') ?></h3>
                
                <p class="text-light fs-5 mb-4" style="line-height: 1.8;">
                    <?= nl2br(htmlspecialchars($profile['about_text'] ?? 'Write a short bio about yourself here...')) ?>
                </p>
                
                <div class="row g-4 mt-2">
                    <?php if(!empty($profile['email'])): ?>
                    <div class="col-sm-6 d-flex align-items-center">
                        <div class="bg-dark p-3 rounded-circle me-3 border border-secondary border-opacity-50 text-center" style="width: 50px; height: 50px;">
                            <i class="fa-solid fa-envelope text-white"></i>
                        </div>
                        <div>
                            <small class="text-mid d-block">Email</small>
                            <span class="text-white fw-medium"><?= htmlspecialchars($profile['email']) ?></span>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if(!empty($profile['phone'])): ?>
                    <div class="col-sm-6 d-flex align-items-center">
                        <div class="bg-dark p-3 rounded-circle me-3 border border-secondary border-opacity-50 text-center" style="width: 50px; height: 50px;">
                            <i class="fa-solid fa-phone text-white"></i>
                        </div>
                        <div>
                            <small class="text-mid d-block">Phone</small>
                            <span class="text-white fw-medium"><?= htmlspecialchars($profile['phone']) ?></span>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if(!empty($profile['year'])): ?>
                    <div class="col-sm-6 d-flex align-items-center">
                        <div class="bg-dark p-3 rounded-circle me-3 border border-secondary border-opacity-50 text-center" style="width: 50px; height: 50px;">
                            <i class="fa-solid fa-graduation-cap text-white"></i>
                        </div>
                        <div>
                            <small class="text-mid d-block">Status</small>
                            <span class="text-white fw-medium"><?= htmlspecialchars($profile['year']) ?></span>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if(!empty($profile['github'])): ?>
                    <div class="col-sm-6 d-flex align-items-center">
                        <div class="bg-dark p-3 rounded-circle me-3 border border-secondary border-opacity-50 text-center" style="width: 50px; height: 50px;">
                            <i class="fa-brands fa-github text-white"></i>
                        </div>
                        <div>
                            <small class="text-mid d-block">GitHub</small>
                            <a href="<?= htmlspecialchars($profile['github']) ?>" target="_blank" class="text-white fw-medium text-decoration-none">View Profile</a>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="row g-5">
            <!-- Left Column: Career Objective & Awards -->
            <div class="col-lg-5 animate-fade-up delay-100">
                <div class="objective-card mb-5">
                    <div class="objective-icon-wrapper">
                        <i class="fa-solid fa-bullseye"></i>
                    </div>
                    <h3 class="text-white mb-4 fs-2 fw-bold">Career Objective</h3>
                    <p class="text-light fs-5 position-relative z-1" style="line-height: 1.9;">
                        <?= nl2br(htmlspecialchars($profile['career_objective'] ?? 'No objective set.')) ?>
                    </p>
                </div>

                <!-- Awards Section -->
                <div class="animate-fade-up delay-200">
                    <h3 class="text-white mb-4 d-flex align-items-center fw-bold">
                        <i class="fa-solid fa-trophy me-3 text-mid"></i> Awards
                    </h3>
                    
                    <div class="premium-card">
                        <ul class="list-unstyled mb-0 text-light fs-5" style="line-height: 2.5;">
                            <?php foreach($awards as $award): ?>
                            <li class="border-bottom border-secondary border-opacity-25 pb-2 mb-2 d-flex align-items-center">
                                <i class="fa-solid fa-chevron-right text-mid me-3 small"></i> <?= htmlspecialchars($award['title']) ?>
                            </li>
                            <?php endforeach; ?>
                            
                            <?php if(empty($awards)): ?>
                                <li class="text-muted">No awards found.</li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Right Column: Education Timeline -->
            <div class="col-lg-6 offset-lg-1 animate-fade-up delay-300">
                <div class="d-flex align-items-center mb-5 pb-2">
                    <h3 class="text-white m-0 fs-2 fw-bold">Education Journey</h3>
                    <div class="ms-4 flex-grow-1 rounded-pill" style="height: 2px; background: linear-gradient(90deg, rgba(255,255,255,0.2), transparent);"></div>
                </div>
                
                <div class="edu-timeline">
                    <?php foreach($educationList as $edu): ?>
                    <div class="edu-timeline-item">
                        <div class="edu-card">
                            <div class="d-flex justify-content-between align-items-start mb-3 flex-wrap gap-2">
                                <h4 class="text-white mb-0 fw-bold fs-3"><?= htmlspecialchars($edu['degree']) ?></h4>
                                <?php if(!empty($edu['badge'])): ?>
                                    <span class="badge bg-dark border border-secondary text-light px-3 py-2 fs-6 rounded-pill">
                                        <i class="fa-solid fa-award me-1"></i> <?= htmlspecialchars($edu['badge']) ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            
                            <h5 class="text-light mb-3 fs-5"><?= htmlspecialchars($edu['institution']) ?></h5>
                            
                            <?php if(!empty($edu['year'])): ?>
                            <div class="text-mid fw-medium mb-3">
                                <i class="fa-solid fa-calendar-days me-2"></i> <?= htmlspecialchars($edu['year']) ?>
                            </div>
                            <?php endif; ?>
                            
                            <?php if(!empty($edu['honors'])): ?>
                            <p class="text-mid mt-2 fs-5" style="line-height: 1.8;">
                                <?= htmlspecialchars($edu['honors']) ?>
                            </p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    
                    <?php if(empty($educationList)): ?>
                        <div class="text-muted fs-5">No education records found.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
