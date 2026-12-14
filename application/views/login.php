<style>
.login{max-width:380px;margin:8px auto 16px}
.login h2{margin-bottom:4px}
.login .sub{color:var(--slate);margin:0 0 20px;font-size:14px}
.login label{display:block;font-size:13px;font-weight:600;color:var(--slate);margin-top:16px}
.login input[type=text],.login input[type=password]{width:100%;padding:12px 14px;margin-top:6px;font-size:15px}
.login .show{display:flex;align-items:center;font-weight:400;margin-top:12px}
.login button{width:100%;margin-top:24px;padding:13px}
.login .err{background:#fdecee;border-left:3px solid #b00020;padding:10px 12px;border-radius:4px;margin:0 0 8px}
</style>

<div class="login">
    <h2>Masuk</h2>
    <p class="sub">Gunakan akun vendor atau admin Mulia Industry.</p>

    <?php if (!empty($error)): ?>
        <p class="err"><?= html_escape($error) ?></p>
    <?php endif ?>

    <?= form_open('auth') ?>
        <label for="u">Username</label>
        <input type="text" id="u" name="username" autocomplete="username" required autofocus>

        <label for="pw">Password</label>
        <input type="password" id="pw" name="password" autocomplete="current-password" required>

        <label class="show">
            <input type="checkbox" onchange="document.getElementById('pw').type = this.checked ? 'text' : 'password'">
            Tampilkan password
        </label>

        <button>Masuk</button>
    </form>
</div>