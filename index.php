<?php
// index.php - Main tournament bracket file with PHP backend
require_once 'config.php';

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
    header('Content-Type: application/json');
    
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (isset($data['action'])) {
        if ($data['action'] === 'save_all') {
            $teams = $data['teams'] ?? [];
            $success = true;
            
            try {
                $pdo->beginTransaction();
                
                foreach ($teams as $key => $value) {
                    $stmt = $pdo->prepare("INSERT INTO tournament_data (bracket_key, team_name) VALUES (?, ?) 
                        ON DUPLICATE KEY UPDATE team_name = VALUES(team_name)");
                    $stmt->execute([$key, $value]);
                }
                
                // Update last saved timestamp
                $stmt = $pdo->prepare("INSERT INTO tournament_settings (setting_key, setting_value) VALUES ('last_saved', NOW()) 
                    ON DUPLICATE KEY UPDATE setting_value = NOW()");
                $stmt->execute();
                
                $pdo->commit();
                echo json_encode(['success' => true, 'message' => 'Tournament saved successfully!']);
            } catch(Exception $e) {
                $pdo->rollBack();
                echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
            }
            exit;
        }
        
        if ($data['action'] === 'load_all') {
            try {
                $stmt = $pdo->query("SELECT bracket_key, team_name FROM tournament_data");
                $results = $stmt->fetchAll();
                
                $teams = [];
                foreach ($results as $row) {
                    $teams[$row['bracket_key']] = $row['team_name'];
                }
                
                // Get last saved time
                $stmt2 = $pdo->prepare("SELECT setting_value FROM tournament_settings WHERE setting_key = 'last_saved'");
                $stmt2->execute();
                $lastSaved = $stmt2->fetch();
                
                echo json_encode([
                    'success' => true, 
                    'teams' => $teams,
                    'last_saved' => $lastSaved ? $lastSaved['setting_value'] : null
                ]);
            } catch(Exception $e) {
                echo json_encode(['success' => false, 'message' => 'Error loading data: ' . $e->getMessage()]);
            }
            exit;
        }
        
        if ($data['action'] === 'reset_all') {
            try {
                $pdo->exec("TRUNCATE TABLE tournament_data");
                $stmt = $pdo->prepare("UPDATE tournament_settings SET setting_value = NULL WHERE setting_key = 'last_saved'");
                $stmt->execute();
                echo json_encode(['success' => true, 'message' => 'Tournament reset successfully!']);
            } catch(Exception $e) {
                echo json_encode(['success' => false, 'message' => 'Error resetting: ' . $e->getMessage()]);
            }
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>MGT Esports Tournament - PHP Backend</title>

<style>
*{
  margin:0;
  padding:0;
  box-sizing:border-box;
}

body{
  background:#0a0a0a;
  font-family:'Segoe UI', Arial, sans-serif;
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
  flex-direction: column;
  padding: 20px;
}

.wrapper{
  width:1200px;
  height:675px;
  margin:0 auto;
  position:relative;
  overflow:hidden;
  background:
    radial-gradient(circle at center, #252525 0%, #151515 65%, #0f0f0f 100%);
  color:white;
  border-radius: 20px;
  box-shadow: 0 25px 40px rgba(0,0,0,0.6);
  border: 1px solid rgba(244,197,91,0.15);
}

.title{
  position:absolute;
  top:28px;
  left:0;
  width:100%;
  text-align:center;
  font-size:38px;
  font-weight:900;
  font-style:italic;
  color:#f4c55b;
  text-shadow:3px 3px 0 #5d3b12;
  letter-spacing: 1px;
  z-index: 10;
  font-family: 'Arial Black', sans-serif;
}

.logo{
  position:absolute;
  top:92px;
  left:50%;
  transform:translateX(-50%);
  z-index:10;
  filter: none;
  background: transparent;
}

.logo img{
  width:140px;
  height:140px;
  object-fit:contain;
  filter: none !important;
  display: block;
  box-shadow: none;
}

.label{
  font-size:10px;
  font-weight:900;
  color:#fff;
  margin-bottom:5px;
  letter-spacing: 0.5px;
  text-shadow: 0 1px 1px rgba(0,0,0,0.5);
}

.match{
  position:absolute;
  width:115px;
  z-index:5;
}

.card{
  width:115px;
  height:24px;
  background:#e0e0e0;
  border-radius:6px;
  margin-bottom:7px;
  box-shadow: inset 0 1px 3px rgba(255,255,255,0.6), 0 1px 2px rgba(0,0,0,0.2);
  overflow:hidden;
  transition: all 0.1s;
  display: flex;
  align-items: center;
}

.team-input{
  width:100%;
  height:100%;
  border:none;
  outline:none;
  background:transparent;
  padding:0 5px;
  font-size:11px;
  font-weight:700;
  color:#111;
  font-family:'Segoe UI', Arial, sans-serif;
  /* Allow text to shrink visually via JS scaling */
  white-space: nowrap;
  overflow: hidden;
  min-width: 0;
}

.team-input::placeholder{
  color:#555;
  font-weight: 500;
  font-size: 10px;
}

.lines{
  position:absolute;
  inset:0;
  width:1200px;
  height:675px;
  z-index:2;
  pointer-events: none;
}

.lines path{
  fill:none;
  stroke:#e0e0e0;
  stroke-width:3.5;
  stroke-linecap:round;
  stroke-linejoin:round;
  filter: drop-shadow(0 1px 1px rgba(0,0,0,0.3));
}

.final-line{
  position:absolute;
  width:4px;
  height:55px;
  background:#e0e0e0;
  left:598px;
  top:390px;
  z-index:2;
}

/* LEFT SIDE */
.l1{ left:35px; top:75px; }
.l2{ left:35px; top:230px; }
.l3{ left:35px; top:385px; }
.l4{ left:35px; top:540px; }
.lq1{ left:200px; top:145px; }
.lq2{ left:200px; top:455px; }
.ls{ left:370px; top:315px; }

/* RIGHT SIDE */
.r1{ right:35px; top:75px; }
.r2{ right:35px; top:230px; }
.r3{ right:35px; top:385px; }
.r4{ right:35px; top:540px; }
.rq1{ right:200px; top:145px; }
.rq2{ right:200px; top:455px; }
.rs{ right:370px; top:315px; }

/* CENTER */
.final{
  position:absolute;
  left:542px;
  top:315px;
  width:115px;
  text-align:center;
  z-index:5;
}

.champion{
  position:absolute;
  left:510px;
  top:455px;
  width:180px;
  text-align:center;
  z-index:5;
}

.champion .card{
  width:180px;
  height:34px;
  background: linear-gradient(145deg, #e8e8e8, #d0d0d0);
}

.champion .team-input{
  text-align:center;
  font-size:14px;
  font-weight:900;
  color:#000;
}

/* BUTTON STYLES */
.button-container {
  margin-top: 32px;
  text-align: center;
  position: relative;
  z-index: 20;
  display: flex;
  gap: 15px;
  justify-content: center;
  flex-wrap: wrap;
}

.save-btn, .download-btn, .load-btn, .reset-btn {
  background: linear-gradient(135deg, #f4c55b, #e0a82b);
  border: none;
  padding: 10px 28px;
  font-size: 16px;
  font-weight: bold;
  font-family: 'Segoe UI', Arial, sans-serif;
  color: #1e1a0c;
  border-radius: 50px;
  cursor: pointer;
  box-shadow: 0 6px 14px rgba(0,0,0,0.3);
  transition: transform 0.2s, box-shadow 0.2s;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  letter-spacing: 0.8px;
}

.save-btn:hover, .download-btn:hover, .load-btn:hover, .reset-btn:hover {
  transform: translateY(-3px);
  box-shadow: 0 12px 22px rgba(0,0,0,0.4);
  background: linear-gradient(135deg, #ffde8a, #edb32e);
}

.btn-icon {
  font-size: 20px;
}

.status-msg {
  margin-top: 15px;
  padding: 8px 20px;
  border-radius: 40px;
  font-size: 13px;
  font-weight: bold;
  background: rgba(0,0,0,0.7);
  display: inline-block;
  color: #f4c55b;
}

/* responsive */
@media(max-width:1200px){
  .wrapper{
    transform:scale(0.8);
    transform-origin:top left;
    margin-bottom: 30px;
  }
  .button-container {
    margin-top: 60px;
  }
  body{
    padding: 10px;
  }
}
</style>
</head>

<body>

<div class="wrapper" id="tournamentGrid">
  <div class="title">MGT ESPORTS CS TOURNAMENT</div>
  <div class="logo">
    <img src="https://i.ibb.co/1t876NJQ/eb.png" alt="MGT Esports Logo">
  </div>

  <svg class="lines" viewBox="0 0 1200 675" preserveAspectRatio="none">
    <path d="M150 99 H180 V169 H200" />
    <path d="M150 254 H180 V169 H200" />
    <path d="M150 409 H180 V479 H200" />
    <path d="M150 564 H180 V479 H200" />
    <path d="M315 169 H350 V339 H370" />
    <path d="M315 479 H350 V339 H370" />
    <path d="M485 339 H542" />
    <path d="M1050 99 H1020 V169 H1000" />
    <path d="M1050 254 H1020 V169 H1000" />
    <path d="M1050 409 H1020 V479 H1000" />
    <path d="M1050 564 H1020 V479 H1000" />
    <path d="M885 169 H850 V339 H830" />
    <path d="M885 479 H850 V339 H830" />
    <path d="M715 339 H657" />
  </svg>

  <!-- LEFT MATCHES -->
  <div class="match l1"><div class="label">1/8 FINALS</div><div class="card"><input type="text" class="team-input" data-key="l1_t1" placeholder="Team 1"></div><div class="card"><input type="text" class="team-input" data-key="l1_t2" placeholder="Team 2"></div></div>
  <div class="match l2"><div class="card"><input type="text" class="team-input" data-key="l2_t1" placeholder="Team 3"></div><div class="card"><input type="text" class="team-input" data-key="l2_t2" placeholder="Team 4"></div></div>
  <div class="match l3"><div class="card"><input type="text" class="team-input" data-key="l3_t1" placeholder="Team 5"></div><div class="card"><input type="text" class="team-input" data-key="l3_t2" placeholder="Team 6"></div></div>
  <div class="match l4"><div class="card"><input type="text" class="team-input" data-key="l4_t1" placeholder="Team 7"></div><div class="card"><input type="text" class="team-input" data-key="l4_t2" placeholder="Team 8"></div></div>
  <div class="match lq1"><div class="label">1/4 FINALS</div><div class="card"><input type="text" class="team-input" data-key="lq1_t1" placeholder="Winner"></div><div class="card"><input type="text" class="team-input" data-key="lq1_t2" placeholder="Winner"></div></div>
  <div class="match lq2"><div class="card"><input type="text" class="team-input" data-key="lq2_t1" placeholder="Winner"></div><div class="card"><input type="text" class="team-input" data-key="lq2_t2" placeholder="Winner"></div></div>
  <div class="match ls"><div class="label">SEMIFINAL</div><div class="card"><input type="text" class="team-input" data-key="ls_t1" placeholder="Winner"></div><div class="card"><input type="text" class="team-input" data-key="ls_t2" placeholder="Winner"></div></div>

  <!-- RIGHT MATCHES -->
  <div class="match r1"><div class="label">1/8 FINALS</div><div class="card"><input type="text" class="team-input" data-key="r1_t1" placeholder="Team 9"></div><div class="card"><input type="text" class="team-input" data-key="r1_t2" placeholder="Team 10"></div></div>
  <div class="match r2"><div class="card"><input type="text" class="team-input" data-key="r2_t1" placeholder="Team 11"></div><div class="card"><input type="text" class="team-input" data-key="r2_t2" placeholder="Team 12"></div></div>
  <div class="match r3"><div class="card"><input type="text" class="team-input" data-key="r3_t1" placeholder="Team 13"></div><div class="card"><input type="text" class="team-input" data-key="r3_t2" placeholder="Team 14"></div></div>
  <div class="match r4"><div class="card"><input type="text" class="team-input" data-key="r4_t1" placeholder="Team 15"></div><div class="card"><input type="text" class="team-input" data-key="r4_t2" placeholder="Team 16"></div></div>
  <div class="match rq1"><div class="label">1/4 FINALS</div><div class="card"><input type="text" class="team-input" data-key="rq1_t1" placeholder="Winner"></div><div class="card"><input type="text" class="team-input" data-key="rq1_t2" placeholder="Winner"></div></div>
  <div class="match rq2"><div class="card"><input type="text" class="team-input" data-key="rq2_t1" placeholder="Winner"></div><div class="card"><input type="text" class="team-input" data-key="rq2_t2" placeholder="Winner"></div></div>
  <div class="match rs"><div class="label">SEMIFINAL</div><div class="card"><input type="text" class="team-input" data-key="rs_t1" placeholder="Winner"></div><div class="card"><input type="text" class="team-input" data-key="rs_t2" placeholder="Winner"></div></div>

  <!-- FINAL & CHAMPION -->
  <div class="final"><div class="label">FINAL</div><div class="card"><input type="text" class="team-input" data-key="final_t1" placeholder="Finalist"></div><div class="card"><input type="text" class="team-input" data-key="final_t2" placeholder="Finalist"></div></div>
  <div class="final-line"></div>
  <div class="champion"><div class="label">🏆 CHAMPION 🏆</div><div class="card"><input type="text" class="team-input" data-key="champion" placeholder="Champion"></div></div>
</div>

<div class="button-container">
  <button class="save-btn" id="saveTournamentBtn">
    <span class="btn-icon">💾</span> SAVE TOURNAMENT
  </button>
  <button class="load-btn" id="loadTournamentBtn">
    <span class="btn-icon">🔄</span> LOAD SAVED
  </button>
  <button class="reset-btn" id="resetTournamentBtn">
    <span class="btn-icon">🗑️</span> RESET ALL
  </button>
  <button class="download-btn" id="downloadGridBtn">
    <span class="btn-icon">📸</span> DOWNLOAD PNG
  </button>
</div>
<div id="statusMsg" class="status-msg"></div>

<script src="https://cdn.jsdelivr.net/npm/html-to-image@1.11.11/dist/html-to-image.min.js"></script>
<script>
// ── Auto-scale font so full team name is always visible ──────────────────────
function autoScaleInput(input) {
  const card       = input.closest('.card');
  const isChampion = card && card.closest('.champion') !== null;

  // Base sizes
  const MAX_FONT   = isChampion ? 14 : 11;
  const MIN_FONT   = 6;
  const PADDING    = 10; // total left+right padding in px

  // Available width
  const available  = (card ? card.clientWidth : input.clientWidth) - PADDING;

  // Measure text at max size using a canvas
  const canvas     = autoScaleInput._canvas || (autoScaleInput._canvas = document.createElement('canvas'));
  const ctx        = canvas.getContext('2d');

  let fontSize = MAX_FONT;
  ctx.font = `700 ${fontSize}px 'Segoe UI', Arial, sans-serif`;
  let textWidth = ctx.measureText(input.value || '').width;

  // Shrink until it fits or we hit the minimum
  while (textWidth > available && fontSize > MIN_FONT) {
    fontSize -= 0.5;
    ctx.font = `700 ${fontSize}px 'Segoe UI', Arial, sans-serif`;
    textWidth = ctx.measureText(input.value || '').width;
  }

  input.style.fontSize = fontSize + 'px';
}

// Apply to every input on load and on each keystroke / programmatic change
const allInputs = document.querySelectorAll('.team-input');
const statusDiv = document.getElementById('statusMsg');

allInputs.forEach(input => {
  input.addEventListener('input', () => autoScaleInput(input));
});

// Also expose a global helper so loadTournament() can trigger rescale
function rescaleAll() {
  allInputs.forEach(autoScaleInput);
}
// ────────────────────────────────────────────────────────────────────────────

function showMessage(msg, isError = false) {
    statusDiv.textContent = msg;
    statusDiv.style.color = isError ? '#ff8888' : '#f4c55b';
    setTimeout(() => {
        if(statusDiv.textContent === msg) {
            statusDiv.textContent = '';
        }
    }, 3000);
}

// Save tournament to PHP backend
async function saveTournament() {
    const teamsData = {};
    allInputs.forEach(input => {
        const key = input.getAttribute('data-key');
        if(key) {
            teamsData[key] = input.value;
        }
    });
    
    showMessage('Saving tournament data...');
    
    try {
        const response = await fetch(window.location.href, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ action: 'save_all', teams: teamsData })
        });
        
        const result = await response.json();
        if(result.success) {
            showMessage('✓ Tournament saved successfully to database!');
        } else {
            showMessage('✗ Error: ' + result.message, true);
        }
    } catch(error) {
        showMessage('✗ Connection error: ' + error.message, true);
    }
}

// Load tournament from PHP backend
async function loadTournament() {
    showMessage('Loading saved tournament data...');
    try {
        const response = await fetch(window.location.href, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ action: 'load_all' })
        });
        
        const result = await response.json();
        if(result.success && result.teams) {
            let loadedCount = 0;
            allInputs.forEach(input => {
                const key = input.getAttribute('data-key');
                if(key && result.teams[key] !== undefined) {
                    input.value = result.teams[key];
                    if(result.teams[key]) loadedCount++;
                }
            });

            // Rescale all after loading
            rescaleAll();

            if(result.last_saved) {
                showMessage(`✓ Loaded ${loadedCount} teams! Last saved: ${new Date(result.last_saved).toLocaleString()}`);
            } else {
                showMessage(`✓ Loaded ${loadedCount} teams from database.`);
            }
        } else {
            showMessage('No saved data found or error loading.', true);
        }
    } catch(error) {
        showMessage('✗ Failed to load data: ' + error.message, true);
    }
}

// Reset all tournament data
async function resetTournament() {
    if(confirm('⚠️ Are you sure you want to reset ALL tournament data? This cannot be undone!')) {
        try {
            const response = await fetch(window.location.href, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ action: 'reset_all' })
            });
            
            const result = await response.json();
            if(result.success) {
                allInputs.forEach(input => {
                    input.value = '';
                    autoScaleInput(input); // reset font size too
                });
                showMessage('✓ Tournament reset successfully! All fields cleared.');
            } else {
                showMessage('✗ Error resetting: ' + result.message, true);
            }
        } catch(error) {
            showMessage('✗ Failed to reset: ' + error.message, true);
        }
    }
}

