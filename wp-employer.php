<?php
// Set Variables
$WPEMP_USERNAME = 'wp_employer_username';
$WPEMP_PASSWORD = 'wp_employer_password';
$WPEMP_TOKEN = 'wp_employer_token_value';
$WPEMP_PAGE_NAME = 'wp-employer.php';

/**
 * Login & Authentication for WP-employer
 */

// Handle Logout
if (isset($_GET['logout'])) {
    setcookie('wp_employer_token', '', time() - 3600, "/");
    global $WPEMP_PAGE_NAME;
    header('Location: /' . $WPEMP_PAGE_NAME);
    die();
}

// Check if exist token cookies of WP-employer
function check_token_cookies() {
    global $WPEMP_TOKEN;
    if (isset($_COOKIE['wp_employer_token']) && $_COOKIE['wp_employer_token'] === $WPEMP_TOKEN) {
        return $_COOKIE['wp_employer_token'];
    }
    return null;
}

// Display message to alert user to delete wp-employer.php if not used for security reason
function alert_message_wp_employer_files(){
    global $WPEMP_PAGE_NAME;
    echo '<div class="mb-4 p-4 bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700">';
    echo '<p class="font-bold">Security Alert</p>';
    echo '<p>Please delete the '.$WPEMP_PAGE_NAME.' file from your server if you are not using it to prevent unauthorized access to your website.</p>';
    echo '</div>';
}

// Display message to alert user if not change default username and password in wp-employer.php for security reason
function alert_message_default_credentials(){
    global $WPEMP_USERNAME, $WPEMP_PASSWORD;
    if ($WPEMP_USERNAME === 'wp_employer_username' || $WPEMP_PASSWORD === 'wp_employer_password') {
        echo '<div class="mb-4 p-4 bg-red-100 border-l-4 border-red-500 text-red-700">';
        echo '<p class="font-bold">Security Alert</p>';
        echo '<p>Please change the default username and password in wp-employer.php to prevent unauthorized access to your website.</p>';
        echo '</div>';
    }
}

// Display Form Login
function display_login_form($message = '') {
    echo '<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">';
    echo '<form method="post" action="" class="max-w-sm mx-auto mt-10 p-6 bg-white rounded shadow-md">';

    alert_message_wp_employer_files();
    alert_message_default_credentials();

    echo '<h2 class="text-2xl font-bold mb-6 text-center">WP Employer Login</h2>';
    if ($message) {
        echo '<p class="text-red-500 mb-4 text-center">' . htmlspecialchars($message) . '</p>';
    }
    echo '<label for="username">Username:</label>';
    echo '<input type="text" id="username" name="username" required class="w-full px-3 py-2 mb-4 border rounded">';
    echo '<br>';
    echo '<label for="password">Password:</label>';
    echo '<input type="password" id="password" name="password" required class="w-full px-3 py-2 mb-4 border rounded">';
    echo '<br>';
    echo '<input type="submit" value="Login" class="w-full bg-blue-500 text-white py-2 px-4 rounded hover:bg-blue-600">';
    echo '</form>';
}

// Handle Login
function handle_login() {
    global $WPEMP_USERNAME, $WPEMP_PASSWORD;
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = $_POST['username'];
        $password = $_POST['password'];
        if ($username === $WPEMP_USERNAME && $password === $WPEMP_PASSWORD) {
            // Set token cookie
            global $WPEMP_TOKEN;
            setcookie('wp_employer_token', $WPEMP_TOKEN, time() + (86400 * 30), "/");
            global $WPEMP_PAGE_NAME;
            header('Location: /' . $WPEMP_PAGE_NAME);
            die();
        } else {
            return 'Invalid username or password.';
        }
    }
}

/**
 * Basic Menu for WP-employer
 */
