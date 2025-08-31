<?php 
require_once 'connect_bdd.php';
require_once 'pagination.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>

<body>

  <h2>Titre exemple</h2>

  <table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Price</th>
    </tr>
    <?php foreach ($products as $product) { ?>
      <tr>
        <td><?php echo htmlspecialchars($product['id']); ?></td>
        <td><?php echo htmlspecialchars($product['name']); ?></td>
        <td><?php echo htmlspecialchars(number_format($product['price'], 2)); ?></td>
      </tr>
      <?php } ?>

      <div class="pagination">
        <?php if ($page > 1) { ?>
            <a href="?page=<?php echo $page - 1; ?>"> &laquo; Prev</a>
       <?php } ?>

          <?php for ($i = 1; $i <= $total_pages; $i++) {?>
              <a href="?page=<?php echo $i; ?>"> <?php echo $i; ?> </a>
            <?php } ?>

          <?php if ($page < $total_pages) { ?>
            <a href="?page=<?php echo $page + 1; ?>"> Next &raquo;</a>
       <?php } ?>
      </div>
  </table>

</body>

</html>