// Download as image
async function downloadImage() {
    const grid = document.getElementById('tournamentGrid');
    const btn = document.getElementById('downloadGridBtn');
    const originalText = btn.innerHTML;
    btn.innerHTML = `<span class="btn-icon">⏳</span> RENDERING...`;
    btn.disabled = true;
    
    try {
        const dataUrl = await htmlToImage.toPng(grid, {
            backgroundColor: '#0f0f0f',
            pixelRatio: 2.5,
            quality: 1.0,
            cacheBust: true
        });
        const link = document.createElement('a');
        const date = new Date().toISOString().slice(0,19).replace(/:/g, '-');
        link.download = `MGT_Bracket_${date}.png`;
        link.href = dataUrl;
        link.click();
        showMessage('✓ Bracket image downloaded!');
    } catch(err) {
        showMessage('✗ Failed to generate image: ' + err.message, true);
    } finally {
        btn.innerHTML = originalText;
        btn.disabled = false;
    }
}

// Event listeners
document.getElementById('saveTournamentBtn').addEventListener('click', saveTournament);
document.getElementById('loadTournamentBtn').addEventListener('click', loadTournament);
document.getElementById('resetTournamentBtn').addEventListener('click', resetTournament);
document.getElementById('downloadGridBtn').addEventListener('click', downloadImage);

// Auto load when page loads
window.addEventListener('DOMContentLoaded', () => {
    loadTournament();
});
</script>
</body>
</html>