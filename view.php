<?php
// view.php - shows a simple public table and auto-refreshes by fetching the JSON file
$dataFile = __DIR__ . '/data/attendance.json';
$entries = [];
if(file_exists($dataFile)){
    $raw = file_get_contents($dataFile);
    $entries = json_decode($raw, true);
    if(!is_array($entries)) $entries = [];
}
// We'll output the HTML below
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Attendance List — Therese Clementine</title>
  <style>
    body{font-family:Arial,Helvetica,sans-serif;background:#fff0f6;margin:0;padding:18px}
    .wrap{max-width:900px;margin:0 auto;background:#fff;border-radius:12px;padding:18px;box-shadow:0 8px 30px rgba(0,0,0,0.08)}
    h2{color:#d63384;margin:0 0 8px}
    .meta{color:#666;font-size:13px;margin-bottom:12px}
    table{width:100%;border-collapse:collapse}
    thead th{background:#ffd6ea;color:#8a0b46;padding:10px;border-radius:6px}
    th,td{padding:10px;border-bottom:1px solid #f3d3e1;text-align:left;font-size:14px}
    .yes{color:green;font-weight:700}
    .no{color:#b12f6a;font-weight:700}
    .count{margin-top:12px;font-weight:700}
    .small{font-size:13px;color:#666}
  </style>
</head>
<body>
  <div class="wrap">
    <h2>🎈 Attendance — Therese Clementine A. Gonzales (1st Birthday)</h2>
    <div class="meta">November 8, 2025 • 1:00 PM - 3:00 PM — Live list (auto-refresh)</div>

    <div id="tableWrap">
      <!-- Table will be rendered here -->
    </div>

    <div class="small">This list is public and updates automatically every 8 seconds for real-time viewing.</div>
  </div>

<script>
  async function fetchEntries(){
    try{
      const resp = await fetch('data/attendance.json?_=' + Date.now());
      if(!resp.ok) return [];
      const arr = await resp.json();
      return Array.isArray(arr) ? arr : [];
    }catch(e){
      return [];
    }
  }

  function renderTable(items){
    let html = '';
    if(items.length === 0){
      html = '<p>No responses yet.</p>';
    } else {
      // sort by timestamp ascending
      items.sort((a,b) => new Date(a.timestamp) - new Date(b.timestamp));
      let yes = 0, no = 0;
      html += '<table><thead><tr><th>#</th><th>Name</th><th>Attendance</th><th>Submitted</th></tr></thead><tbody>';
      items.forEach((it, idx) => {
        if(it.attendance === 'Yes') yes++; else no++;
        const time = new Date(it.timestamp).toLocaleString();
        html += `<tr><td>${idx+1}</td><td>${escapeHtml(it.name)}</td><td class="${it.attendance==='Yes' ? 'yes':'no'}">${it.attendance}</td><td>${time}</td></tr>`;
      });
      html += '</tbody></table>';
      html += `<div class="count">Total responses: ${items.length} — Yes: ${yes} — No: ${no}</div>`;
    }
    document.getElementById('tableWrap').innerHTML = html;
  }

  function escapeHtml(s){ return String(s).replace(/[&<>"']/g, function(m){ return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]; }); }

  async function refresh(){
    const items = await fetchEntries();
    renderTable(items);
  }

  refresh();
  setInterval(refresh, 8000);
</script>
</body>
</html>
