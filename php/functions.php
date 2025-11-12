<?php
// php/functions.php
// Ghi chú: file này dùng chung, include ở các trang cần thiết.
// Yêu cầu: php/connect.php đã include session_start() và tạo $conn.

if (session_status() === PHP_SESSION_NONE) session_start();

/**
 * paginate_html
 * @param int $total_rows
 * @param int $current_page
 * @param int $per_page
 * @param string $base_url (ví dụ 'menu.php?page=')
 */
function paginate_html($total_rows, $current_page = 1, $per_page = 6, $base_url = 'menu.php?page=') {
    $total_pages = (int) ceil($total_rows / $per_page);
    if ($total_pages <= 1) return '';
    $current_page = max(1, min($current_page, $total_pages));
    $html = '<nav class="pagination" style="margin-top:12px;">';
    if ($current_page > 1) {
        $html .= '<a href="'.$base_url.($current_page-1).'">&laquo; Prev</a> ';
    }
    $window = 5;
    $start = max(1, $current_page - floor($window/2));
    $end = min($total_pages, $start + $window - 1);
    for ($i = $start; $i <= $end; $i++) {
        if ($i == $current_page) $html .= '<strong style="margin:0 6px">'.$i.'</strong> ';
        else $html .= '<a href="'.$base_url.$i.'" style="margin:0 6px">'.$i.'</a> ';
    }
    if ($current_page < $total_pages) {
        $html .= '<a href="'.$base_url.($current_page+1).'">Next &raquo;</a>';
    }
    $html .= '</nav>';
    return $html;
}

/**
 * Captcha verification (case-insensitive)
 */
function captcha_verify($user_input) {
    if (session_status() === PHP_SESSION_NONE) session_start();
    // Accept either 'captcha_text' or legacy 'captcha' key for compatibility
    $stored = null;
    if (!empty($_SESSION['captcha_text'])) {
        $stored = $_SESSION['captcha_text'];
    } elseif (!empty($_SESSION['captcha'])) {
        $stored = $_SESSION['captcha'];
    }
    if ($stored === null) return false;
    $ok = strcasecmp(trim($stored), trim($user_input)) === 0;
    // Prevent reuse of the same captcha value
    unset($_SESSION['captcha_text'], $_SESSION['captcha']);
    return $ok;
}
