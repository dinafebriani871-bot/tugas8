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

        switch ($op) {
            case "+": $hasil = $a + $b; break;
            case "-": $hasil = $a - $b; break;
            case "*": $hasil = $a * $b; break;
            case "/": $hasil = ($b != 0) ? $a / $b : "Error: Bagi 0"; break;
            default: $hasil = "Operator salah";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<style>
    body { background: #e6f0ff; font-family: Arial; }
    .calc { width: 230px; margin: 50px auto; padding: 20px; background: #001f3f; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.3); }
    input[type=text] { width: 100%; height: 50px; text-align: right; margin-bottom: 15px; font-size: 20px; border-radius: 5px; border: none; padding: 5px; background: #cce0ff; }
    .btn { width: 50px; height: 45px; margin: 4px; border-radius: 6px; border: none; background: #3399ff; color: white; font-size: 18px; font-weight: bold; cursor: pointer; }
    .btn:hover { background: #0073e6; }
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