function display_menu() {
    echo '<nav class="bg-gray-800 p-4">';
    echo '<ul class="flex space-x-4">';
    global $WPEMP_PAGE_NAME;
    
    // Dashboard
    echo '<li><a href="/' . $WPEMP_PAGE_NAME . '" class="text-white hover:text-gray-300 block py-2">Dashboard</a></li>';

    // Database with Submenu
    echo '<li class="relative group">';
    echo '<a href="#" class="text-white hover:text-gray-300 block py-2">Database</a>';
    echo '<ul class="absolute left-0 mt-2 w-48 bg-gray-800 rounded shadow-lg opacity-0 group-hover:opacity-100 transition-opacity">';
    echo '<li><a href="/' . $WPEMP_PAGE_NAME . '?page=export_db_view" class="block px-4 py-2 text-white hover:bg-gray-700">Export DB</a></li>';
    echo '<li><a href="/' . $WPEMP_PAGE_NAME . '?page=delete_export_db" class="block px-4 py-2 text-white hover:bg-gray-700">Delete Export DB</a></li>';
    echo '</ul>';
    echo '</li>';

    // Files with Submenu
    echo '<li class="relative group">';
    echo '<a href="#" class="text-white hover:text-gray-300 block py-2">Files</a>';
    echo '<ul class="absolute left-0 mt-2 w-48 bg-gray-800 rounded shadow-lg opacity-0 group-hover:opacity-100 transition-opacity">';
    echo '<li><a href="/' . $WPEMP_PAGE_NAME . '?page=export_files_view" class="block px-4 py-2 text-white hover:bg-gray-700">Export Files</a></li>';
    echo '<li><a href="/' . $WPEMP_PAGE_NAME . '?page=delete_export_files" class="block px-4 py-2 text-white hover:bg-gray-700">Delete Export Files</a></li>';
    echo '</ul>';
    echo '</li>';

     // Tools with Submenu
    echo '<li class="relative group">';
    echo '<a href="#" class="text-white hover:text-gray-300 block py-2">Tools</a>';
    echo '<ul class="absolute left-0 mt-2 w-48 bg-gray-800 rounded shadow-lg opacity-0 group-hover:opacity-100 transition-opacity">';
    echo '<li><a href="/' . $WPEMP_PAGE_NAME . '?page=generate_new_admin" class="block px-4 py-2 text-white hover:bg-gray-700">Generate New Admin</a></li>';
    echo '<li><a href="/' . $WPEMP_PAGE_NAME . '?page=scan_bigger_content" class="block px-4 py-2 text-white hover:bg-gray-700">Scan Bigger Content</a></li>';
    echo '</ul>';
    echo '</li>';

    echo '<li><a href="/' . $WPEMP_PAGE_NAME . '?logout=true" class="block px-4 py-2 text-white bg-red-800 hover:bg-gray-700 rounded">Logout</a></li>';
    echo '</ul>';
    echo '</nav>';
}

/**
 * Export DB
 */
