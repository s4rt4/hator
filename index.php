<?php

// —-- LOGIKA PHP —--

// Variabel untuk menyimpan hasil & status
$active_tab = $_POST['active_tab'] ?? 'generate'; // Tab mana yang aktif
$generated_hash = '';
$verify_result = '';
$verify_class = '';

// Input values untuk 'sticky form' agar tidak hilang saat reload
$input_pass_gen = $_POST['password_gen'] ?? '';
$input_algo_gen = $_POST['algo_gen'] ?? 'bcrypt';
$input_pass_ver = $_POST['password_ver'] ?? '';
$input_hash_ver = $_POST['hash_ver'] ?? '';


// 1. Logika untuk GENERATE HASH
if (isset($_POST['generate'])) {
    $password_to_hash = $input_pass_gen;
    $algorithm = $input_algo_gen;

    if (!empty($password_to_hash)) {
        switch ($algorithm) {
            case 'bcrypt':
                // Ini adalah fungsi KUNCI yang kompatibel dengan Joomla/WP
                $generated_hash = password_hash($password_to_hash, PASSWORD_DEFAULT);
                break;
            case 'md5':
                $generated_hash = hash('md5', $password_to_hash);
                break;
            case 'sha256':
                $generated_hash = hash('sha256', $password_to_hash);
                break;
        }
    }
}

// 2. Logika untuk VERIFY HASH
if (isset($_POST['verify'])) {
    $password_to_check = $input_pass_ver;
    $hash_from_db = $input_hash_ver;
    
    if (!empty($password_to_check) && !empty($hash_from_db)) {
        
        // Logika verifikasi cerdas:
        // 1. Coba dulu Bcrypt (karena password_verify() aman & hanya bekerja u/ Bcrypt)
        if (password_verify($password_to_check, $hash_from_db)) {
            $verify_result = '✅ COCOK (Format: Bcrypt)';
            $verify_class = 'success';
        } 
        // 2. Jika gagal & formatnya MD5, cek sebagai MD5
        elseif (strlen($hash_from_db) === 32 && hash('md5', $password_to_check) === $hash_from_db) {
            $verify_result = '✅ COCOK (Format: MD5)';
            $verify_class = 'success';
        }
        // 3. Jika gagal & formatnya SHA-256, cek sebagai SHA-256
        elseif (strlen($hash_from_db) === 64 && hash('sha256', $password_to_check) === $hash_from_db) {
            $verify_result = '✅ COCOK (Format: SHA-256)';
            $verify_class = 'success';
        }
        // 4. Jika semua gagal
        else {
            $verify_result = '❌ TIDAK COCOK. Password atau hash salah.';
            $verify_class = 'error';
        }
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hator - Hash Generator</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="icon" href="shield-halved-solid.svg" type="image/svg+xml">
    <style>
        :root {
            --color-dark-bg: #1a1a1a;
            --color-card-bg: #2b2b2b;
            --color-text: #e0e0e0;
            --color-text-muted: #aaa;
            --color-border: #444;
            --color-gold: #c9a959; /* Nuansa emas */
            
            --color-generate: #0d6efd; /* Biru */
            --color-generate-bg: rgba(13, 110, 253, 0.15);
            --color-verify: #198754;   /* Hijau */
            --color-verify-bg: rgba(25, 135, 84, 0.15);
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: var(--color-dark-bg);
            color: var(--color-text);
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding-top: 50px;
            min-height: 100vh;
            margin: 0;
        }

        .container {
            width: 90%;
            max-width: 500px;
        }

        .app-header {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 20px;
            color: var(--color-gold);
        }
        .app-header i {
            font-size: 2.5rem;
        }
        .app-header h1 {
            margin: 0;
            font-size: 2.5rem;
            font-weight: 300;
        }
        .app-header span {
            font-size: 0.9rem;
            color: var(--color-text-muted);
            align-self: flex-end;
            padding-bottom: 5px;
        }

        .card {
            background-color: var(--color-card-bg);
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            /* Border emas tipis */
            border: 1px solid var(--color-gold);
            /* Border atas dinamis */
            border-top-width: 3px;
            transition: border-top-color 0.3s ease;
        }

        .tab-nav {
            display: flex;
            background-color: rgba(0,0,0,0.2);
        }
        .tab-link {
            flex: 1;
            padding: 15px;
            background: transparent;
            border: none;
            border-bottom: 3px solid transparent;
            color: var(--color-text-muted);
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        /* Konten Tab */
        .tab-content {
            display: none; /* Sembunyi by default */
            padding: 25px;
        }
        .tab-content.active {
            display: block; /* Tampil jika aktif */
        }
        
        /* --- Style Dinamis per Tab --- */
        
        /* Generate Tab (Biru) */
        .card.tab-generate { border-top-color: var(--color-generate); }
        .card.tab-generate .tab-link.active {
            color: var(--color-generate);
            border-bottom-color: var(--color-generate);
            background-color: var(--color-generate-bg);
        }
        .tab-content#generate .btn-submit { background-color: var(--color-generate); }
        .tab-content#generate .btn-submit:hover { background-color: #0b5ed7; }

        /* Verify Tab (Hijau) */
        .card.tab-verify { border-top-color: var(--color-verify); }
        .card.tab-verify .tab-link.active {
            color: var(--color-verify);
            border-bottom-color: var(--color-verify);
            background-color: var(--color-verify-bg);
        }
        .tab-content#verify .btn-submit { background-color: var(--color-verify); }
        .tab-content#verify .btn-submit:hover { background-color: #157347; }
        
        /* --- Form Styling --- */
        
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--color-text-muted);
        }
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px;
            background-color: #333;
            border: 1px solid var(--color-border);
            border-radius: 5px;
            color: var(--color-text);
            box-sizing: border-box; 
            font-size: 1rem;
        }
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--color-gold);
            box-shadow: 0 0 0 3px rgba(201, 169, 89, 0.2);
        }
        .form-group select {
            appearance: none;
        }
        
        .btn-submit {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 5px;
            color: white;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.2s;
            margin-top: 10px;
        }
        
        /* Output & Result */
        .output-container {
            position: relative;
        }
        .output-container input {
            font-family: "Courier New", Courier, monospace;
            font-weight: bold;
            background-color: #111;
        }
        .copy-btn {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            background: #6c757d;
            color: white;
            border: none;
            border-radius: 4px;
            padding: 5px 10px;
            font-size: 0.8rem;
            cursor: pointer;
            opacity: 0.7;
            transition: opacity 0.2s;
        }
        .copy-btn:hover {
            opacity: 1;
        }
        
        .result-box {
            padding: 15px;
            border-radius: 5px;
            margin-top: 15px;
            font-weight: bold;
            text-align: center;
        }
        .result-box.success {
            background-color: var(--color-verify-bg);
            color: #5cb85c;
            border: 1px solid var(--color-verify);
        }
        .result-box.error {
            background-color: rgba(217, 83, 79, 0.15);
            color: #d9534f;
            border: 1px solid #d9534f;
        }

    </style>
