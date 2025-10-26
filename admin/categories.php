<?php  
include('../connect.php');

if(!isset($_SESSION['uid'])){
  echo "<script> window.location.href='../login.php';  </script>";
  exit();
}

// ✅ Clean up old categories (Hollywood & Bollywood)
$oldCategories = ['Hollywood', 'Bollywood'];

// Check if 'Action' category exists, create it if missing
$checkAction = mysqli_query($con, "SELECT catid FROM categories WHERE catname='Action'");
if(mysqli_num_rows($checkAction) == 0){
    mysqli_query($con, "INSERT INTO categories (catname) VALUES ('Action')");
}
$actionCat = mysqli_fetch_assoc(mysqli_query($con, "SELECT catid FROM categories WHERE catname='Action'"))['catid'];

// Reassign movies from old categories to Action
$reassignQuery = "
UPDATE movies 
SET catid = '$actionCat'
WHERE catid IN (SELECT catid FROM categories WHERE catname IN ('Hollywood', 'Bollywood'))
";
mysqli_query($con, $reassignQuery);

// Now delete old categories safely
mysqli_query($con, "DELETE FROM categories WHERE catname IN ('Hollywood', 'Bollywood')");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories</title>
</head>
<body>

<?php include('header.php'); ?>

<?php
// Edit category form
if(isset($_GET['editid'])){
    $editid  = $_GET['editid'];
    $sql = "SELECT * FROM categories WHERE catid='$editid'";
    $res  = mysqli_query($con, $sql);
    $editdata = mysqli_fetch_array($res);
?>
<div class="container">
<div class="row">
  <div class="col-lg-6">
    <form action="categories.php" method="post">
      <input type="hidden" class="form-control" value="<?=$editdata['catid']?>" name="catid">
      <div class="form-group mb-4">
        <input type="text" class="form-control" name="catname" value="<?=$editdata['catname']?>" placeholder="Enter category">
      </div>
      <div class="form-group">
        <input type="submit" class="btn btn-info" value="Update" name="update">
      </div>
    </form>
<?php 
} else {
?>
<div class="container">
<div class="row">
  <div class="col-lg-6">
    <form action="categories.php" method="post">
      <div class="form-group mb-4">
        <input type="text" class="form-control" name="catname" placeholder="Enter category">
      </div>
      <div class="form-group">
        <input type="submit" class="btn btn-primary" value="Add" name="add">
      </div>
    </form>
<?php
}
?>
  </div>
  <div class="col-lg-6">
     <table class="table table-bordered">
      <tr>
        <th>#</th>
        <th>Name</th>
        <th>Action</th>
      </tr>
      <?php
      $sql = "SELECT * FROM categories ORDER BY catid ASC";
      $res  = mysqli_query($con, $sql);
      if(mysqli_num_rows($res) > 0){
        while($data = mysqli_fetch_array($res)){
      ?>
      <tr>
        <td><?= $data['catid'] ?></td>
        <td><?= $data['catname'] ?></td>
        <td>
          <a href="categories.php?editid=<?= $data['catid'] ?>" class="btn btn-primary btn-sm">Edit</a>
          <a href="categories.php?deleteid=<?= $data['catid'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
        </td>
      </tr>
      <?php
        }
      } else {
        echo '<tr><td colspan="3">No categories found.</td></tr>';
      }
      ?>
     </table>
  </div>
</div>
</div>

<?php include('footer.php'); ?>

</body>
</html>

<?php
// Add category
if(isset($_POST['add'])){
  $name = trim($_POST['catname']);
  if($name != ''){
    $sql = "INSERT INTO categories (catname) VALUES ('$name')";
    if(mysqli_query($con, $sql)){
      echo "<script>alert('Category added'); window.location.href='categories.php';</script>";
    } else {
      echo "<script>alert('Category not added');</script>";
    }
  }
}

// Update category
if(isset($_POST['update'])){
  $catid = $_POST['catid'];
  $name = $_POST['catname'];
  $sql = "UPDATE categories SET catname='$name' WHERE catid='$catid'";
  if(mysqli_query($con, $sql)){
    echo "<script>alert('Category updated'); window.location.href='categories.php';</script>";
  } else {
    echo "<script>alert('Category not updated');</script>";
  }
}

// Delete category safely
if(isset($_GET['deleteid'])){
  $deleteid = $_GET['deleteid'];

  // Reassign movies to Action before deleting
  mysqli_query($con, "UPDATE movies SET catid='$actionCat' WHERE catid='$deleteid'");

  // Now delete
  if(mysqli_query($con, "DELETE FROM categories WHERE catid='$deleteid'")){
    echo "<script>alert('Category deleted'); window.location.href='categories.php';</script>";
  } else {
    echo "<script>alert('Category not deleted');</script>";
  }
}
?>
