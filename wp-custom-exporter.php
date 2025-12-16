<?php

/**
 * Plugin Name: New Export
 * Description: WordPress content exporter plugin
 * Version: 1.1
 * Author: Your Name
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Enable error logging for debugging
add_action('init', 'new_export_setup_error_handling');

function new_export_setup_error_handling()
{
    if (isset($_GET['page']) && $_GET['page'] === 'new-export-tool' && isset($_GET['action']) && $_GET['action'] === 'download') {
        // Enable error reporting to log
        @ini_set('display_errors', 0);
        @ini_set('log_errors', 1);
        @error_reporting(E_ALL);

        // Set custom error handler
        set_error_handler('new_export_error_handler');
        register_shutdown_function('new_export_shutdown_handler');
    }
}

function new_export_error_handler($errno, $errstr, $errfile, $errline)
{
    error_log("New Export Error [$errno]: $errstr in $errfile on line $errline");
    return false;
}

function new_export_shutdown_handler()
{
    $error = error_get_last();
    if ($error !== null && in_array($error['type'], [E_ERROR, E_CORE_ERROR, E_COMPILE_ERROR, E_PARSE])) {
        error_log("New Export Fatal Error: " . print_r($error, true));
    }
}

// Add admin menu
add_action('admin_menu', 'new_export_add_admin_menu');

function new_export_add_admin_menu()
{
    add_management_page(
        'Export Tool',
        'Export Tool',
        'export',
        'new-export-tool',
        'new_export_admin_page'
    );
}

// Handle export request
add_action('admin_init', 'new_export_handle_download');

function new_export_handle_download()
{
    if (
        isset($_GET['page']) && $_GET['page'] === 'new-export-tool' &&
        isset($_GET['action']) && $_GET['action'] === 'download' &&
        isset($_GET['type']) &&
        current_user_can('export')
    ) {

        check_admin_referer('new_export_download');

        // Prevent any output before headers
        ob_start();

        try {
            new_export_do_export(sanitize_text_field($_GET['type']));
        } catch (Exception $e) {
            ob_end_clean();
            wp_die('Export failed: ' . esc_html($e->getMessage()) . '<br><br><a href="' . esc_url(admin_url('tools.php?page=new-export-tool')) . '">Go Back</a>');
        }

        exit;
    }
}

// Display admin page
function new_export_admin_page()
{
    if (!current_user_can('export')) {
        wp_die(__('You do not have sufficient permissions to access this page.'));
    }

    $nonce = wp_create_nonce('new_export_download');
?>
    <!DOCTYPE html>
    <html>

    <head>
        <meta charset="UTF-8">
        <title>WordPress Export Tool</title>
        <style>
            .new-export-container {
                max-width: 800px;
                margin: 20px 0;
            }

            .new-export-container h1 {
                color: #1d2327;
                margin-top: 0;
            }

            .new-export-warning {
                background: #fcf3cf;
                border-left: 4px solid #f39c12;
                padding: 15px;
                margin: 20px 0;
            }

            .new-export-success {
                background: #d4edda;
                border-left: 4px solid #28a745;
                padding: 15px;
                margin: 20px 0;
            }

            .new-export-btn {
                display: inline-block;
                background: #2271b1;
                color: white;
                padding: 12px 24px;
                text-decoration: none;
                border-radius: 4px;
                margin: 10px 10px 10px 0;
                font-weight: 600;
                transition: background 0.2s;
            }

            .new-export-btn:hover {
                background: #135e96;
                color: white;
            }

            .new-export-info {
                background: #e7f3ff;
                padding: 15px;
                border-radius: 4px;
                margin: 20px 0;
            }

            .new-export-table {
                width: 100%;
                border-collapse: collapse;
                margin: 20px 0;
            }

            .new-export-table td {
                padding: 10px;
                border-bottom: 1px solid #ddd;
            }

            .new-export-table td:first-child {
                font-weight: 600;
                width: 200px;
            }
        </style>
    </head>

    <body>
        <div class="wrap new-export-container">
            <h1>🔧 WordPress Export Tool</h1>

            <div class="new-export-success">
                ✅ <strong>Connected!</strong> You are logged in as: <strong><?php echo esc_html(wp_get_current_user()->user_login); ?></strong>
            </div>

            <div class="new-export-info">
                <h3>📊 Site Information:</h3>
                <table class="new-export-table">
                    <tr>
                        <td>Site Name:</td>
                        <td><?php echo esc_html(get_bloginfo('name')); ?></td>
                    </tr>
                    <tr>
                        <td>Site URL:</td>
                        <td><?php echo esc_url(get_bloginfo('url')); ?></td>
                    </tr>
                    <tr>
                        <td>WordPress Version:</td>
                        <td><?php echo esc_html(get_bloginfo('version')); ?></td>
                    </tr>
                    <tr>
                        <td>Total Posts:</td>
                        <td><?php echo absint(wp_count_posts('post')->publish); ?></td>
                    </tr>
                    <tr>
                        <td>Total Pages:</td>
                        <td><?php echo absint(wp_count_posts('page')->publish); ?></td>
                    </tr>
                    <tr>
                        <td>Total Media:</td>
                        <td><?php echo absint(wp_count_posts('attachment')->inherit); ?></td>
                    </tr>
                </table>
            </div>

            <h2>📥 Choose Export Type:</h2>
            <p>Click a button below to download your WordPress content as XML file:</p>

            <a href="<?php echo esc_url(admin_url('tools.php?page=new-export-tool&action=download&type=all&_wpnonce=' . $nonce)); ?>" class="new-export-btn">⬇️ Export Everything</a>
            <a href="<?php echo esc_url(admin_url('tools.php?page=new-export-tool&action=download&type=posts&_wpnonce=' . $nonce)); ?>" class="new-export-btn">📝 Export Posts Only</a>
            <a href="<?php echo esc_url(admin_url('tools.php?page=new-export-tool&action=download&type=pages&_wpnonce=' . $nonce)); ?>" class="new-export-btn">📄 Export Pages Only</a>
            <a href="<?php echo esc_url(admin_url('tools.php?page=new-export-tool&action=download&type=media&_wpnonce=' . $nonce)); ?>" class="new-export-btn">🖼️ Export Media Only</a>

            <div class="new-export-warning">
                <strong>⚠️ Note:</strong> The export may take a few minutes for large sites. Please be patient and don't close this window.
            </div>

            <h2>🔍 Troubleshooting</h2>
            <p>If you're getting a 500 error, try these diagnostic tools:</p>
            <a href="<?php echo esc_url(admin_url('tools.php?page=new-export-tool&action=system-check&_wpnonce=' . $nonce)); ?>" class="new-export-btn" style="background: #6c757d;">🔧 Run System Check</a>
            <a href="<?php echo esc_url(admin_url('tools.php?page=new-export-tool&action=download&type=test&_wpnonce=' . $nonce)); ?>" class="new-export-btn" style="background: #17a2b8;">🧪 Test Export (1 post)</a>

            <div class="new-export-info" style="margin-top: 20px;">
                <h3>📋 Server Configuration:</h3>
                <table class="new-export-table">
                    <tr>
                        <td>PHP Version:</td>
                        <td><?php echo esc_html(phpversion()); ?></td>
                    </tr>
                    <tr>
                        <td>Memory Limit:</td>
                        <td><?php echo esc_html(ini_get('memory_limit')); ?></td>
                    </tr>
                    <tr>
                        <td>Max Execution Time:</td>
                        <td><?php echo esc_html(ini_get('max_execution_time')); ?> seconds</td>
                    </tr>
                    <tr>
                        <td>Current Memory Usage:</td>
                        <td><?php echo esc_html(round(memory_get_usage(true) / 1024 / 1024, 2)); ?> MB</td>
                    </tr>
                </table>
            </div>

            <?php
            // Check for common issues
            $issues = array();

            $memory_limit = ini_get('memory_limit');
            $memory_bytes = wp_convert_hr_to_bytes($memory_limit);
            if ($memory_bytes < 128 * 1024 * 1024) {
                $issues[] = "Memory limit ($memory_limit) is too low. Recommended: 256M or higher.";
            }

            $max_time = ini_get('max_execution_time');
            if ($max_time > 0 && $max_time < 120) {
                $issues[] = "Max execution time ({$max_time}s) is too low. Recommended: 300 seconds or higher.";
            }

            if (!file_exists(ABSPATH . 'wp-admin/includes/export.php')) {
                $issues[] = "WordPress export.php file is missing!";
            }

            if (!empty($issues)) : ?>
                <div class="new-export-warning">
                    <h3>⚠️ Potential Issues Detected:</h3>
                    <ul>
                        <?php foreach ($issues as $issue) : ?>
                            <li><?php echo esc_html($issue); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <p><strong>Solution:</strong> Contact your hosting provider to increase these limits, or add the following to your wp-config.php:</p>
                    <pre style="background: #fff; padding: 10px; margin: 10px 0;">
@ini_set('memory_limit', '512M');
@set_time_limit(300);
define('WP_MEMORY_LIMIT', '512M');
                </pre>
                </div>
            <?php endif; ?>

            <hr style="margin: 30px 0;">

            <p><a href="<?php echo esc_url(admin_url()); ?>">← Back to WordPress Admin</a></p>
        </div>
    </body>

    </html>
<?php
}

// Export function
function new_export_do_export($type)
{
    // Log export start
    error_log('New Export: Starting export of type: ' . $type);
    error_log('New Export: Memory usage before: ' . memory_get_usage(true) / 1024 / 1024 . ' MB');
    error_log('New Export: Memory limit: ' . ini_get('memory_limit'));
    error_log('New Export: Max execution time: ' . ini_get('max_execution_time'));

    // Increase limits - try multiple methods
    @set_time_limit(0); // Unlimited
    @ini_set('memory_limit', '1024M');
    @ini_set('max_execution_time', '0');

    // Disable any output compression that might cause issues
    if (function_exists('apache_setenv')) {
        @apache_setenv('no-gzip', '1');
    }
    @ini_set('zlib.output_compression', 'Off');

    // Load export functionality
    if (!file_exists(ABSPATH . 'wp-admin/includes/export.php')) {
        throw new Exception('WordPress export file not found. Your installation may be incomplete.');
    }

    require_once(ABSPATH . 'wp-admin/includes/export.php');

    // Verify export_wp function exists
    if (!function_exists('export_wp')) {
        throw new Exception('export_wp function not found. WordPress installation may be corrupted.');
    }

    // Set up export arguments
    $args = array();

    switch ($type) {
        case 'test':
            // Test export - just 1 recent post to verify export works
            $args['content'] = 'post';
            $args['status'] = 'publish';
            // Get the most recent post ID
            $recent_post = get_posts(array('numberposts' => 1, 'post_status' => 'publish'));
            if (!empty($recent_post)) {
                $args['post__in'] = array($recent_post[0]->ID);
            }
            $type_name = 'test';
            error_log('New Export: Running TEST export with limited data');
            break;
        case 'posts':
            $args['content'] = 'post';
            $type_name = 'posts';
            break;
        case 'pages':
            $args['content'] = 'page';
            $type_name = 'pages';
            break;
        case 'media':
            $args['content'] = 'attachment';
            $type_name = 'media';
            break;
        default:
            $args['content'] = 'all';
            $type_name = 'all';
    }

    // Generate filename
    $sitename = sanitize_key(get_bloginfo('name'));
    if (empty($sitename)) {
        $sitename = 'wordpress';
    }
    $filename = $sitename . '.' . $type_name . '.' . date('Y-m-d-His') . '.xml';

    // Clear ALL output buffers
    while (ob_get_level() > 0) {
        ob_end_clean();
    }

    // Check if headers already sent
    if (headers_sent($file, $line)) {
        throw new Exception("Headers already sent in $file on line $line. Cannot proceed with export.");
    }

    // Set headers for download
    header('Content-Description: File Transfer');
    header('Content-Disposition: attachment; filename=' . $filename);
    header('Content-Type: text/xml; charset=' . get_option('blog_charset', 'UTF-8'));
    header('Cache-Control: no-cache, must-revalidate');
    header('Pragma: no-cache');
    header('Expires: 0');

    error_log('New Export: Headers set, starting export_wp()');

    // Start export
    export_wp($args);

    error_log('New Export: Export completed successfully');
    error_log('New Export: Memory usage after: ' . memory_get_usage(true) / 1024 / 1024 . ' MB');
}

// Add system check page
add_action('admin_init', 'new_export_handle_system_check');

function new_export_handle_system_check()
{
    if (
        isset($_GET['page']) && $_GET['page'] === 'new-export-tool' &&
        isset($_GET['action']) && $_GET['action'] === 'system-check' &&
        current_user_can('export')
    ) {

        check_admin_referer('new_export_download');

        header('Content-Type: text/plain; charset=utf-8');

        echo "=== New Export System Check ===\n\n";
        echo "PHP Version: " . phpversion() . "\n";
        echo "WordPress Version: " . get_bloginfo('version') . "\n";
        echo "Memory Limit: " . ini_get('memory_limit') . "\n";
        echo "Max Execution Time: " . ini_get('max_execution_time') . "\n";
        echo "Upload Max Filesize: " . ini_get('upload_max_filesize') . "\n";
        echo "Post Max Size: " . ini_get('post_max_size') . "\n";
        echo "Current Memory Usage: " . round(memory_get_usage(true) / 1024 / 1024, 2) . " MB\n";
        echo "Peak Memory Usage: " . round(memory_get_peak_usage(true) / 1024 / 1024, 2) . " MB\n\n";

        echo "=== Database Info ===\n";
        global $wpdb;
        echo "Posts: " . $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->posts}") . "\n";
        echo "Published Posts: " . wp_count_posts('post')->publish . "\n";
        echo "Published Pages: " . wp_count_posts('page')->publish . "\n";
        echo "Attachments: " . wp_count_posts('attachment')->inherit . "\n";
        echo "Post Meta Entries: " . $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->postmeta}") . "\n\n";

        echo "=== Export File Check ===\n";
        $export_file = ABSPATH . 'wp-admin/includes/export.php';
        echo "Export file exists: " . (file_exists($export_file) ? 'Yes' : 'No') . "\n";
        if (file_exists($export_file)) {
            require_once($export_file);
            echo "export_wp function exists: " . (function_exists('export_wp') ? 'Yes' : 'No') . "\n";
        }

        echo "\n=== Error Log (last 20 lines) ===\n";
        $log_file = WP_CONTENT_DIR . '/debug.log';
        if (file_exists($log_file)) {
            $lines = file($log_file);
            $last_lines = array_slice($lines, -20);
            foreach ($last_lines as $line) {
                echo $line;
            }
        } else {
            echo "Debug log not found at: $log_file\n";
            echo "Enable WP_DEBUG_LOG in wp-config.php to see errors.\n";
        }

        exit;
    }
}
