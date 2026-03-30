<!DOCTYPE html>
<html>
<head>
    <title><?php echo $data['title']; ?></title>
</head>
<body>
    <h3><?php echo $data['title']; ?></h3>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Asal</th>
        </tr>
        <?php 
        $no = 1; 
        foreach($data['daf_mhs'] as $mhs): 
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $mhs['nama']; ?></td>
            <td><?php echo $mhs['asal']; ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>