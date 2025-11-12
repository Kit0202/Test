<?php include 'inc/header.php'; ?>

<?php
// This will act like @yield('content')
if (isset($content)) {
    include $content;
} else {
    echo "<h2>Page not found.</h2>";
}
?>

<?php include 'inc/footer.php'; ?>
