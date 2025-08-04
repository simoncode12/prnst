<?php
$page_title = 'Dashboard';
require_once __DIR__ . '/includes/header.php';

// Fetch stats dari database situs
$total_videos = $pdo->query("SELECT COUNT(*) FROM videos")->fetchColumn();
$total_views_fake = $pdo->query("SELECT SUM(views) FROM videos")->fetchColumn();
$avg_rating = $pdo->query("SELECT AVG(rating) FROM videos")->fetchColumn();

$latest_videos = $pdo->query("SELECT title, slug, date_added FROM videos ORDER BY date_added DESC LIMIT 5")->fetchAll();

?>

<h1 class="mb-4">Dashboard</h1>

<h4 class="mb-3">Site Database Stats</h4>
<div class="row">
    <div class="col-md-4">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-film"></i> Total Videos</h5>
                <p class="card-text fs-3"><?= number_format($total_videos) ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-eye-fill"></i> Total Views (Fake)</h5>
                <p class="card-text fs-3"><?= number_format($total_views_fake) ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-warning mb-3">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-star-fill"></i> Average Rating</h5>
                <p class="card-text fs-3"><?= number_format($avg_rating, 2) ?></p>
            </div>
        </div>
    </div>
</div>

<hr class="my-4">

<h4 class="mb-3">Real Visitor Analytics (Sample Data) 📊</h4>
<p class="text-muted">Data di bawah ini adalah contoh. Untuk data asli, Anda perlu mengintegrasikan dengan API Google Analytics.</p>

<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">Traffic Sources</div>
            <div class="card-body">
                <canvas id="trafficSourceChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">Top Countries</div>
            <div class="card-body">
                <canvas id="topCountriesChart"></canvas>
            </div>
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // PENTING: Di aplikasi nyata, data di bawah ini harus Anda ambil dari API Google Analytics.
    // Ini adalah data contoh untuk demonstrasi.
    
    // Data Contoh untuk Sumber Traffic
    const trafficData = {
        labels: ['Google', 'Direct', 'Bing', 'Social Media', 'Other'],
        datasets: [{
            label: 'Sessions',
            data: [1250, 600, 150, 210, 90], // Contoh data
            backgroundColor: [
                'rgba(255, 99, 132, 0.7)',
                'rgba(54, 162, 235, 0.7)',
                'rgba(255, 206, 86, 0.7)',
                'rgba(75, 192, 192, 0.7)',
                'rgba(153, 102, 255, 0.7)',
            ],
        }]
    };

    // Data Contoh untuk Negara
    const countryData = {
        labels: ['USA', 'Indonesia', 'India', 'Germany', 'Brazil', 'UK'],
        datasets: [{
            label: 'Visitors',
            data: [800, 450, 300, 250, 180, 150], // Contoh data
            backgroundColor: 'rgba(75, 192, 192, 0.7)',
            borderColor: 'rgba(75, 192, 192, 1)',
            borderWidth: 1
        }]
    };

    // Inisialisasi Chart Sumber Traffic (Pie Chart)
    const trafficCtx = document.getElementById('trafficSourceChart').getContext('2d');
    new Chart(trafficCtx, {
        type: 'pie',
        data: trafficData,
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top' },
                title: { display: true, text: 'Traffic Sources by Session' }
            }
        }
    });

    // Inisialisasi Chart Negara (Bar Chart)
    const countryCtx = document.getElementById('topCountriesChart').getContext('2d');
    new Chart(countryCtx, {
        type: 'bar',
        data: countryData,
        options: {
            responsive: true,
            indexAxis: 'y', // Membuat bar menjadi horizontal
            scales: {
                x: { beginAtZero: true }
            },
            plugins: {
                legend: { display: false },
                title: { display: true, text: 'Top Visitor Countries' }
            }
        }
    });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
