<div class="container py-4">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 mb-2">Installation Manual</h1>
            <p class="text-muted mb-0">Quick setup for PHP-based TeamSpace Groupware.</p>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <h2 class="h5">Requirements</h2>
            <ul class="mb-0">
                <li>PHP 8.2+ with <code>pdo_mysql</code>, <code>mbstring</code>, <code>curl</code>, <code>openssl</code>, <code>fileinfo</code>, and <code>gd</code> or <code>imagick</code></li>
                <li>MySQL 5.7+ or MariaDB</li>
                <li>Apache with rewrite or Nginx</li>
                <li>Composer 2.x</li>
            </ul>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <h2 class="h5">Install Steps</h2>
<pre class="mb-0"><code>git clone https://github.com/DeepRegular/groupware.git
cd groupware
composer install --no-dev
sudo mysql -e "CREATE DATABASE groupware CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
  CREATE USER 'groupware'@'localhost' IDENTIFIED BY 'change-me';
  GRANT ALL PRIVILEGES ON groupware.* TO 'groupware'@'localhost';"
# schema.sql first, then every upgrade_*.sql in name order
cat db/schema.sql db/upgrade_*.sql | mysql -u groupware -p groupware
cp config/database_sample.php config/database.php   # set username / password
cp config/config_sample.php config/config.php
sudo chown -R www-data uploads exports storage public/uploads</code></pre>
            <p class="mt-3 mb-0">In <code>config/database.php</code>, <code>charset</code> must be the character set name <code>utf8mb4</code>, not a collation name.
            Alternatively, skip the database and config steps and open the site in a browser: without <code>config/database.php</code> it redirects to the web installer at <code>/install.php</code>.</p>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <h2 class="h5">Post-Install</h2>
            <ul class="mb-0">
                <li>Set document root to <code>public/</code>.</li>
                <li>Manual install: log in as <code>admin</code> / <code>admin123</code> and change the password immediately. Web installer: log in with the administrator you registered there.</li>
                <li>Delete <code>public/install.php</code>.</li>
                <li>Configure mail, notification, and security settings from System Settings.</li>
                <li>Set cron jobs for queue and automation scripts.</li>
            </ul>
        </div>
    </div>

    <div class="alert alert-warning">
        Before any upgrade, take a full backup from <strong>System Settings &gt; Backup Management</strong>.
    </div>
</div>
