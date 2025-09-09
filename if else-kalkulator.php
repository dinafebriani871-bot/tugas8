<?php
$hasil = "";
if (isset($_POST['tampil'])) {
    $exp = $_POST['tampil'];
    // ambil angka1, operator, angka2
    preg_match('/(\d+)([+\-*\/])(\d+)/', $exp, $matches);
    if ($matches) {
        $a = $matches[1];
        $op = $matches[2];
        $b = $matches[3];

        if ($op == "+") {
            $hasil = $a + $b;
        } else if ($op == "-") {
            $hasil = $a - $b;
        } else if ($op == "*") {
            $hasil = $a * $b;
        } else if ($op == "/") {
            $hasil = ($b != 0) ? $a / $b : "Error: Bagi 0";
        } else {
            $hasil = "Operator salah";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<style>
    body { background: #e6ffe6; font-family: Arial; }
    .calc { width: 220px; margin: 50px auto; padding: 20px; background: white; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
    input[type=text] { width: 100%; height: 50px; text-align: right; margin-bottom: 15px; font-size: 20px; border-radius: 5px; border: 2px solid #33cc33; padding: 5px; }
    .btn { width: 45px; height: 45px; margin: 4px; border-radius: 8px; border: none; background: #33cc33; color: white; font-size: 18px; cursor: pointer; }
    .btn:hover { background: #2da62d; }
</style>
</head>
<body>
<div class="calc">
    <form method="post">
        <input type="text" name="tampil" value="<?php echo $hasil ? $hasil : ($_POST['tampil'] ?? ''); ?>" readonly>
        <br>
        <?php
        $buttons = [
            ["7","8","9","/"],
            ["4","5","6","*"],
            ["1","2","3","-"],
            ["0",".","=","+"]
        ];
        foreach ($buttons as $row) {
            foreach ($row as $btn) {
                if ($btn == "=") {
                    echo "<button class='btn' type='submit' name='tampil' value='".($_POST['tampil'] ?? '')."'>$btn</button>";
                } else {
                    echo "<button class='btn' type='submit' name='tampil' value='".(($_POST['tampil'] ?? '').$btn)."'>$btn</button>";
                }
            }
            echo "<br>";
        }
        ?>
    </form>
</div>
</body>
</html>