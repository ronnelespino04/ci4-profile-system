<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add User</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:       #f7f5f2;
            --surface:  #ffffff;
            --border:   #e8e3dc;
            --ink:      #1c1917;
            --muted:    #78716c;
            --accent:   #b45309;
            --accent-l: #fef3c7;
            --danger:   #dc2626;
            --shadow:   0 1px 3px rgba(28,25,23,0.06), 0 4px 16px rgba(28,25,23,0.06);
        }

        body {
            background: var(--bg);
            color: var(--ink);
            font-family: 'DM Sans', sans-serif;
            font-weight: 400;
            min-height: 100vh;
        }

        /* ── Nav ── */
        nav {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 0 2.5rem;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .nav-brand {
            font-family: 'DM Serif Display', serif;
            font-size: 1.15rem;
            color: var(--ink);
            text-decoration: none;
        }

        .btn-ghost {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: transparent;
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 7px 14px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.8rem;
            font-weight: 500;
            color: var(--muted);
            text-decoration: none;
            cursor: pointer;
            transition: color 0.15s, border-color 0.15s, background 0.15s;
        }

        .btn-ghost:hover {
            color: var(--ink);
            border-color: var(--ink);
            background: var(--bg);
        }

        /* ── Layout ── */
        main {
            display: flex;
            align-items: flex-start;
            justify-content: center;
            padding: 4rem 2rem 6rem;
            animation: fadeIn 0.4s ease both;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .form-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            box-shadow: var(--shadow);
            width: 100%;
            max-width: 460px;
            overflow: hidden;
        }

        .form-card-header {
            padding: 2rem 2.25rem 1.5rem;
            border-bottom: 1px solid var(--border);
        }

        .breadcrumb {
            font-size: 0.75rem;
            color: var(--muted);
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .breadcrumb a {
            color: var(--muted);
            text-decoration: none;
            transition: color 0.15s;
        }

        .breadcrumb a:hover { color: var(--accent); }

        .breadcrumb span { opacity: 0.5; }

        .form-title {
            font-family: 'DM Serif Display', serif;
            font-size: 1.6rem;
            letter-spacing: -0.025em;
            line-height: 1.2;
        }

        .form-title em {
            font-style: italic;
            color: var(--accent);
        }

        .form-body {
            padding: 2rem 2.25rem 2.25rem;
        }

        /* ── Fields ── */
        .field {
            margin-bottom: 1.5rem;
        }

        .field label {
            display: block;
            font-size: 0.78rem;
            font-weight: 500;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 6px;
        }

        .field input[type="text"] {
            width: 100%;
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 11px 14px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.9rem;
            color: var(--ink);
            outline: none;
            transition: border-color 0.18s, box-shadow 0.18s, background 0.18s;
        }

        .field input[type="text"]::placeholder { color: var(--muted); }

        .field input[type="text"]:focus {
            background: var(--surface);
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(180, 83, 9, 0.1);
        }

        /* ── File upload ── */
        .upload-zone {
            position: relative;
            border: 1.5px dashed var(--border);
            border-radius: 10px;
            background: var(--bg);
            cursor: pointer;
            transition: border-color 0.18s, background 0.18s;
            overflow: hidden;
        }

        .upload-zone:hover {
            border-color: var(--accent);
            background: var(--accent-l);
        }

        .upload-zone input[type="file"] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
            width: 100%;
            height: 100%;
        }

        .upload-inner {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 2rem 1rem;
            pointer-events: none;
        }

        .upload-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: var(--surface);
            border: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--muted);
        }

        .upload-text {
            font-size: 0.82rem;
            color: var(--muted);
            text-align: center;
            line-height: 1.5;
        }

        .upload-text strong {
            color: var(--ink);
            font-weight: 500;
        }

        .preview-wrap {
            display: none;
            align-items: center;
            gap: 12px;
            padding: 1rem 1.25rem;
        }

        .preview-wrap img {
            width: 48px;
            height: 48px;
            border-radius: 8px;
            object-fit: cover;
            border: 1px solid var(--border);
        }

        .preview-name {
            font-size: 0.82rem;
            color: var(--ink);
            font-weight: 500;
        }

        .preview-size {
            font-size: 0.75rem;
            color: var(--muted);
        }

        /* ── Divider ── */
        .field-divider {
            border: none;
            border-top: 1px solid var(--border);
            margin: 1.75rem 0;
        }

        /* ── Actions ── */
        .form-actions {
            display: flex;
            gap: 10px;
        }

        .btn-submit {
            flex: 1;
            background: var(--ink);
            color: #fff;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.875rem;
            font-weight: 500;
            padding: 11px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.18s, transform 0.12s;
        }

        .btn-submit:hover { background: #3c3733; transform: translateY(-1px); }
        .btn-submit:active { transform: translateY(0); }

        .btn-cancel {
            padding: 11px 18px;
            background: transparent;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.875rem;
            color: var(--muted);
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            transition: color 0.15s, border-color 0.15s;
        }

        .btn-cancel:hover {
            color: var(--danger);
            border-color: var(--danger);
        }
    </style>
</head>
<body>

<nav>
    <a href="<?= base_url('users') ?>" class="nav-brand">People</a>
    <a href="<?= base_url('users') ?>" class="btn-ghost">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
        Back
    </a>
</nav>

<main>
    <div class="form-card">

        <div class="form-card-header">
            <div class="breadcrumb">
                <a href="<?= base_url('users') ?>">Users</a>
                <span>›</span>
                <span>New</span>
            </div>
            <h1 class="form-title">Create <em>Profile</em></h1>
        </div>

        <div class="form-body">
            <form action="<?= base_url('users/store') ?>"
                  method="post"
                  enctype="multipart/form-data"
                  id="createForm">

                <?= csrf_field() ?>

                <div class="field">
                    <label for="name">Full Name</label>
                    <input type="text"
                           id="name"
                           name="name"
                           placeholder="e.g. Maria Santos"
                           autocomplete="off">
                </div>

                <div class="field">
                    <label>Profile Picture</label>
                    <div class="upload-zone" id="uploadZone">
                        <input type="file"
                               name="avatar"
                               id="avatarInput"
                               accept="image/*">
                        <div class="upload-inner" id="uploadInner">
                            <div class="upload-icon">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 16 12 12 8 16"/><line x1="12" y1="12" x2="12" y2="21"/><path d="M20.39 18.39A5 5 0 0 0 18 9h-1.26A8 8 0 1 0 3 16.3"/></svg>
                            </div>
                            <div class="upload-text">
                                <strong>Click to upload</strong> or drag & drop<br>
                                PNG, JPG, WEBP up to 5MB
                            </div>
                        </div>
                        <div class="preview-wrap" id="previewWrap">
                            <img id="previewImg" src="" alt="Preview">
                            <div>
                                <div class="preview-name" id="previewName">—</div>
                                <div class="preview-size" id="previewSize">—</div>
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="field-divider">

                <div class="form-actions">
                    <a href="<?= base_url('users') ?>" class="btn-cancel">Cancel</a>
                    <button type="submit" class="btn-submit">Save User</button>
                </div>

            </form>
        </div>
    </div>
</main>

<script>
    const input    = document.getElementById('avatarInput');
    const inner    = document.getElementById('uploadInner');
    const preview  = document.getElementById('previewWrap');
    const img      = document.getElementById('previewImg');
    const name     = document.getElementById('previewName');
    const size     = document.getElementById('previewSize');

    input.addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = e => {
            img.src = e.target.result;
            name.textContent = file.name;
            size.textContent = (file.size / 1024).toFixed(0) + ' KB';
            inner.style.display = 'none';
            preview.style.display = 'flex';
        };
        reader.readAsDataURL(file);
    });
</script>

</body>
</html>