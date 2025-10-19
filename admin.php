<?php
// admin.php
session_start();

// Simple configuration — change this password before uploading
define('ADMIN_PASS', 'thereseAdmin2025'); // <<< change this to a strong password
define('DATA_FILE', __DIR__ . '/data/attendance.json');

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if(isset($_POST['login_pass'])){
    if($_POST['login_pass'] === ADMIN_PASS){
        $_SESSION['is_admin'] = true;
    } else {
        $error = 'Incorrect password.';
    }
}

if(!empty($_GET['logout'])){
    session_destroy();
    header('Location: admin.php');
    exit;
}

if(!empty($_POST['delete_id']) && !empty($_SESSION['is_admin'])){
    $id = $_POST['delete_id'];
    $data = json_decode(file_get_contents(DATA_FILE), true) ?? [];
    $data = array_values(array_filter($data, function($e) use($id){ return ($e['id'] ?? '') !== $id; }));
    file_put_contents(DATA_FILE, json_encode($data, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));
    header('Location: admin.php');
    exit;
}

if(!empty($_POST['edit_id']) && !empty($_SESSION['is_admin'])){
    $id = $_POST['edit_id'];
    $newName = trim($_POST['name'] ?? '');
    $newAttendance = $_POST['attendance'] ?? 'No';
    $data = json_decode(file_get_contents(DATA_FILE), true) ?? [];
    foreach($data as &$e){
        if(($e['id'] ?? '') === $id){
            $e['name'] = htmlspecialchars($newName, ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8');
            $e['attendance'] = in_array($newAttendance, ['Yes','No']) ? $newAttendance : $e['attendance'];
            $e['edited_at'] = gmdate('c');
        }
    }
    file_put_contents(DATA_FILE, json_encode($data, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));
    header('Location: admin.php');
    exit;
}

// Read entries for display
$entries = [];
if(file_exists(DATA_FILE)){
    $entries = json_decode(file_get_contents(DATA_FILE), true) ?? [];
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Admin — Attendance</title>
<style>
 body{font-family:Arial,Helvetica,sans-serif;background:#fff0f6;padding:18px}
 .wrap{max-width:980px;margin:0 auto;background:#fff;padding:16px;border-radius:12px;box-shadow:0 8px 24px rgba(0,0,0,0.08)}
 h2{color:#d63384;margin:0 0 10px}
 form.login{margin-bottom:12px}
 table{width:100%;border-collapse:collapse}
 th,td{padding:8px;border-bottom:1px solid #f3d3e1}
 .btn{padding:6px 10px;border-radius:8px;border:none;cursor:pointer}
 .del{background:#f6c0d9;color:#7b042a}
 .edit{background:#ffd6ea;color:#7b042a}
 .logout{float:right}
 .small{font-size:13px;color:#666}
 .center{text-align:center}
</style>
</head>
<body>
  <div class="wrap">
    <h2>Admin — Manage Attendance</h2>
    <?php if(empty($_SESSION['is_admin'])): ?>
      <form method="post" class="login">
        <label>Enter admin password:</label><br/>
        <input type="password" name="login_pass" required />
        <button type="submit" class="btn">Login</button>
      </form>
      <?php if(!empty($error)) echo '<div style="color:red">'.$error.'</div>'; ?>
      <p class="small">After login you can edit or delete entries.</p>
    <?php else: ?>
      <a href="admin.php?logout=1" class="logout">Logout</a>
      <p>Logged in as admin. Total responses: <?php echo count($entries); ?></p>

      <table>
        <thead><tr><th>#</th><th>Name</th><th>Attendance</th><th>Submitted</th><th>Actions</th></tr></thead>
        <tbody>
        <?php if(empty($entries)): ?>
          <tr><td colspan="5" class="center">No entries yet.</td></tr>
        <?php else: ?>
          <?php foreach($entries as $i => $e): ?>
            <tr>
              <td><?php echo $i+1; ?></td>
              <td><?php echo htmlspecialchars($e['name'] ?? ''); ?></td>
              <td><?php echo htmlspecialchars($e['attendance'] ?? ''); ?></td>
              <td><?php echo htmlspecialchars($e['timestamp'] ?? ''); if(!empty($e['edited_at'])) echo '<br/><small>edited: '.htmlspecialchars($e['edited_at']).'</small>'; ?></td>
              <td>
                <form method="post" style="display:inline-block;margin:0 4px;">
                  <input type="hidden" name="delete_id" value="<?php echo $e['id'] ?? ''; ?>"/>
                  <button type="submit" class="btn del" onclick="return confirm('Delete this entry?');">Delete</button>
                </form>

                <button onclick="showEdit('<?php echo $e['id'] ?? ''; ?>','<?php echo htmlspecialchars(addslashes($e['name'] ?? '')); ?>','<?php echo $e['attendance'] ?? ''; ?>')" class="btn edit">Edit</button>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
      </table>

      <div id="editBox" style="display:none;margin-top:12px;padding:12px;border:1px solid #f3d3e1;border-radius:8px;background:#fffef;"> 
        <h3>Edit entry</h3>
        <form method="post" id="editForm">
          <input type="hidden" name="edit_id" id="edit_id" value=""/>
          <label>Name</label><br/>
          <input type="text" name="name" id="edit_name" required style="width:60%;padding:6px;border-radius:6px;border:1px solid #e6a5c9"/><br/>
          <label>Attendance</label><br/>
          <select name="attendance" id="edit_attendance" style="padding:6px;border-radius:6px;border:1px solid #e6a5c9">
            <option value="Yes">Yes</option>
            <option value="No">No</option>
          </select>
          <div style="margin-top:8px">
            <button type="submit" class="btn">Save</button>
            <button type="button" class="btn" onclick="hideEdit()">Cancel</button>
          </div>
        </form>
      </div>

      <script>
      function showEdit(id,name,att){
        document.getElementById('editBox').style.display = 'block';
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_attendance').value = att;
        window.scrollTo(0,document.body.scrollHeight);
      }
      function hideEdit(){
        document.getElementById('editBox').style.display = 'none';
      }
      </script>

    <?php endif; ?>
  </div>
</body>
</html>
