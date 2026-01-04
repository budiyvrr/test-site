<?php
// Fail ini harus berada dalam folder yang sama dengan dashboard.php, atau anda perlu ubah pautan.

// Data olok-olok penuh untuk Kempen
$all_campaigns = [
    101 => [
        'title' => 'Dana Bantuan Banjir Perak (ID: 101)',
        'description' => 'Kempen ini bertujuan untuk mengumpul dana kecemasan bagi mangsa banjir di beberapa daerah di Perak. Sumbangan anda akan digunakan untuk menyediakan makanan, air bersih, dan kit kebersihan.',
        'organizer' => 'UPSI Community Service Club',
        'progress' => 85,
        'amount_collected' => 'RM 8,500.00',
        'target' => 'RM 10,000.00',
        'donors' => 55,
        'image_url' => 'https://placehold.co/800x400/FF0000/FFFFFF?text=Bantuan+Banjir',
        'status' => 'Aktif',
    ],
    102 => [
        'title' => 'Dana Kecemasan Pelajar Memerlukan (ID: 102)',
        'description' => 'Bantu pelajar yang mengalami kesulitan kewangan yang tidak dijangka untuk menampung kos sara hidup dan pengajian mereka. Setiap sen amat bermakna!',
        'organizer' => 'Jabatan Hal Ehwal Pelajar',
        'progress' => 30,
        'amount_collected' => 'RM 1,500.00',
        'target' => 'RM 5,000.00',
        'donors' => 12,
        'image_url' => 'https://placehold.co/800x400/007bff/FFFFFF?text=Pelajar+Memerlukan',
        'status' => 'Aktif',
    ],
    103 => [
        'title' => 'Kempen Derma Buku Teks Terpakai (ID: 103)',
        'description' => 'Kami mengumpul buku teks universiti terpakai untuk diedarkan kepada pelajar baharu yang kurang berkemampuan. Sasaran kami adalah untuk mengumpul 500 naskhah buku.',
        'organizer' => 'Persatuan Pustaka',
        'progress' => 60,
        'amount_collected' => '300 Buku',
        'target' => '500 Buku',
        'donors' => 28,
        'image_url' => 'https://placehold.co/800x400/28a745/FFFFFF?text=Derma+Buku',
        'status' => 'Aktif',
    ],
];

// 1. Dapatkan ID dari URL (Query Parameter)
$campaign_id = isset($_GET['id']) ? intval($_GET['id']) : null;

if ($campaign_id && isset($all_campaigns[$campaign_id])) {
    // Jika ID sah dan kempen wujud
    $campaign = $all_campaigns[$campaign_id];
} else {
    // Jika ID tidak sah, setkan kempen kepada data ralat
    $campaign = [
        'title' => 'Kempen Tidak Ditemui',
        'description' => 'ID kempen yang anda cari tidak sah atau kempen tersebut telah ditamatkan.',
        'organizer' => 'N/A',
        'progress' => 0,
        'amount_collected' => 'RM 0.00',
        'target' => 'RM 0.00',
        'donors' => 0,
        'image_url' => 'https://placehold.co/800x400/6c757d/FFFFFF?text=404+Not+Found',
        'status' => 'Tamat',
    ];
}

?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($campaign['title']) ?> - SecureDerma</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        /* Gaya Kustom untuk Halaman Butiran */
        body { background-color: #f8f9fa; }
        .campaign-header {
            background-color: white;
            padding: 20px;
            border-bottom: 1px solid #eee;
        }
        .campaign-image {
            width: 100%;
            height: auto;
            max-height: 400px;
            object-fit: cover;
            border-radius: 0.75rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .progress-bar-danger {
            background-color: #d9534f !important;
        }
        .info-card {
            border-radius: 0.75rem;
            border: none;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }
        .btn-donate {
            background-color: #d9534f;
            color: white;
            font-size: 1.1rem;
            padding: 0.75rem 2rem;
            border-radius: 50rem;
            transition: background-color 0.3s;
        }
        .btn-donate:hover {
            background-color: #c9302c;
            color: white;
        }
    </style>
</head>
<body>

<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <a href="dashboard.php" class="btn btn-sm btn-outline-secondary mb-3">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Papan Pemuka
            </a>
            <div class="campaign-header rounded-3 shadow-sm">
                <h1 class="fw-bold text-dark-emphasis"><?= htmlspecialchars($campaign['title']) ?></h1>
                <p class="lead text-muted">Dianjurkan oleh: <span class="fw-semibold text-danger"><?= htmlspecialchars($campaign['organizer']) ?></span></p>
            </div>
        </div>
    </div>
    
    <div class="row g-4">
        <!-- Lajur Kiri: Butiran Kempen -->
        <div class="col-lg-8">
            <div class="card info-card p-3">
                <img src="<?= htmlspecialchars($campaign['image_url']) ?>" class="campaign-image mb-4" alt="Imej Kempen">
                <div class="card-body">
                    <h5 class="fw-bold text-danger mb-3">Keterangan Kempen</h5>
                    <p><?= nl2br(htmlspecialchars($campaign['description'])) ?></p>

                    <h5 class="fw-bold text-danger mt-4 mb-3">Kemas Kini Terkini</h5>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">10 Nov 2024: Dana telah melepasi 75% sasaran! Terima kasih kepada semua penderma.</li>
                        <li class="list-group-item">01 Nov 2024: Kempen dilancarkan secara rasmi.</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Lajur Kanan: Status & Derma -->
        <div class="col-lg-4">
            <div class="card info-card p-4 sticky-top" style="top: 20px;">
                <h4 class="fw-bold text-center mb-4">Status & Sasaran</h4>

                <div class="text-center mb-3">
                    <span class="badge rounded-pill p-2 <?= $campaign['status'] === 'Aktif' ? 'bg-success' : 'bg-secondary' ?>"><?= htmlspecialchars($campaign['status']) ?></span>
                </div>

                <div class="text-center mb-4">
                    <p class="mb-0 small text-muted">Telah Dikumpul</p>
                    <h2 class="fw-bolder text-danger"><?= htmlspecialchars($campaign['amount_collected']) ?></h2>
                    <p class="mb-0 small text-muted">daripada sasaran <?= htmlspecialchars($campaign['target']) ?></p>
                </div>

                <!-- Bar Kemajuan -->
                <div class="progress mb-4" role="progressbar" aria-label="Kemajuan" aria-valuenow="<?= $campaign['progress'] ?>" aria-valuemin="0" aria-valuemax="100" style="height: 1.5rem;">
                    <div class="progress-bar progress-bar-danger fw-bold" style="width: <?= $campaign['progress'] ?>%">
                        <?= $campaign['progress'] ?>%
                    </div>
                </div>

                <div class="d-flex justify-content-between small mb-4">
                    <span class="text-muted"><i class="bi bi-person-fill me-1"></i> <?= $campaign['donors'] ?> Penderma</span>
                    <span class="text-muted"><i class="bi bi-calendar-check me-1"></i> Baki: 15 Hari</span>
                </div>
                
                <!-- Butang Derma -->
                <?php if ($campaign['status'] === 'Aktif'): ?>
                    <a href="#" class="btn btn-donate w-100 mt-2 shadow-lg" role="button">
                        <i class="bi bi-heart-fill me-2"></i> Derma Sekarang
                    </a>
                <?php else: ?>
                    <button class="btn btn-secondary w-100 mt-2" disabled>
                        Kempen Telah Tamat
                    </button>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>