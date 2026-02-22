<?php
// Define constants for book information
define('BOOK_TITLE', 'PHP and MySQL for Dynamic Web Sites');
define('AUTHOR', 'Larry Ullman');
define('PRICE', 29.99);

// Include the header
include('header.php');
?>

<h2>Book Information</h2>

<p><strong>Title:</strong> <?php echo BOOK_TITLE; ?></p>
<p><strong>Author:</strong> <?php echo AUTHOR; ?></p>
<p><strong>Price:</strong> $<?php echo PRICE; ?></p>

<?php
// Include footer
require('footer.php');
?>