</head>
<body>

    <div class="container">
        <div class="app-header">
            <i class="fa-solid fa-shield-halved"></i>
            <div>
                <h1>Hator</h1>
                <span>hash generator</span>
            </div>
        </div>

        <form method="POST">
            <input type="hidden" id="active_tab_input" name="active_tab" value="<?php echo htmlspecialchars($active_tab); ?>">
            
            <div class="card <?php echo ($active_tab === 'verify') ? 'tab-verify' : 'tab-generate'; ?>" id="card-container">
                
                <nav class="tab-nav">
                    <button type="button" class="tab-link <?php echo ($active_tab === 'generate') ? 'active' : ''; ?>" data-tab="generate">
                        <i class="fa-solid fa-bolt"></i> Create Hash
                    </button>
                    <button type="button" class="tab-link <?php echo ($active_tab === 'verify') ? 'active' : ''; ?>" data-tab="verify">
                        <i class="fa-solid fa-check-double"></i> Verify Hash
                    </button>
                </nav>

                <div class="tab-content <?php echo ($active_tab === 'generate') ? 'active' : ''; ?>" id="generate">
                    <div class="form-group">
                        <label for="password_gen">Password Teks Biasa:</label>
                        <input type="text" id="password_gen" name="password_gen" value="<?php echo htmlspecialchars($input_pass_gen); ?>" placeholder="Misal: admin123">
                    </div>
                    
                    <div class="form-group">
                        <label for="algo_gen">Algoritma:</label>
                        <select id="algo_gen" name="algo_gen">
                            <option value="bcrypt" <?php echo ($input_algo_gen === 'bcrypt') ? 'selected' : ''; ?>>Bcrypt (Default - Joomla, WordPress)</option>
                            <option value="sha256" <?php echo ($input_algo_gen === 'sha256') ? 'selected' : ''; ?>>SHA-256</option>
                            <option value="md5" <?php echo ($input_algo_gen === 'md5') ? 'selected' : ''; ?>>MD5 (Legacy)</option>
                        </select>
                    </div>
                    
                    <button type="submit" name="generate" class="btn-submit">Buat Hash</button>

                    <?php if ($generated_hash): ?>
                        <div class="form-group" style="margin-top: 20px;">
                            <label for="hash_result">Hasil Hash:</label>
                            <div class="output-container">
                                <input type="text" id="hash_result" value="<?php echo htmlspecialchars($generated_hash); ?>" readonly>
                                <button type="button" class="copy-btn" id="copyBtn">Copy</button>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="tab-content <?php echo ($active_tab === 'verify') ? 'active' : ''; ?>" id="verify">
                    <div class="form-group">
                        <label for="password_ver">Password Teks Biasa:</label>
                        <input type="text" id="password_ver" name="password_ver" value="<?php echo htmlspecialchars($input_pass_ver); ?>" placeholder="Password yang ingin Anda tes">
                    </div>
                    
                    <div class="form-group">
                        <label for="hash_ver">Hash dari Database:</label>
                        <input type="text" id="hash_ver" name="hash_ver" value="<?php echo htmlspecialchars($input_hash_ver); ?>" placeholder="Paste hash dari phpMyAdmin (contoh: $2y$10$...)">
                    </div>
                    
                    <button type="submit" name="verify" class="btn-submit">Verifikasi</button>
                    
                    <?php if ($verify_result): ?>
                        <div class="result-box <?php echo $verify_class; ?>">
                            <?php echo $verify_result; ?>
                        </div>
                    <?php endif; ?>
                </div>
                
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const cardContainer = document.getElementById('card-container');
            const tabLinks = document.querySelectorAll('.tab-link');
            const tabContents = document.querySelectorAll('.tab-content');
            const activeTabInput = document.getElementById('active_tab_input');
            const copyBtn = document.getElementById('copyBtn');

            // Logika ganti Tab
            tabLinks.forEach(link => {
                link.addEventListener('click', () => {
                    const tabId = link.getAttribute('data-tab'); // 'generate' or 'verify'

                    // 1. Update nuansa warna card (UI Realtime)
                    if (tabId === 'generate') {
                        cardContainer.classList.remove('tab-verify');
                        cardContainer.classList.add('tab-generate');
                    } else {
                        cardContainer.classList.remove('tab-generate');
                        cardContainer.classList.add('tab-verify');
                    }
                    
                    // 2. Update status 'active' di tombol
                    tabLinks.forEach(item => item.classList.remove('active'));
                    link.classList.add('active');

                    // 3. Tampilkan konten tab yang sesuai
                    tabContents.forEach(content => {
                        if (content.id === tabId) {
                            content.classList.add('active');
                        } else {
                            content.classList.remove('active');
                        }
                    });
                    
                    // 4. Update hidden input agar PHP tahu tab mana yang aktif saat di-submit
                    activeTabInput.value = tabId;
                });
            });

            // Logika tombol Copy
            if (copyBtn) {
                copyBtn.addEventListener('click', () => {
                    const hashInput = document.getElementById('hash_result');
                    hashInput.select();
                    hashInput.setSelectionRange(0, 99999); // Untuk mobile
                    
                    try {
                        navigator.clipboard.writeText(hashInput.value).then(() => {
                            const originalText = copyBtn.innerText;
                            copyBtn.innerText = 'Copied!';
                            copyBtn.style.background = '#28a745'; // Hijau
                            setTimeout(() => {
                                copyBtn.innerText = originalText;
                                copyBtn.style.background = '#6c757d';
                            }, 2000);
                        });
                    } catch (err) {
                        // Fallback jika API clipboard gagal
                        document.execCommand('copy');
                        alert('Hash disalin ke clipboard');
                    }
                });
            }
        });
    </script>

</body>
</html>