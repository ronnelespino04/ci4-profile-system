<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users</title>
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
            letter-spacing: -0.01em;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: var(--ink);
            color: #fff;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.8rem;
            font-weight: 500;
            letter-spacing: 0.02em;
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
            transition: background 0.18s, transform 0.12s;
        }

        .btn-primary:hover { background: #3c3733; transform: translateY(-1px); }

        /* ── Main layout ── */
        main {
            max-width: 860px;
            margin: 0 auto;
            padding: 3rem 2rem 5rem;
            animation: fadeIn 0.4s ease both;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .page-header {
            margin-bottom: 2.25rem;
        }

        .page-title {
            font-family: 'DM Serif Display', serif;
            font-size: 2.1rem;
            letter-spacing: -0.03em;
            line-height: 1.15;
            color: var(--ink);
        }

        .page-title em {
            font-style: italic;
            color: var(--accent);
        }

        .page-meta {
            margin-top: 0.4rem;
            font-size: 0.82rem;
            color: var(--muted);
            font-weight: 300;
        }

        /* ── Search bar ── */
        .search-bar {
            display: flex;
            gap: 8px;
            margin-bottom: 2.5rem;
        }

        .search-bar input {
            flex: 1;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 10px 14px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.875rem;
            color: var(--ink);
            outline: none;
            transition: border-color 0.18s, box-shadow 0.18s;
        }

        .search-bar input::placeholder { color: var(--muted); }

        .search-bar input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(180, 83, 9, 0.1);
        }

        .btn-search {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 10px 18px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.82rem;
            font-weight: 500;
            color: var(--ink);
            cursor: pointer;
            transition: background 0.15s, border-color 0.15s;
            white-space: nowrap;
        }

        .btn-search:hover {
            background: var(--accent-l);
            border-color: var(--accent);
            color: var(--accent);
        }

        /* ── User grid ── */
        .user-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 1.25rem;
        }

        .user-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: transform 0.2s, box-shadow 0.2s;
            animation: cardIn 0.35s ease both;
        }

        .user-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 24px rgba(28,25,23,0.1);
        }

        @keyframes cardIn {
            from { opacity: 0; transform: translateY(12px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .user-card:nth-child(2) { animation-delay: 0.06s; }
        .user-card:nth-child(3) { animation-delay: 0.12s; }
        .user-card:nth-child(4) { animation-delay: 0.18s; }
        .user-card:nth-child(5) { animation-delay: 0.24s; }
        .user-card:nth-child(6) { animation-delay: 0.30s; }

        .avatar-wrap {
            width: 100%;
            aspect-ratio: 1 / 1;
            background: var(--bg);
            overflow: hidden;
        }

        .avatar-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.35s ease;
        }

        .user-card:hover .avatar-wrap img {
            transform: scale(1.04);
        }

        .user-info {
            padding: 0.875rem 1rem;
            border-top: 1px solid var(--border);
        }

        .user-name {
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--ink);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* ── Empty state ── */
        .empty {
            grid-column: 1 / -1;
            text-align: center;
            padding: 4rem 2rem;
            color: var(--muted);
        }

        .empty-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            opacity: 0.4;
        }

        .empty p {
            font-size: 0.9rem;
        }

        /* ── Pagination ── */
        .pagination-wrap {
            margin-top: 3rem;
            display: flex;
            justify-content: center;
        }

        /* CI4 pager override */
        .pagination-wrap nav ul {
            display: flex;
            gap: 4px;
            list-style: none;
            padding: 0;
        }

        .pagination-wrap nav ul li a,
        .pagination-wrap nav ul li span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 36px;
            height: 36px;
            padding: 0 10px;
            border: 1px solid var(--border);
            border-radius: 7px;
            font-size: 0.82rem;
            font-weight: 500;
            color: var(--muted);
            background: var(--surface);
            text-decoration: none;
            transition: all 0.15s;
        }

        .pagination-wrap nav ul li a:hover {
            border-color: var(--accent);
            color: var(--accent);
            background: var(--accent-l);
        }

        .pagination-wrap nav ul li.active span {
            background: var(--ink);
            border-color: var(--ink);
            color: #fff;
        }
    </style>
</head>
<body>

<nav>
    <a href="#" class="nav-brand">People</a>
    <a href="<?= base_url('users/create') ?>" class="btn-primary">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Add User
    </a>
</nav>

<main>

    <div class="page-header">
        <h1 class="page-title">User <em>Directory</em></h1>
        <p class="page-meta"><?= count($users) ?> member<?= count($users) !== 1 ? 's' : '' ?> found</p>
    </div>

    <form method="get" class="search-bar">
        <input type="text"
               name="search"
               placeholder="Search by name…"
               value="<?= esc($_GET['search'] ?? '') ?>">
        <button type="submit" class="btn-search">Search</button>
    </form>

    <div class="user-grid">
        <?php if (!empty($users)): ?>
            <?php foreach ($users as $user): ?>
                <div class="user-card">
                    <div class="avatar-wrap">
                        <img src="<?= base_url('uploads/' . $user['avatar']) ?>"
                             alt="<?= esc($user['name']) ?>">
                    </div>
                    <div class="user-info">
                        <p class="user-name"><?= esc($user['name']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty">
                <div class="empty-icon">○</div>
                <p>No users found.</p>
            </div>
        <?php endif; ?>
    </div>

    <div class="pagination-wrap">
        <?= $pager->links() ?>
    </div>

</main>

</body>
</html>