function export_db_view() {
    global $WPEMP_PAGE_NAME;

    // Check if exist wp-config.php file
    if (!file_exists('wp-config.php')) {
        echo '<div class="p-6"><h2 class="text-2xl font-bold">Export DB</h2><p class="text-red-500">Error: wp-config.php file not found.</p></div>';
        return;
    }

    require 'wp-config.php';
    
    // Expose database info without password for user information
    echo '<div class="p-6"><h2 class="text-2xl font-bold">Export DB</h2>';
    echo '<p><strong>Database Host:</strong> ' . DB_HOST . '</p>';
    echo '<p><strong>Database Name:</strong> ' . DB_NAME . '</p>';
    echo '<p><strong>Database User:</strong> ' . DB_USER . '</p>';
    echo '<p><strong>Database Password:</strong> ********</p>';
    echo '</div>';

    // Generate dump.sql file
    $dump_file = 'dump.sql';

    // Connection to DB
    $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
    if (!$conn) {
        die("Connection Failed: " . mysqli_connect_error());
    }
    // Set charset to utf8mb4
    mysqli_set_charset($conn, "utf8mb4");

    // Open dump.sql file for writing
    $fp = fopen($dump_file, 'w');
    if (!$fp) {
        die("Unable to create dump file. Check file permissions.");
    }

    // Get all tables
    $tables = [];
    $result = mysqli_query($conn, "SHOW TABLES");
    while ($row = mysqli_fetch_row($result)) {
        $tables[] = $row[0];
    }

    // Loop through tables and write SQL dump
    foreach ($tables as $table) {
        
        // Writing DROP TABLE and CREATE TABLE
        fwrite($fp, "\n\nDROP TABLE IF EXISTS `$table`;\n");
        $res_create = mysqli_query($conn, "SHOW CREATE TABLE `$table`");
        $row_create = mysqli_fetch_assoc($res_create);
        fwrite($fp, $row_create['Create Table'] . ";\n\n");

        // Recover data and write INSERT INTO statements
        $res_data = mysqli_query($conn, "SELECT * FROM `$table` ");
        
        while ($row = mysqli_fetch_assoc($res_data)) {
            $keys = array_keys($row);
            $values = [];
            
            foreach ($row as $val) {
                if (is_null($val)) {
                    $values[] = "NULL";
                } else {
                    // Manual escaping of data for security
                    $escaped = mysqli_real_escape_string($conn, $val);
                    $values[] = "'$escaped'";
                }
            }
            
            $sql = "INSERT INTO `$table` (`" . implode("`, `", $keys) . "`) VALUES (" . implode(", ", $values) . ");\n";
            fwrite($fp, $sql);
        }
    }

    // Close resources
    fclose($fp);
    mysqli_close($conn);

    // Check file size of dump.sql to confirm export success
    if ( file_exists($dump_file) && filesize($dump_file) > 0) {
        echo '<div class="p-6"><h2 class="text-2xl font-bold">Export DB</h2><p class="text-green-500">Database export successful. <a href="' . $dump_file . '" class="text-blue-500 hover:text-blue-700">Download dump.sql</a></p></div>';
        // Alert to delete dump.sql file after download
        echo '<div class="p-6"><p class="text-red-500">Please delete the dump.sql file after downloading to prevent unauthorized access. <a href="'.$WPEMP_PAGE_NAME.'?page=delete_export_db" class="text-blue-500 hover:text-blue-700">Delete dump.sql</a></p></div>';
    } else {
        echo '<div class="p-6"><h2 class="text-2xl font-bold">Export DB</h2><p class="text-red-500">Error exporting database. Please check your database credentials and permissions.</p></div>';
    }
}

/**
 * Export all files in the WordPress root directory (excluding wp-employer.php and dump.sql)
 */
function export_files_view() {
    global $WPEMP_PAGE_NAME;
    echo '<div class="p-6"><h2 class="text-2xl font-bold">Export Files</h2><p>File export functionality will be implemented here.</p></div>';

    // Form to choose files to skip as a checbox list (for security reason, the default files to skip are wp-employer.php and dump.sql)
    echo '<div class="p-6"><h2 class="text-2xl font-bold">Export Files</h2>';
    echo '<form method="post" action="/'.$WPEMP_PAGE_NAME.'?page=export_files_action">';
    echo '<p>Select files to exclude from export:</p>';
    echo '<label><input type="checkbox" name="exclude_files[]" value="wp-employer.php" checked disabled> wp-employer.php (cannot be exported for security reason)</label><br>';
    echo '<label><input type="checkbox" name="exclude_files[]" value="dump.sql" checked disabled> dump.sql (cannot be exported for security reason)</label><br>';
    echo '<label><input type="checkbox" name="exclude_files[]" value="wp-content/cache" checked disabled> wp-content/cache/ (cannot be exported for security reason)</label><br>';
    echo '<label><input type="checkbox" name="exclude_files[]" value="wp-content/debug.log" checked disabled> wp-content/debug.log (cannot be exported for security reason)</label><br>';
    echo '<label><input type="checkbox" name="exclude_files[]" value="wp-config.php"> wp-config.php</label><br>';
    echo '<label><input type="checkbox" name="exclude_files[]" value="wp-includes"> wp-includes/ (entire folder)</label><br>';
    echo '<label><input type="checkbox" name="exclude_files[]" value="wp-content/backups-dup-lite"> wp-content/backups-dup-lite/ (Backup from Duplicator)</label><br>';
    echo '<input type="submit" value="Export Files" class="mt-4 bg-blue-500 text-white py-2 px-4 rounded hover:bg-blue-600">';
    echo '</form>';
}

