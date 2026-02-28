<?php
$cn = new mysqli("localhost", "root", "", "php25");
if ($cn->connect_error) {
    die("Connection failed: " . $cn->connect_error);
}
// 3. Handle form submission
if (isset($_POST['btn-post'])) {
    $title = $_POST['txt-title'];
    $Description = $_POST['txt-des'];
    $lang = $_POST['txt-lang'];
    $status = $_POST['txt-status'];

    // Handle uploaded file
    $photo = "";
    if (!empty($_FILES['txt-file']['name'])) {
        $photo = "uploads/" . basename($_FILES['txt-file']['name']);
        move_uploaded_file($_FILES['txt-file']['tmp_name'], $photo);
    }

    // Insert into database
    $sql = "INSERT INTO tbl_menu ( title,Des, img, status) VALUES ('$title', '$Description', '   $lang', '$status')";

    if ($cn->query($sql) === TRUE) {
        echo "<script>alert(' Insert success!');</script>";
    } else {
        echo "Error: " . $cn->error;
    }
    // update into database

}
// 2. Check connection
if ($cn->connect_error) {
    die("Connection failed: " . $cn->connect_error);
}
?>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Category</title>
  <link rel="stylesheet" href="style/Style.css">
  <script src="js/js.js"></script>
</head>
<body>
  <div class="box">
    <label for="frm">ID</label>
    <input  type="text" name="txt-id" id="txt" class="control">
    <label for="">Title</label>
    <input type="text" name="txt-title" id="txt-title" class="control">
    <label for="">Description</label>
    <textarea name="txt-des" id="txt-des" cols="10" rows="5" class="control"></textarea>
    <label for="">Photo</label>
    <div class="img-box">
      <input type="file" name="txt-file" id="txt-file">
      <input type="text" name="txt-photo" id="txt-photo">
      <label for="">lang(1=en,2=kh)</label>
      <select name="txt-lang" id="txt-lang" class="control">
        <option value="1">1</option>
        <option value="2">2</option>
      </select>
      <label for="">Status(1=enable,2=Desable)</label>
      <select name="txt-status" id="txt-status" class="control">
        <option value="1">1</option>
        <option value="2">2</option>
      </select>
      <a href="" class="btn-post">Post</a>
    </div>
  </div>
  <br>
  <br>
  <table class="data" border="1">
    <tr>
      <th>ID</th>
      <th>Title</th>
      <th>Description</th>
      <th>Photo</th>
      <th>Lang</th>
      <th>Status</th>
      <th>Action</th>
    </tr>
    <?php
        $sql = "SELECT * FROM tbl_menu";
        $rs = $cn->query($sql);
        if ($rs && $rs->num_rows > 0) {
            while ($row = $rs->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['Title']}</td>
                        <td>{$row['Description']}</td>
                        <td>{$row['lang']}</td>
                        <td><img src='{$row['img']}' width='80'></td>
                        <td>{$row['status']}</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No data found</td></tr>";
        }
        ?>
  </table>
</body>
<!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->
<!-- <script>
  $(document).ready(function(){
    $('.btn-post').click(function(){
      alert('Okay');
    });
  });
</script> -->
<!-- <script>
  $(document).ready(function(){
    $('.btn-post').click(function(){
      alert("Hello!");
    });
  });
</script> -->

</html>