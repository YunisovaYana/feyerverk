<?php
function isLoggedIn() {
    return isset($_SESSION['id_user']);
}

function isAdmin() {
    return isset($_SESSION['role_id']) && $_SESSION['role_id'] == 1;
}

function getStatusText($status) {
    $statuses = [
        'new' => 'Новая',
        'in_progress' => 'В работе',
        'completed' => 'Завершена',
        'cancelled' => 'Отменена'
    ];
    return $statuses[$status] ?? $status;
}

function getStatusColor($status) {
    $colors = [
        'new' => '#FFB627',
        'in_progress' => '#FF6B35',
        'completed' => '#2A9D8F',
        'cancelled' => '#E63946'
    ];
    return $colors[$status] ?? '#6C757D';
}

function formatPrice($price) {
    return number_format($price, 0, ',', ' ') . ' ₽';
}

function truncate($text, $length = 100) {
    if (mb_strlen($text) <= $length) return $text;
    return mb_substr($text, 0, $length) . '...';
}

function getCategoryText($category) {
    $categories = [
        'decoration' => 'Оформление',
        'host' => 'Ведущие',
        'photographer' => 'Фотографы',
        'catering' => 'Кейтеринг',
        'entertainment' => 'Развлечения',
        'additional' => 'Дополнительно'
    ];
    return $categories[$category] ?? $category;
}

function getServiceImage($service) {
    if (!empty($service['image_url']) && file_exists($_SERVER['DOCUMENT_ROOT'] . '/prazdnik/localhost/' . $service['image_url'])) {
        return $service['image_url'];
    }
    return 'assets/media/services/service_1.jpg';
}

function translit($text) {
    $rus = ['а','б','в','г','д','е','ё','ж','з','и','й','к','л','м','н','о','п','р','с','т','у','ф','х','ц','ч','ш','щ','ъ','ы','ь','э','ю','я','А','Б','В','Г','Д','Е','Ё','Ж','З','И','Й','К','Л','М','Н','О','П','Р','С','Т','У','Ф','Х','Ц','Ч','Ш','Щ','Ъ','Ы','Ь','Э','Ю','Я'];
    $lat = ['a','b','v','g','d','e','e','zh','z','i','y','k','l','m','n','o','p','r','s','t','u','f','h','ts','ch','sh','sch','','y','','e','yu','ya','A','B','V','G','D','E','E','Zh','Z','I','Y','K','L','M','N','O','P','R','S','T','U','F','H','Ts','Ch','Sh','Sch','','Y','','E','Yu','Ya'];
    return str_replace($rus, $lat, $text);
}

function formatPhone($phone) {
    $digits = preg_replace('/\D/', '', $phone);
    if (strlen($digits) == 10) $digits = '7' . $digits;
    if (strlen($digits) == 11 && $digits[0] == '8') $digits[0] = '7';

    if (strlen($digits) == 11) {
        return '+7 (' . substr($digits, 1, 3) . ') ' . substr($digits, 4, 3) . '-' . substr($digits, 7, 2) . '-' . substr($digits, 9, 2);
    }
    return $phone;
}

function isValidPassword($password) {
    if (strlen($password) < 8) return false;
    if (!preg_match('/[A-Za-zА-Яа-яЁё]/u', $password)) return false;
    if (!preg_match('/\d/', $password)) return false;
    if (!preg_match('/[!@#$%^&*()_\-+=\[\]{};:\'",.<>?\/\\\\|`~]/', $password)) return false;
    return true;
}

function isValidPhone($phone) {
    $digits = preg_replace('/\D/', '', $phone);

    if (strlen($digits) !== 11) return false;

    if ($digits[0] !== '7' && $digits[0] !== '8') return false;

    return true;
}

function log_request($handler, $data) {
    $time = date('Y-m-d H:i:s');
    $message = $time . ' | ' . $handler . ' | ' . json_encode($data, JSON_UNESCAPED_UNICODE) . "\n";
    file_put_contents($_SERVER['DOCUMENT_ROOT'] . '/server.log', $message, FILE_APPEND);
}
?>