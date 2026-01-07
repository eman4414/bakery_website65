<?php
include 'config.php';

$uploadDir = "images/";

// Add new item
if(isset($_POST['add'])){
    $name = $_POST['name'];
    $desc = $_POST['description'];

    // Handle file upload
    $image = $_FILES['image']['name'];
    $tmpName = $_FILES['image']['tmp_name'];
    if($image != ""){
        move_uploaded_file($tmpName, $uploadDir . $image);
    }

    mysqli_query($conn, "INSERT INTO items (name, description, image) VALUES ('$name','$desc','$image')");
}

// Edit item
if(isset($_POST['edit'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $desc = $_POST['description'];

    $image = $_FILES['image']['name'];
    $tmpName = $_FILES['image']['tmp_name'];

    if($image != ""){
        move_uploaded_file($tmpName, $uploadDir . $image);
        mysqli_query($conn, "UPDATE items SET name='$name', description='$desc', image='$image' WHERE id=$id");
    } else {
        mysqli_query($conn, "UPDATE items SET name='$name', description='$desc' WHERE id=$id");
    }
}

// Delete item
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM items WHERE id=$id");
}

// Fetch items
$items = mysqli_query($conn, "SELECT * FROM items ORDER BY id DESC");

// Edit form
$editItem = null;
if(isset($_GET['edit'])){
    $id = $_GET['edit'];
    $editItem = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM items WHERE id=$id"));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Panel - Sweet Bakery</title>
<style>
    body { font-family: Arial; background:#fff7f0; margin:0; padding:0;}
    .container { width:90%; max-width:1100px; margin:20px auto;}
    h2 { color:#6f4e37; margin-bottom:15px;}
    form { background:#fff; padding:20px; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.1); margin-bottom:30px;}
    input[type=text], textarea, input[type=file] {
        width:100%; padding:10px; margin:8px 0; border-radius:6px; border:1px solid #ccc; font-size:14px;
    }
    input[type=submit] { padding:10px 25px; background:#d2691e; color:white; border:none; border-radius:8px; font-size:16px; cursor:pointer;}
    input[type=submit]:hover { background:#b35415; }
    table { width:100%; border-collapse: collapse; background:#fff; border-radius:12px; overflow:hidden; box-shadow:0 4px 12px rgba(0,0,0,0.1);}
    table th, table td { padding:12px 15px; border-bottom:1px solid #ddd; text-align:left; font-size:14px; color:#333;}
    table th { background:#d2691e; color:#fff; font-weight:bold;}
    table tr:hover { background:#ffe5d9;}
    a { text-decoration:none; color:#d2691e; font-weight:bold; margin-right:10px; transition:0.3s;}
    a:hover { color:#b35415;}
</style>
</head>
<body>

<div class="container">
<h2><?php echo $editItem ? "Edit Item" : "Add New Item"; ?></h2>
<form method="POST" enctype="multipart/form-data">
    <?php if($editItem){ ?>
        <input type="hidden" name="id" value="<?php echo $editItem['id']; ?>">
    <?php } ?>
    <input type="text" name="name" placeholder="Item Name" value="<?php echo $editItem['name'] ?? ''; ?>" required>
    <textarea name="description" placeholder="Description" required><?php echo $editItem['description'] ?? ''; ?></textarea>
    <input type="file" name="image" <?php echo $editItem ? '' : 'required'; ?>>
    <?php if($editItem && $editItem['image'] != ''){ ?>
        <p>Current Image: <img src="images/<?php echo $editItem['image']; ?>" width="100"></p>
    <?php } ?>
    <input type="submit" name="<?php echo $editItem ? 'edit' : 'add'; ?>" value="<?php echo $editItem ? 'Update Item' : 'Add Item'; ?>">
</form>

<h2>Existing Items</h2>
<table>
<tr><th>ID</th><th>Name</th><th>Description</th><th>Image</th><th>Action</th></tr>
<?php while($row = mysqli_fetch_assoc($items)){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['description']; ?></td>
<td>
    <?php if($row['image'] != ''){ ?>
        <img src="images/<?php echo $row['image']; ?>" width="80">
    <?php } ?>
</td>
<td>
<a href="?edit=<?php echo $row['id']; ?>">Edit</a>
<a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete?')">Delete</a>
</td>
</tr>
<?php } ?>
</table>
</div>

</body>
</html>
