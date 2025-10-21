<!DOCTYPE html>
<html>
<head>
    <title>Add Teknisi</title>
</head>
<body>
    <a href="index.php">Go to Home</a>
    <br/><br/>
    <p>Belajar Pemrograman Web</p>

    <form action="add_teknisi.php" method="post" name="form1">
        <table width="25%" border="0">
            <tr> 
                <td>Nama Teknisi</td>
                <td><input type="text" name="nama_teknisi" required></td>
            </tr>
            <tr> 
                <td>Alamat</td>
                <td><input type="text" name="alamat" required></td>
            </tr>
            <tr> 
                <td>Gender</td>
                <td><input type="text" name="gender" required></td>
            </tr>
            <tr> 
                <td>Nomor HP</td>
                <td><input type="text" name="nomer_hp" required></td>
            </tr>
            <tr> 
                <td></td>
                <td><input type="submit" name="Submit" value="Add"></td>
            </tr>
        </table>
    </form>

    <?php
    if(isset($_POST['Submit'])) {
        // Sanitasi input untuk mencegah XSS
        $nama_teknisi = htmlspecialchars($_POST['nama_teknisi']);
        $alamat = htmlspecialchars($_POST['alamat']);
        $gender = htmlspecialchars($_POST['gender']);
        $nomer_hp = htmlspecialchars($_POST['nomer_hp']);

        include_once("config.php");

        // Query insert ke database
        $result = mysqli_query($mysqli, "INSERT INTO teknisi(nama_teknisi, alamat, gender, nomer_hp) VALUES('$nama_teknisi', '$alamat', '$gender', '$nomer_hp')");

        if($result){
            echo "User added successfully. <a href='index_teknisi.php'>View Teknisi</a>";
        } else {
            echo "Error: " . mysqli_error($mysqli);
        }
    }
    ?>
</body>
</html>
