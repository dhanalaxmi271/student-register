
<?php

$db_host = 'sql202.infinityfree.com';
$db_user = 'if0_43795185';
$db_pass = 'dhanlax123';
$db_name = 'if0_43795185_register';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli(
        $db_host,
        $db_user,
        $db_pass,
        $db_name
    );

    $conn->set_charset('utf8mb4');

} catch (mysqli_sql_exception $e) {

    error_log('Database connection failed: ' . $e->getMessage());

    http_response_code(500);
    exit('Database connection failed. Please try again later.');
}
?>
