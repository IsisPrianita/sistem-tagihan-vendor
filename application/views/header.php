<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Mulia Industry</title>
<style>
:root{--teal:#00a8a0;--teal-dark:#0098ac;--green:#00a88c;--slate:#445864;--text:#343840;--bg:#f8f8f8;--line:#e6e9eb}
*{box-sizing:border-box}
body{margin:0;font-family:Arial,Helvetica,sans-serif;background:var(--bg);color:var(--text);line-height:1.5}
a{color:var(--teal-dark)}

nav{background:#fff;border-bottom:1px solid var(--line);padding:0 32px;min-height:64px;display:flex;align-items:center;flex-wrap:wrap;gap:4px 24px}
nav .brand{display:flex;align-items:center;gap:10px;margin-right:auto;color:var(--slate);font-size:17px}
nav .mark{display:inline-flex;align-items:center;justify-content:center;width:32px;height:32px;border-radius:6px;background:var(--green);color:#fff;font-weight:700}
nav a{color:var(--text);text-decoration:none;font-size:14px;padding:6px 0;border-bottom:2px solid transparent}
nav a:hover{border-bottom-color:var(--teal)}
nav a.out{color:#4cac50}

.hero{background:linear-gradient(100deg,#7fd6d2 0%,#00b4b0 45%,#00a8a0 100%);color:#fff;text-align:center;padding:28px 16px 68px}
.hero small{display:block;font-family:Georgia,serif;letter-spacing:.14em;text-transform:uppercase;font-size:13px;opacity:.95}
.hero h1{margin:6px 0 0;font-size:34px;font-weight:300;letter-spacing:.06em}

main{max-width:960px;margin:-40px auto 48px;background:#fff;padding:32px;border-radius:6px;box-shadow:0 2px 14px rgba(0,60,60,.08);position:relative}
h2{color:var(--teal-dark);font-size:24px;font-weight:600;margin:0 0 16px}

table{width:100%;border-collapse:collapse;margin:16px 0}
th{color:var(--slate);font-size:13px;text-align:left;padding:10px 12px;border-bottom:2px solid var(--teal)}
td{text-align:left;padding:12px;border-bottom:1px solid var(--line)}
tr:hover td{background:#f4fbfb}

input{padding:9px 11px;margin:4px 0;border:1px solid #cdd5d9;border-radius:4px;font:inherit;background:#fff}
input:focus{outline:2px solid rgba(0,168,160,.35);border-color:var(--teal)}
input[type=checkbox]{margin-right:6px}

button,.btn{background:var(--green);color:#fff;border:0;padding:10px 20px;border-radius:22px;cursor:pointer;text-decoration:none;display:inline-block;font:inherit;font-weight:600}
button:hover,.btn:hover{background:#00967d}
.err{color:#b00020}

body::after{content:"\00a9  Mulia Industry. All rights reserved.";display:block;text-align:center;color:var(--slate);font-size:13px;padding:24px 0 32px}

@media(max-width:1000px){main{margin-left:12px;margin-right:12px;padding:20px}nav{padding:0 16px}}
</style>
</head>
<body>
<nav>
<span class="brand"><img src="<?= base_url('assets/logo.png') ?>" alt="Mulia Industry"></span>
<?php if ($user): ?>
    <?php if ($user->role === 'admin'): ?>
        <a href="<?= site_url('admin') ?>">Tagihan</a>
        <a href="<?= site_url('admin/report') ?>">Report</a>
    <?php else: ?>
        <a href="<?= site_url('invoices') ?>">Tagihan Saya</a>
    <?php endif ?>
    <a class="out" href="<?= site_url('auth/logout') ?>">Logout (<?= html_escape($user->username) ?>)</a>
<?php endif ?>
</nav>
<div class="hero"><small>Mulia Industry Group</small><h1>Sistem Tagihan Vendor</h1></div>
<main>