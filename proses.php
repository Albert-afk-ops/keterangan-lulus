<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Input Nilai</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background-image: url("https://images.unsplash.com/photo-1506744038136-46273834b3fb");
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        table {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0,0,0,0.4);
        }

        th {
            padding: 12px;
            text-align: center;
        }

        td {
            padding: 8px;
        }

        input[type="text"],
        input[type="number"] {
            width: 95%;
            padding: 6px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        input[type="submit"] {
            padding: 8px 20px;
            border: none;
            border-radius: 6px;
            background-color: #2d89ef;
            color: white;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #1b5fbf;
        }
    </style>
</head>

<body bgcolor="#000000">

<?php 
    $nama=$_POST['nama'];
    $nisn=$_POST['nisn'];
    $mtk=$_POST['matematika'];
    $ind=$_POST['bahasa'];
    $ing=$_POST['inggris'];
    $ipas=$_POST['ipas'];
    $daskom=$_POST['das_kom'];

    $kkm_mtk=70;
    $kkm_ind=73;
    $kkm_ing=73;
    $kkm_ipas=75;
    $kkm_daskom =75;

    $nilai_rata_rata=($mtk+$ind+$ing+$ipas+$daskom)/5;

    $tidak_lulus =
        ($mtk<$kkm_mtk)||
        ($ind<$kkm_ind)||
        ($ing<$kkm_ing)||
        ($ipas<$kkm_ipas)||
        ($daskom<$kkm_daskom);

    if ($nilai_rata_rata >= 75 && !$tidak_lulus){
        $status="lulus";
    } 
    else {
        $status="tidak lulus";
    }

    if ($nilai_rata_rata < 75){
        $alasan1="Nilai rata rata kkm tidak mencukupi"; 
    }
    else {
        $alasan1="Nilai rata rata kkm sudah mencukupi";
    }

    if ($tidak_lulus){
        $alasan2="Salah satu nilai mapel ada yang kurang dari kkm";
    }
    else{
        $alasan2="Nilai mapel sudah masuk kkm semua";
    }
    

?>

<center>
<br><br><br>

<form action="proses.php" method="post">

<table width="450" cellpadding="8" cellspacing="0" bgcolor="#ffffff">

    <tr>
        <th colspan="2" bgcolor="#2d89ef">
            <font color="white" size="4">
                FORM INPUT NILAI
            </font>
        </th>
    </tr>

    <tr>
        <td colspan="2">Nama Siswa: <b><?php echo $nama; ?></b></td>
    </tr>

    <tr>
        <td>NISN : <b><?php echo $nisn ?></b></td>
    </tr>

    <tr>
        <td>Nilai Matematika :<b><?php echo $mtk ?></b></td>
    </tr>

    <tr>
        <td>Nilai Bahasa Indonesia :<b><?php echo $ind ?></b></td>
    </tr>

    <tr>
        <td>Nilai Bahasa Inggris : <b><?php echo $ing ?></b></td>
    </tr>

    <tr>
        <td>Nilai IPAS : <b> <?php echo $ipas ?> </b></td>
    </tr>

    <tr>
        <td>Nilai Dasar Komputer : <b> <?php echo $daskom ?> </b> </td>
    </tr>

    <tr>
        <td>Nilai Rata Rata : <b> <?php echo $nilai_rata_rata ?> </b></td>
    </tr>

    <tr>
        <td><b>Status :</b> <b> <?php echo $status ?> </b></td>
    </tr>

    <table width="450" cellpadding="8" cellspacing="0" bgcolor="#ffffff">

    <tr>
        <th colspan="2" bgcolor="#2d89ef">
            <font color="white" size="4">
                    Keterangan
            </font>
        </th>
    </tr>

    <tr>
        <td>
            <ol><li><b><?php echo $alasan1 ?> </b></li>
                <li><b><?php echo $alasan2 ?> </b></li>
            </ol>
        </td>
    </tr>
    </table>


</table>

</form>

</center>

</body>
</html>