/** 
 * Export file action (handle the form submission from export_files_view)
 */
function export_files_action() {
    global $WPEMP_PAGE_NAME;
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $exclude_files = isset($_POST['exclude_files']) ? $_POST['exclude_files'] : [];
        // Add default excluded files to the list
        $default_excludes = ['wp-employer.php', 'dump.sql', 'wp-content/cache', 'wp-content/debug.log'];
        $exclude_files = array_merge($exclude_files, $default_excludes);
        
        // Create a zip file of the WordPress root directory excluding the selected files
        $zip = new ZipArchive();
        $zip_file = 'wordpress_files.zip';
        if ($zip->open($zip_file, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
            $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator('.'), RecursiveIteratorIterator::LEAVES_ONLY);
            foreach ($files as $name => $file) {
                if (!$file->isDir()) {
                    $file_path = $file->getRealPath();
                    $relative_path = substr($file_path, strlen(getcwd()) + 1);
                    // Check if the file is in the exclude list
                    $exclude = false;
                    foreach ($exclude_files as $exclude_item) {
                        if (strpos($relative_path, $exclude_item) === 0) {
                            $exclude = true;
                            break;
                        }
                    }
                    if (!$exclude) {
                        $zip->addFile($file_path, $relative_path);
                    }
                }
            }
            $zip->close();
            echo '<div class="p-6"><h2 class="text-2xl font-bold">Export Files</h2><p class="text-green-500">Files exported successfully. <a href="' . $zip_file . '" class="text-blue-500 hover:text-blue-700">Download wordpress_files.zip</a></p></div>';
            // Alert to delete wordpress_files.zip file after download
            echo '<div class="p-6"><p class="text-red-500">Please delete the wordpress_files.zip file after downloading to prevent unauthorized access. <a href="'.$WPEMP_PAGE_NAME.'?page=delete_export_files" class="text-blue-500 hover:text-blue-700">Delete wordpress_files.zip</a></p></div>';
        } else {
            echo '<div class="p-6"><h2 class="text-2xl font-bold">Export Files</h2><p class="text-red-500">Error creating zip file. Please check file permissions.</p></div>';
        }
    } else {
        echo '<div class="p-6"><h2 class="text-2xl font-bold">Export Files</h2><p>Invalid request method.</p></div>';
    }
}

/**
 * Generate New Wordpress Admin with username and password of wp_employer.php (for security reason, the username and password will be same as wp_employer.php)
 */
