<?php
// submit.php
header('Content-Type: application/json; charset=utf-8');

// Path to the data file (ensure this folder exists and is writable)
define('DATA_FILE', __DIR__ . '/data/attendance.json');

// Read JSON body
$raw = file_get_contents('php://input');
$input = json_decode($raw, true);
if(!$input){
    echo json_encode(['success'=>false,'error'=>'Invalid request.']);
    exit;
}

$name = trim($input['name'] ?? '');
$attendance = trim($input['attendance'] ?? '');

if($name === '' || !in_array($attendance, ['Yes','No'])){
    echo json_encode(['success'=>false,'error'=>'Missing or invalid fields.']);
    exit;
}

// Create entry
$entry = [
    'id' => uniqid('', true),
    'name' => htmlspecialchars($name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
    'attendance' => $attendance,
    'timestamp' => gmdate('c') // UTC ISO8601
];

// Ensure data folder exists
if(!is_dir(dirname(DATA_FILE))){
    @mkdir(dirname(DATA_FILE), 0755, true);
}

// Initialize file if missing
if(!file_exists(DATA_FILE)){
    file_put_contents(DATA_FILE, json_encode([] , JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));
}

// Acquire lock, read, append, write
$fp = fopen(DATA_FILE, 'c+');
if(!$fp){
    echo json_encode(['success'=>false,'error'=>'Unable to open data file.']);
    exit;
}

flock($fp, LOCK_EX);
fseek($fp, 0);
$contents = stream_get_contents($fp);
$items = json_decode($contents, true);
if(!is_array($items)) $items = [];
$items[] = $entry;

// rewind and write
ftruncate($fp, 0);
rewind($fp);
fwrite($fp, json_encode($items, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));
fflush($fp);
flock($fp, LOCK_UN);
fclose($fp);

echo json_encode(['success'=>true,'entry'=>$entry]);
exit;
?>
