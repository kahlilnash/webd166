<?php
// Chapter 13: Store all favorite quote rows in a two-dimensional array.
define('TITLE', 'View Favorites');
include 'templates/header.html';
require 'includes/db_connect.php';
$query = 'SELECT quote, source FROM quotes WHERE favorite = 1 ORDER BY date_entered DESC, id DESC';
$result = mysqli_query($dbc, $query);
$results = [];
// Used while and mysqli_fetch_assoc() to fill the 2-dimensional $results array.
while ($row = mysqli_fetch_assoc($result)) {
    $results[] = $row;
}
mysqli_close($dbc);
?>
<h2>Favorite Quotations</h2>
<?php if (count($results) > 0): ?>
<table>
    <thead><tr><th scope="col">Quotation</th><th scope="col">Source</th></tr></thead>
    <tbody>
    <?php foreach ($results as $row) : ?>
        <tr>
            <td><?= escape_html($row['quote']) ?></td>
            <td><?= escape_html($row['source']) ?></td>
        </tr>
    <?php endforeach;?>
    </tbody>
</table>
<?php else: ?>
<p>No favorites have been selected yet.</p>
<?php endif; ?>
<?php include 'templates/footer.html'; ?>