function generate_new_admin() {
    global $WPEMP_USERNAME, $WPEMP_PASSWORD;
    global $WPEMP_PAGE_NAME;

    // Check if exist wp-config.php file
    if (!file_exists('wp-config.php')) {
        echo '<div class="p-6"><h2 class="text-2xl font-bold">Export DB</h2><p class="text-red-500">Error: wp-config.php file not found.</p></div>';
        return;
    }

    require 'wp-config.php';

    // Connection to DB
    $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
    if (!$conn) {
        die("Connection Failed: " . mysqli_connect_error());
    }

    // Check if user already exists
    $username_escaped = mysqli_real_escape_string($conn, $WPEMP_USERNAME);
    $result = mysqli_query($conn, "SELECT ID FROM wp_users WHERE user_login = '$username_escaped'");
    if (mysqli_num_rows($result) > 0) {
        echo '<div class="p-6"><h2 class="text-2xl font-bold">Generate New Admin</h2><p class="text-red-500">Error: Username already exists. Please change the username in wp-employer.php to generate a new admin.</p></div>';
        mysqli_close($conn);
        return;
    }

    // Hash password using WordPress's hashing mechanism
    require_once 'wp-includes/class-phpass.php';
    $md5_password = md5($WPEMP_PASSWORD);
    // Insert new admin user into wp_users table
    $email = $WPEMP_USERNAME . '@example.com'; // Dummy email
    $sql = "INSERT INTO wp_users (user_login, user_pass, user_email, user_registered, user_status, display_name) VALUES ('$username_escaped', '$md5_password', '$email', NOW(), 0, '$username_escaped')";
    if (mysqli_query($conn, $sql)) {
        $new_user_id = mysqli_insert_id($conn);
        // Assign administrator role to the new user
        $sql_role = "INSERT INTO wp_usermeta (user_id, meta_key, meta_value) VALUES ($new_user_id, 'wp_capabilities', 'a:1:{s:13:\"administrator\";b:1;}')";
        mysqli_query($conn, $sql_role);
        $sql_role2 = "INSERT INTO wp_usermeta (user_id, meta_key, meta_value) VALUES ($new_user_id, 'wp_user_level', '10')";
        mysqli_query($conn, $sql_role2);
        echo '<div class="p-6"><h2 class="text-2xl font-bold">Generate New Admin</h2><p class="text-green-500">New admin user created successfully. Username: ' . htmlspecialchars($WPEMP_USERNAME) . ' | Password: ' . htmlspecialchars($WPEMP_PASSWORD) . '</p></div>';
    } else {
        echo '<div class="p-6"><h2 class="text-2xl font-bold">Generate New Admin</h2><p class="text-red-500">Error creating new admin user: ' . mysqli_error($conn) . '</p></div>';
    }
    mysqli_close($conn);
}

// Function bytes format for human readable file size
function _fs($bytes, $precision = 2) {
    $units = ['B', 'KB', 'MB', 'GB', 'TB'];
    $factor = floor((strlen($bytes) - 1) / 3);
    return sprintf("%.{$precision}f", $bytes / pow(1024, $factor)) . ' ' . $units[$factor];
}

// Function Compress Images
function compress_image($file_path) {
    $image_info = getimagesize($file_path);
    $mime_type = $image_info['mime'];

    if ($mime_type === 'image/jpeg') {
        $image = imagecreatefromjpeg($file_path);
        imagejpeg($image, $file_path, 60); // Adjust quality as needed
        imagedestroy($image);
    } elseif ($mime_type === 'image/png') {
        $image = imagecreatefrompng($file_path);
        imagepng($image, $file_path, 9); // Adjust compression level as needed
        imagedestroy($image);
    }
}

