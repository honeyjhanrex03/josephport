<?php 
require_once 'config/db.php';
require_once 'includes/header.php'; 

// Fetch profile
$stmt = $pdo->query("SELECT * FROM profile LIMIT 1");
$profile = $stmt->fetch();

if(!$profile) {
    // Fallback if db is empty
    $profile = [
        'hero_title' => 'Joseph Renz Binondo',
        'hero_tagline' => 'Developer., UI/UX Designer., Leader., IS Student.',
        'about_text' => 'Dedicated to enhancing technical, communication, and leadership skills while building clean, intuitive, and highly professional digital experiences.',
        'email' => 'josephrenz.binondo@yahoo.com',
        'linkedin' => 'https://www.linkedin.com/in/josephrenz-binondo-388a75408/'
    ];
}

// Split the hero name into two parts (first name / last name) for the stylized break
$nameParts = explode(' ', $profile['hero_title']);
$lastName = array_pop($nameParts);
$firstName = implode(' ', $nameParts);
?>

<!-- Include Typed.js for dynamic typing effect -->
<script src="https://cdn.jsdelivr.net/npm/typed.js@2.0.12"></script>

<style>
    /* Unique Hero Styles for Index */
    #home {
        position: relative;
        background-image: 
            linear-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
        background-size: 50px 50px;
        background-position: center center;
    }
    
    .hero-name {
        font-size: 5rem;
        font-weight: 800;
        line-height: 1.1;
        letter-spacing: -2px;
        position: relative;
        z-index: 10;
        text-shadow: 0 10px 30px rgba(0,0,0,0.5);
    }
    
    .hero-name span {
        color: transparent;
        -webkit-text-stroke: 1px var(--color-white);
        position: relative;
    }

    .hero-socials a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 45px;
        height: 45px;
        border-radius: 50%;
        background: transparent;
        border: 1px solid rgba(255,255,255,0.2);
        color: var(--color-white);
        text-decoration: none;
        transition: var(--transition-smooth);
        margin-right: 15px;
    }

    .hero-socials a:hover {
        background: var(--color-white);
        color: var(--color-bg);
        transform: translateY(-5px);
    }

    /* Image Styling */
    .hero-image-container {
        position: relative;
    }
    
    .hero-image-container::before {
        content: '';
        position: absolute;
        top: 20px;
        left: -20px;
        width: 100%;
        height: 100%;
        border: 2px solid var(--color-mid-gray);
        border-radius: 20px;
        z-index: 0;
        transition: var(--transition-smooth);
    }

    .hero-image-container:hover::before {
        top: 10px;
        left: -10px;
    }

    .hero-image {
        position: relative;
        z-index: 1;
        border-radius: 20px;
        filter: grayscale(20%);
        transition: var(--transition-smooth);
        box-shadow: 0 30px 60px rgba(0,0,0,0.6);
    }

    .hero-image-container:hover .hero-image {
        filter: grayscale(0%);
        transform: translateY(-10px);
    }

    /* Scroll Down Indicator */
    .scroll-indicator {
        position: absolute;
        bottom: 30px;
        left: 50%;
        transform: translateX(-50%);
        animation: bounce 2s infinite;
        color: var(--color-mid-gray);
        text-align: center;
    }
    
    .scroll-indicator span {
        display: block;
        font-size: 0.7rem;
        letter-spacing: 3px;
        text-transform: uppercase;
        margin-bottom: 5px;
    }

    @keyframes bounce {
        0%, 20%, 50%, 80%, 100% { transform: translateY(0) translateX(-50%); }
        40% { transform: translateY(-20px) translateX(-50%); }
        60% { transform: translateY(-10px) translateX(-50%); }
    }
</style>

<section class="page-section" id="home" style="min-height: 100vh;">
    <div class="container h-100 position-relative">
        <div class="row align-items-center h-100 mt-5 pt-5">
            <!-- Left Content Content (Text) -->
            <div class="col-lg-7 animate-fade-up order-2 order-lg-1 mt-2 mt-lg-0">
                <div class="mb-4">
                    <span class="badge bg-transparent border border-secondary text-light-gray px-3 py-2 rounded-pill" style="letter-spacing: 2px;">
                        <i class="fa-solid fa-bolt text-white me-2"></i> OPEN FOR OPPORTUNITIES
                    </span>
                </div>
                
                <h1 class="hero-name text-white mb-3">
                    <?= htmlspecialchars($firstName) ?> <br><span><?= htmlspecialchars($lastName) ?></span>.
                </h1>
                
                <h3 class="text-white fw-light mb-4" style="font-size: 2rem;">
                    I'm a <span id="typed-text" class="fw-bold"></span>
                </h3>
                
                <p class="text-mid-gray mb-5 fs-5 pe-lg-5" style="max-width: 600px; line-height: 1.8;">
                    <?= htmlspecialchars($profile['about_text']) ?>
                </p>
                
                <div class="d-flex flex-wrap align-items-center gap-4 mb-5 mb-lg-0">
                    <a href="portfolio" class="btn-premium">View Projects <i class="fa-solid fa-arrow-right ms-2"></i></a>
                    
                    <div class="hero-socials">
                        <a href="<?= htmlspecialchars($profile['linkedin']) ?>" target="_blank"><i class="fa-brands fa-linkedin-in"></i></a>
                        <a href="mailto:<?= htmlspecialchars($profile['email']) ?>"><i class="fa-solid fa-envelope"></i></a>
                    </div>
                </div>
            </div>
            
            <!-- Right Content Image -->
            <div class="col-12 col-lg-5 animate-fade-up delay-200 text-center order-1 order-lg-2 mb-5 mb-lg-0">
                <div class="hero-image-container mx-auto" style="max-width: 350px; position: relative;">
                    <img src="assets/img/joseph.jpg" alt="Joseph Renz Binondo" class="img-fluid hero-image w-100" style="object-fit: cover; max-height: 500px; border-radius: 20px;">
                    
                    <!-- Floating badge (FIXED to not span height) -->
                    <div class="d-none d-md-block" style="position: absolute; bottom: 40px; left: -40px; z-index: 5; background: rgba(30, 30, 30, 0.85); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 15px 25px; box-shadow: 0 15px 35px rgba(0,0,0,0.4);">
                        <div class="d-flex align-items-center">
                            <i class="fa-solid fa-code text-white fs-3 me-3"></i>
                            <div class="text-start">
                                <h6 class="text-white mb-0 fw-bold" style="font-size: 0.9rem;">Information Systems</h6>
                                <small class="text-mid" style="font-size: 0.75rem;">Student & Developer</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="scroll-indicator d-none d-lg-block">
        <span>Scroll</span>
        <i class="fa-solid fa-arrow-down"></i>
    </div>
</section>

<script>
    // Initialize Typed.js on load
    document.addEventListener('DOMContentLoaded', function() {
        if (document.getElementById('typed-text')) {
            new Typed('#typed-text', {
                strings: ['Developer.', 'UI/UX Designer.', 'Leader.', 'IS Student.'],
                typeSpeed: 60,
                backSpeed: 40,
                loop: true,
                backDelay: 1500
            });
        }
    });
</script>

<?php require_once 'includes/footer.php'; ?>
