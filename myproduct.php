<?php
$conn = new mysqli("localhost","root","","inventorymanagement");
$result = $conn->query("SELECT * FROM myproduct");
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Product</title>
    <style>
        body { font-family: Arial; }
        table {
            width: 80%;
            margin: 30px auto;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: center;
        }
        th {
            background: #1abc9c;
            color: white;
        }
    </style>
</head>
<body>

<h2 style="text-align:center;">My Product List</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Product Name</th>
        <th>Price</th>
        <th>Quantity</th>
        <th>Action</th>
    </tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['product_name']; ?></td>
    <td><?php echo $row['price']; ?></td>
    <td><?php echo $row['quantity']; ?></td>
    <td>
        <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> |
        <a href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this product?')">Delete</a>
    </td>
</tr>
<?php } ?>

</table>

</body>
</html>