// Scan Bigger Content
function scan_bigger_content() {
    echo '<div class="p-6"><h2 class="text-2xl font-bold">Scan Bigger Content</h2><p>Discover files bigger than a specified size.</p></div>';

    // Scan WP Content
    $directory = __DIR__.'/wp-content';
    $wp_content_files = scandir($directory);

    echo '<ul class="p-6">';
    // Check debug.log file
    if ( file_exists($directory . '/debug.log') ) {
        $debug_log_size = filesize($directory . '/debug.log');
        if ($debug_log_size > 1000) {
            echo '<li><p class="text-red-500">debug.log - size ' . _fs($debug_log_size) . '</p></li>';
        }
    }

    // loop through wp-content/uploads files and folders
    $directory_uploads = __DIR__.'/wp-content/uploads';
    $wp_content_files = scandir($directory_uploads);
    foreach ($wp_content_files as $file) {
        if ($file === '.' || $file === '..') {
            continue;
        }
        $file_path = $directory_uploads . '/' . $file;
        if (is_file($file_path)) {
            $file_size = filesize($file_path);
            if ($file_size > 5000000) { // bigger than 5MB
                echo '<li><p class="text-red-500">' . $file . ' - size ' . _fs($file_size) . '</p></li>';
            }
        } elseif (is_dir($file_path)) {
            // If it's a directory, scan the files inside it
            $sub_files = scandir($file_path);
            foreach ($sub_files as $sub_file) {
                if ($sub_file === '.' || $sub_file === '..' || !is_numeric(str_replace('-', '', $sub_file))) {
                    continue;
                }
                $sub_file_path = $file_path . '/' . $sub_file;
                echo '<li><p class="text-black opacity-50">Check ' . $file_path . ' (Folder)</p></li>';
                if (is_file($sub_file_path)) {
                    $sub_file_size = filesize($sub_file_path);
                    if ($sub_file_size > 5000000) { // bigger than 5MB
                        echo '<li><p class="text-red-500">' . $sub_file . ' - size ' . _fs($sub_file_size) . '</p></li>';
                    }
                } elseif (is_dir($sub_file_path)) {
                    // If it's a directory, scan the files inside it
                    $sub_sub_file_path = scandir($sub_file_path);
                    foreach ($sub_sub_file_path as $sub_sub_file) {
                        $scaled_exist = false;
                        $delete_button = '';
                        if ($sub_sub_file === '.' || $sub_sub_file === '..') {
                            continue;
                        }
                        $final_file_path = $sub_file_path . '/' . $sub_sub_file;
                        // echo '<li><p class="text-black opacity-50">Check ' . $final_file_path . ' (Folder)</p></li>';
                        if (is_file($final_file_path)) {
                            $final_file_size = filesize($final_file_path);
                            $file_url = str_replace(__DIR__, '', $final_file_path);
                            // get width and height of image file to check if it's bigger than 2000px for width or height
                            list($width, $height) = getimagesize($final_file_path);
                            if ($final_file_size > 1000000) { // bigger than 5MB
                                // Check if is extension of image file (jpg, jpeg, png) to add compress action link
                                $file_extension = pathinfo($final_file_path, PATHINFO_EXTENSION);
                                // Check if has "-scaled" file in the same folder to avoid duplicate compress action link for the same image file (because WordPress will create a "-scaled" file if the original image is bigger than 2560px for width or height)
                                $scaled_file_path = str_replace('.' . $file_extension, '-scaled.' . $file_extension, $final_file_path);
                                if (file_exists($scaled_file_path)) {
                                    $scaled_exist = true;
                                    $delete_button = '|<a target="_blank" href="?page=delete_not_scaled_image_action&file=' . urlencode($final_file_path) . '" class="inline-flex text-black underline">Delete Not Scaled</a>';
                                }

                                if (in_array(strtolower($file_extension), ['jpg', 'jpeg', 'png'])) {
                                    echo '<li><p class="text-red-500">' . $sub_sub_file . ' - size ' . _fs($final_file_size) . ' - '.$width.'x'.$height.' <span class="font-mono text-black text-sm">[<a target="_blank" href="?page=compress_image_action&file=' . urlencode($final_file_path) . '" class="inline-flex text-blue-500 underline">Compress</a>|<a target="_blank" href="' . $file_url . '" class="inline-flex text-blue-500 underline">View</a>' . $delete_button . ']</span></p></li>';
                                } else {
                                    echo '<li><p class="text-red-500">' . $sub_sub_file . ' - size ' . _fs($final_file_size) . ' - '.$width.'x'.$height.' <span class="font-mono text-black text-sm">[<a target="_blank" href="' . $file_url . '" class="inline-flex text-blue-500 underline">View</a>' . $delete_button . ']</span></p></li>';}
                            }
                        }
                    }
                }
            }
        }
    }

    echo '</ul>';
    
    $not_scaled_images = get_not_scaled_images();
    if (count($not_scaled_images) > 0) {

        // If exists scaled files create a button to delete all not scaled files
        echo '<div class="p-6 bg-yellow-100 border border-yellow-500 m-6">There are some files that have a "-scaled" version which means the original file is not scaled by WordPress and can be compressed to save space. Please review the list above and click the "Delete Not Scaled" link to delete the original file if you don\'t need it anymore. <br> Or you can click the button below to delete all not scaled files at once. <br> <br>';

        // Display list of files that have a "-scaled" version to inform user about which files will be deleted if click the button to delete all not scaled files
        echo '<ul class="mb-4">';
        foreach ($not_scaled_images as $not_scaled_image) {
            $file_url = str_replace(__DIR__, '', $not_scaled_image);
            $scaled_url = str_replace('.' . pathinfo($not_scaled_image, PATHINFO_EXTENSION), '-scaled.' . pathinfo($not_scaled_image, PATHINFO_EXTENSION), $file_url);
            echo '<li><p class="text-red-500">' . basename($not_scaled_image) . ' <span class="font-mono text-black text-sm">[<a target="_blank" href="' . $file_url . '" class="inline-flex text-blue-500 underline">View</a>|<a target="_blank" href="' . $scaled_url . '" class="inline-flex text-blue-500 underline">View Scaled</a>]</span></p></li>';
        }
        echo '</ul>';
        
        // Javascript Function to confirm before delete all not scaled files
        echo '<script>function confirmDeleteAll() {
            if (confirm("Are you sure you want to delete all not scaled images? This action cannot be undone.")) {
                window.location.href = "?page=delete_not_scaled_image_action&file=all";
            }
        }</script>';
        
        // Button to delete all not scaled files
        echo '<a href="javascript:void(0);" onclick="confirmDeleteAll();" class="bg-red-500 text-white py-2 px-4 rounded hover:bg-red-600">Delete All Not Scaled Images</a></p></div>';

    }
}

