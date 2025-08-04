<?php
// FILE: app/functions.php

/**
 * Formats seconds into a HH:MM:SS or MM:SS format.
 *
 * @param int $seconds The number of seconds.
 * @return string The formatted time string.
 */
function format_duration(int $seconds): string
{
    if ($seconds <= 0) {
        return '00:00';
    }
    $h = floor($seconds / 3600);
    $m = floor(($seconds % 3600) / 60);
    $s = $seconds % 60;

    if ($h > 0) {
        return sprintf('%02d:%02d:%02d', $h, $m, $s);
    } else {
        return sprintf('%02d:%02d', $m, $s);
    }
}

/**
 * Paginates query results with smart page number display.
 *
 * @param PDO $pdo The PDO database connection object.
 * @param string $query The base SQL query (without LIMIT).
 * @param array $params The parameters for the prepared statement.
 * @param int $perPage Number of items per page.
 * @return array An array containing 'results' and 'pagination_html'.
 */
function paginate(PDO $pdo, string $query, array $params = [], int $perPage = 20): array
{
    $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
    if ($page < 1) $page = 1;

    // Get total count
    $countQuery = "SELECT COUNT(*) " . substr($query, strpos(strtoupper($query), 'FROM'));
    $total_stmt = $pdo->prepare($countQuery);
    $total_stmt->execute($params);
    $total_results = $total_stmt->fetchColumn();
    $total_pages = ceil($total_results / $perPage);

    // Get results for the current page
    $offset = ($page - 1) * $perPage;
    $pagedQuery = $query . " LIMIT :limit OFFSET :offset";
    $stmt = $pdo->prepare($pagedQuery);

    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // ==================================================================
    // --- LOGIKA BARU UNTUK NAVIGASI HALAMAN YANG LEBIH BAIK ---
    // ==================================================================
    $pagination_html = '';
    if ($total_pages > 1) {
        $range = 2; // Jumlah halaman yang ditampilkan di sekitar halaman aktif
        $current_params = $_GET;
        unset($current_params['page']);
        $base_url = '?' . http_build_query($current_params);
        $separator = empty($current_params) ? '' : '&';

        $pagination_html .= '<nav><ul class="pagination justify-content-center">';
        
        // Tombol "Previous"
        if ($page > 1) {
            $pagination_html .= '<li class="page-item"><a class="page-link" href="' . $base_url . $separator . 'page=' . ($page - 1) . '">Previous</a></li>';
        } else {
            $pagination_html .= '<li class="page-item disabled"><span class="page-link">Previous</span></li>';
        }

        // Loop nomor halaman
        $show_dots = true;
        for ($i = 1; $i <= $total_pages; $i++) {
            // Tampilkan nomor jika: ini halaman pertama/terakhir, atau dalam jangkauan halaman aktif
            if ($i == 1 || $i == $total_pages || ($i >= $page - $range && $i <= $page + $range)) {
                $active = ($i == $page) ? 'active' : '';
                $pagination_html .= '<li class="page-item ' . $active . '"><a class="page-link" href="' . $base_url . $separator . 'page=' . $i . '">' . $i . '</a></li>';
                $show_dots = true;
            } elseif ($show_dots) {
                $pagination_html .= '<li class="page-item disabled"><span class="page-link">...</span></li>';
                $show_dots = false;
            }
        }
        
        // Tombol "Next"
        if ($page < $total_pages) {
            $pagination_html .= '<li class="page-item"><a class="page-link" href="' . $base_url . $separator . 'page=' . ($page + 1) . '">Next</a></li>';
        } else {
            $pagination_html .= '<li class="page-item disabled"><span class="page-link">Next</span></li>';
        }

        $pagination_html .= '</ul></nav>';
    }

    return [
        'results' => $results,
        'pagination_html' => $pagination_html
    ];
}
