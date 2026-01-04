<?php
require_once 'db_connect.php';

/* =========================
   IMPACT DASHBOARD STATS
========================= */

// Total donation amount (RM)
$stmt = $pdo->prepare("
    SELECT 
        IFNULL(SUM(amount), 0) AS total_amount,
        COUNT(DISTINCT user_id) AS total_donors,
        COUNT(*) AS total_donations
    FROM donations
    WHERE status = 'verified'
");
$stmt->execute();
$donationStats = $stmt->fetch();

// Active campaigns (approved)
$stmt2 = $pdo->prepare("
    SELECT COUNT(*) 
    FROM campaigns 
    WHERE status = 'approved'
");
$stmt2->execute();
$activeCampaigns = $stmt2->fetchColumn();

// Safe fallback (elak error kalau kosong)
$totalAmount     = (float) $donationStats['total_amount'];
$totalDonors     = (int) $donationStats['total_donors'];
$totalDonations  = (int) $donationStats['total_donations'];
$activeCampaigns = (int) $activeCampaigns;
/* =========================
   FEATURED CAMPAIGNS (HOMEPAGE)
========================= */
$stmt3 = $pdo->prepare("
    SELECT id, title, description, goal, raised_amount, image
    FROM campaigns
    WHERE status = 'approved'
      AND is_featured = 1
    ORDER BY featured_order ASC
    LIMIT 3
");
$stmt3->execute();
$featuredCampaigns = $stmt3->fetchAll();
?>

<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SecureDerma</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="/SecureDerma/css/style.css">
</head>

<body>
  <?php include('includes/header.php'); ?>

  <!-- HERO SECTION -->
  <div class="hero">
    <div class="hero-content">
      <h1>DONATE <br>FOR CHANGE</h1>
      <p>A transparent, safe and user-friendly digital <br>donation platform for the UPSI community</p>
      <a href="#impact" class="scroll-down">↓</a>
    </div>
  </div>

<!-- IMPACT DASHBOARD SECTION -->
<section id="impact" class="py-5 bg-light text-center">
  <div class="container">
    <h2 class="mb-5 fw-bold text-teal">Our Impact Dashboard</h2>
    <p class="text-muted mb-5">
      Track how your contributions are making a real difference in providing support and care 
      to those who need it most.
    </p>

    <!-- Impact Cards -->
    <div class="row g-4 justify-content-center">
      <div class="col-md-3 col-sm-6">
        <div class="impact-card">
          <div class="icon">👥</div>
          <p class="title">Total Contributions</p>
          <h3 class="counter" data-target="<?= $totalDonations ?>">0</h3>
          <span class="growth">Trending</span>
        </div>
      </div>
      <div class="col-md-3 col-sm-6">
        <div class="impact-card">
          <div class="icon">❤️</div>
          <p class="title">Active Donors</p>
          <h3 class="counter" data-target="<?= $totalDonors ?>">0</h3>
          <span class="growth">Recent Growth</span>
        </div>
      </div>
      <div class="col-md-3 col-sm-6">
        <div class="impact-card">
          <div class="icon">🏥</div>
          <p class="title">Treatments Funded</p>
          <h3 class="counter" data-target="<?= $totalDonations ?>">0</h3>
          <span class="growth">Recent Growth</span>
        </div>
      </div>
      <div class="col-md-3 col-sm-6">
        <div class="impact-card">
          <div class="icon">💸</div>
          <p class="title">Total Donations</p>
          <h3 class="counter" data-target="<?= number_format($totalAmount, 0, '', '') ?>">0</h3>
          <span class="growth">Recent Growth</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ACTIVE CAMPAIGNS SECTION -->
<section id="campaigns" class="py-5">
  <div class="container">
    <h3 class="fw-bold mb-4 text-teal">Active Campaigns</h3>

    <div class="row g-4">

    <?php if (count($featuredCampaigns) > 0): ?>
        <?php foreach ($featuredCampaigns as $c): 
            $progress = ($c['goal'] > 0)
                ? min(100, round(($c['raised_amount'] / $c['goal']) * 100))
                : 0;
        ?>
        <div class="col-md-4">
            <div class="campaign-card h-100">

                <?php if (!empty($c['image'])): ?>
                    <img src="/SecureDerma/uploads/campaign_images/<?= htmlspecialchars($c['image']) ?>"
                         class="img-fluid rounded mb-3"
                         alt="<?= htmlspecialchars($c['title']) ?>">
                <?php endif; ?>

                <h5><?= htmlspecialchars($c['title']) ?></h5>
                <p class="small text-muted">
                    <?= htmlspecialchars(substr($c['description'], 0, 100)) ?>...
                </p>

                <div class="progress">
                    <div class="progress-bar" style="width: <?= $progress ?>%"></div>
                </div>

                <div class="d-flex justify-content-between small mt-2">
                    <span>RM <?= number_format($c['raised_amount'], 0) ?> raised</span>
                    <span>RM <?= number_format($c['goal'], 0) ?> goal</span>
                </div>

            </div>
        </div>
        <?php endforeach; ?>

    <?php else: ?>
        <p class="text-muted">No featured campaigns yet.</p>
    <?php endif; ?>

    </div>
  </div>
</section>

<!-- ABOUT SECTION -->
<section id="about" class="py-5">
  <div class="container rounded-4 p-5">
    <div class="row align-items-center g-4">
      <!-- Text Column -->
      <div class="col-md-6">
        <h3 class="fw-bold mb-3 text-center text-md-start">About SecureDerma</h3>
        <br>
        <p class="text-muted mb-3">
        SecureDerma UPSI is a digital donation platform developed to encourage transparency, 
        trust and convenience in managing various donation campaigns within the UPSI community.
        </p>
        <p class="text-muted mb-4">
        This platform allows users to contribute easily to verified causes from student aid, 
        campus welfare, community outreach and other charitable initiatives.
        </p>
        <br>

        <div class="row text-center text-md-start">
          <div class="col-4">
            <h4 class="text-danger fw-bold mb-0">100%</h4>
            <small class="text-muted">Transparent fund tracking</small>
          </div>
          <div class="col-4">
            <h4 class="text-danger fw-bold mb-0">10+</h4>
            <small class="text-muted">Activity campaigns</small>
          </div>
          <div class="col-4">
            <h4 class="text-danger fw-bold mb-0">24/7</h4>
            <small class="text-muted">Accessible online</small>
          </div>
        </div>
      </div>

      <!-- Image Column -->
      <div class="col-md-6">
        <img src="/SecureDerma/img/about.jpg" alt="Healthcare support"
             class="img-fluid rounded-4 shadow-sm" />
      </div>
    </div>
  </div>
</section>
      
<!-- CALL TO ACTION SECTION -->
<section id="cta" class="py-5 mb-0" style="background: linear-gradient(135deg, #fff5f6, #e0f7f7, #fff5f8);">
  <div class="container">
    <div class="cta-card mx-auto p-5 text-center rounded-4 shadow-lg" style="max-width: 900px; background: rgba(255,255,255,0.85); backdrop-filter: blur(8px); border: 2px solid #ffd5df;">
      
      <h2 class="fw-bold mb-3 text-teal">Ready to Make a Difference?</h2>
      <p class="text-muted mb-5">
        Join thousands of donors contributing to meaningful causes within the UPSI community.
        <br>Start your journey with just a few simple steps.
      </p>

      <!-- Steps -->
      <h5 class="fw-semibold mb-4">How It Works</h5>
      <div class="row justify-content-center text-start mb-5">
        <div class="col-md-4 col-sm-6 mb-3">
          <i class="bi bi-check-circle-fill text-success me-2"></i> Create your account or log in
        </div>
        <div class="col-md-4 col-sm-6 mb-3">
          <i class="bi bi-check-circle-fill text-success me-2"></i> Browse available campaigns
        </div>
        <div class="col-md-4 col-sm-6 mb-3">
          <i class="bi bi-check-circle-fill text-success me-2"></i> Choose your cause and amount
        </div>
        <div class="col-md-4 col-sm-6 mb-3">
          <i class="bi bi-check-circle-fill text-success me-2"></i> Make a secure contribution
        </div>
        <div class="col-md-4 col-sm-6 mb-3">
          <i class="bi bi-check-circle-fill text-success me-2"></i> Track your impact over time
        </div>
      </div>

      <!-- CTA Button -->
      <a href="/SecureDerma/dashboard/public_dashboard.php"
        class="btn btn-lg px-4 py-2 fw-semibold shadow-sm cta-btn">
        Explore Campaigns <i class="bi bi-arrow-right ms-2"></i>
      </a>

      <p class="text-muted small mt-3">
        Already have an account? 
        <a href="/SecureDerma/page/login.php" class="text-danger fw-semibold text-decoration-none">Log in here</a>
      </p>

      <!-- Trust Icons -->
      <div class="border-top mt-5 pt-4 d-flex flex-wrap justify-content-center gap-4 text-muted small">
        <div><i class="bi bi-shield-check text-success me-2"></i> Secure Payments</div>
        <div><i class="bi bi-receipt text-success me-2"></i> Tax Deductible</div>
        <div><i class="bi bi-graph-up text-success me-2"></i> 100% Transparent</div>
        <div><i class="bi bi-lightning-charge text-success me-2"></i> Instant Receipts</div>
      </div>

    </div>
  </div>

  <button id="chatbot-toggler" onclick="toggleChatbot()">
    <i class="bi bi-chat-dots-fill"></i>
  </button>

  <div class="chatbot-container" id="chatbot-window">
    <div class="chatbot-header">
      <div class="d-flex align-items-center gap-2">
        <i class="bi bi-robot"></i>
        <span>SecureDerma Assistant</span>
      </div>
      <button onclick="toggleChatbot()" class="btn-close btn-close-white"></button>
    </div>

    <div class="chatbot-body" id="chat-box">
      <div class="bot-message">
        Hello! I'm the SecureDerma AI. How can I help you with donations today?
      </div>
    </div>

    <div class="chatbot-footer">
      <form id="chat-form" onsubmit="sendMessage(event)">
        <input type="text" id="chat-input" placeholder="Type a message..." required>
        <button type="submit"><i class="bi bi-send-fill"></i></button>
      </form>
    </div>
  </div>

  <?php include('includes/footer.php'); ?>

  <script src="/SecureDerma/js/script.js"></script>
</body>
</html>