// Get Not Scalend Images to return array of file path
function get_not_scaled_images() {
    $not_scaled_images = [];
    $directory_uploads = __DIR__.'/wp-content/uploads';
    $wp_content_files = scandir($directory_uploads);
    foreach ($wp_content_files as $file) {
        if ($file === '.' || $file === '..') {
            continue;
        }
        $file_path = $directory_uploads . '/' . $file;
        if (is_dir($file_path)) {
            // If it's a directory, scan the files inside it
            $sub_files = scandir($file_path);
            foreach ($sub_files as $sub_file) {
                if ($sub_file === '.' || $sub_file === '..' || !is_numeric(str_replace('-', '', $sub_file))) {
                    continue;
                }
                $sub_file_path = $file_path . '/' . $sub_file;
                if (is_dir($sub_file_path)) {
                    // If it's a directory, scan the files inside it
                    $sub_sub_file_path = scandir($sub_file_path);
                    foreach ($sub_sub_file_path as $sub_sub_file) {
                        if ($sub_sub_file === '.' || $sub_sub_file === '..') {
                            continue;
                        }
                        $final_file_path = $sub_file_path . '/' . $sub_sub_file;
                        // Check if has "-scaled" file in the same folder to avoid add the scaled image to the not scaled list
                        $scaled_file_path = str_replace('.' . pathinfo($final_file_path, PATHINFO_EXTENSION), '-scaled.' . pathinfo($final_file_path, PATHINFO_EXTENSION), $final_file_path);
                        if (file_exists($final_file_path) && file_exists($scaled_file_path)) {
                            $not_scaled_images[] = $final_file_path;
                        }
                    }
                }
            }
        }
    }
    return $not_scaled_images;
}

// Main Logic
if (!check_token_cookies()) {
    $login_output = handle_login();
    if ($login_output !== true) {
        display_login_form($login_output);
    }
} else {
    echo '<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">';
    display_menu();
    if (isset($_GET['page'])) {
        $page = $_GET['page'];
        if ($page === 'export_db_view') {
            export_db_view();
        } elseif ($page === 'delete_export_db') {
            if (file_exists('dump.sql')) {
                unlink('dump.sql');
                echo '<div class="p-6"><h2 class="text-2xl font-bold">Delete Export DB</h2><p class="text-green-500">dump.sql file deleted successfully.</p></div>';
            } else {
                echo '<div class="p-6"><h2 class="text-2xl font-bold">Delete Export DB</h2><p class="text-red-500">Error: dump.sql file not found.</p></div>';
            }
        } elseif ($page === 'export_files_view') {
            export_files_view();
        } elseif ($page === 'export_files_action') {
            export_files_action();
        } elseif ($page === 'delete_export_files') {
            if (file_exists('wordpress_files.zip')) {
                unlink('wordpress_files.zip');
                echo '<div class="p-6"><h2 class="text-2xl font-bold">Delete Export Files</h2><p class="text-green-500">wordpress_files.zip file deleted successfully.</p></div>';
            } else {
                echo '<div class="p-6"><h2 class="text-2xl font-bold">Delete Export Files</h2><p class="text-red-500">Error: wordpress_files.zip file not found.</p></div>';
            }
        } elseif ($page === 'generate_new_admin') {
            generate_new_admin();
        } elseif ($page === 'scan_bigger_content') {
            scan_bigger_content();
        } elseif ($page === 'compress_image_action') {
            if (isset($_GET['file'])) {
                $file_to_compress = $_GET['file'];
                if (file_exists($file_to_compress)) {
                    compress_image($file_to_compress);
                    echo '<div class="p-6"><h2 class="text-2xl font-bold">Compress Image</h2><p class="text-green-500">Image compressed successfully.</p></div>';
                } else {
                    echo '<div class="p-6"><h2 class="text-2xl font-bold">Compress Image</h2><p class="text-red-500">Error: File not found.</p></div>';
                }
            } else {
                echo '<div class="p-6"><h2 class="text-2xl font-bold">Compress Image</h2><p class="text-red-500">Error: No file specified.</p></div>';
            }
        } elseif ($page === 'delete_not_scaled_image_action') {
            if (isset($_GET['file'])) {
                $file_to_delete = $_GET['file'];
                if (file_exists($file_to_delete)) {
                    unlink($file_to_delete);
                    echo '<div class="p-6"><h2 class="text-2xl font-bold">Delete Not Scaled Image</h2><p class="text-green-500">Not scaled image deleted successfully.</p></div>';
                } elseif ($file_to_delete === 'all') {
                    // Get all not scaled images and delete them
                    $not_scaled_images = get_not_scaled_images();
                    foreach ($not_scaled_images as $not_scaled_image) {
                        if (file_exists($not_scaled_image)) {
                            unlink($not_scaled_image);
                        }
                    }
                    echo '<div class="p-6"><h2 class="text-2xl font-bold">Delete Not Scaled Image</h2><p class="text-green-500">All not scaled images deleted successfully.</p></div>';
                } else {
                    echo '<div class="p-6"><h2 class="text-2xl font-bold">Delete Not Scaled Image</h2><p class="text-red-500">Error: File not found.</p></div>';
                }
            } else {
                echo '<div class="p-6"><h2 class="text-2xl font-bold">Delete Not Scaled Image</h2><p class="text-red-500">Error: No file specified.</p></div>';
            }
        } else {
            echo '<div class="p-6"><h2 class="text-2xl font-bold">Unknown Page</h2><p>The requested page does not exist.</p></div>';
        }
    } else {
        echo '<div class="p-6"><h2 class="text-2xl font-bold">Welcome to WP Employer</h2><p>Please select an option from the menu.</p></div>';
        echo '<div class="p-6">';
            alert_message_wp_employer_files();
            alert_message_default_credentials();
        echo '</div>';
    }
}