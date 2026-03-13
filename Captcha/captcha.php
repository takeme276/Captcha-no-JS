<?php
session_start();

$error_message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['rotator'])) {
    $gotState = $_POST['rotator'];
    
    if ($gotState === "state1") {
        unset($_SESSION['randomState']);
        // directing to main page. Change if your captcha has to send to another page
        header("Location: index.php"); 
        exit;
    } else {
        $error_message = "The image has to be set straight. Try again.";
    }
}    

if (!isset($_SESSION['randomState'])) {
    $_SESSION['randomState'] = rand(2, 12);
}
$randomState = $_SESSION['randomState'];

/* it takes images from folder images. You can add your images jpg, jpeg, png */
$imageFolder = 'images/';
$images = glob($imageFolder . '*.{jpg,jpeg,png}', GLOB_BRACE);
$randomImage = !empty($images) ? $images[array_rand($images)] : 'PIC.JPG';

$check = [
    2 => ($randomState == 2 ? 'checked' : ''),
    3 => ($randomState == 3 ? 'checked' : ''),
    4 => ($randomState == 4 ? 'checked' : ''),
    5 => ($randomState == 5 ? 'checked' : ''),
    6 => ($randomState == 6 ? 'checked' : ''),
    7 => ($randomState == 7 ? 'checked' : ''),
    8 => ($randomState == 8 ? 'checked' : ''),
    9 => ($randomState == 9 ? 'checked' : ''),
    10 => ($randomState == 10 ? 'checked' : ''),
    11 => ($randomState == 11 ? 'checked' : ''),
    12 => ($randomState == 12 ? 'checked' : ''),
];
?>

<!DOCTYPE html>
<head>
    <title>Captcha</title>
    <link rel="stylesheet" href="style.css">
    <style>
        <?php
        // Disable rotate button only when at state one below the default state
        $prevState = ($randomState == 1 ? 12 : $randomState - 1);
        ?>
        #state<?php echo $prevState; ?>:checked ~ .button-stack .btn-to-<?php echo $randomState; ?> {
            opacity: 0.4;
            pointer-events: none;
            cursor: not-allowed;
            filter: grayscale(100%);
        }
    </style>
</head>
<body>
    <div class="wrapper-captcha">
        <div class="rotator-container">
            <?php if (!empty($error_message)): ?>
                <div class="error"><?php echo $error_message; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                
                <input type="radio" name="rotator" id="state1" value="state1" <?php echo ($randomState == 1 ? 'checked' : ''); ?>>
                <input type="radio" name="rotator" id="state2" value="state2" <?php echo ($randomState == 2 ? 'checked' : ''); ?>>
                <input type="radio" name="rotator" id="state3" value="state3" <?php echo ($randomState == 3 ? 'checked' : ''); ?>>
                <input type="radio" name="rotator" id="state4" value="state4" <?php echo ($randomState == 4 ? 'checked' : ''); ?>>
                <input type="radio" name="rotator" id="state5" value="state5" <?php echo ($randomState == 5 ? 'checked' : ''); ?>>
                <input type="radio" name="rotator" id="state6" value="state6" <?php echo ($randomState == 6 ? 'checked' : ''); ?>>
                <input type="radio" name="rotator" id="state7" value="state7" <?php echo ($randomState == 7 ? 'checked' : ''); ?>>
                <input type="radio" name="rotator" id="state8" value="state8" <?php echo ($randomState == 8 ? 'checked' : ''); ?>>
                <input type="radio" name="rotator" id="state9" value="state9" <?php echo ($randomState == 9 ? 'checked' : ''); ?>>
                <input type="radio" name="rotator" id="state10" value="state10" <?php echo ($randomState == 10 ? 'checked' : ''); ?>>
                <input type="radio" name="rotator" id="state11" value="state11" <?php echo ($randomState == 11 ? 'checked' : ''); ?>>
                <input type="radio" name="rotator" id="state12" value="state12" <?php echo ($randomState == 12 ? 'checked' : ''); ?>>

                <img src="<?php echo $randomImage; ?>" alt="pic" class="image">

                <div class="button-stack">
                    <label for="state2" class="btn btn-to-2">Rotate</label>
                    <label for="state3" class="btn btn-to-3">Rotate</label>
                    <label for="state4" class="btn btn-to-4">Rotate</label>
                    <label for="state5" class="btn btn-to-5">Rotate</label>
                    <label for="state6" class="btn btn-to-6">Rotate</label>
                    <label for="state7" class="btn btn-to-7">Rotate</label>
                    <label for="state8" class="btn btn-to-8">Rotate</label>
                    <label for="state9" class="btn btn-to-9">Rotate</label>
                    <label for="state10" class="btn btn-to-10">Rotate</label>
                    <label for="state11" class="btn btn-to-11">Rotate</label>
                    <label for="state12" class="btn btn-to-12">Rotate</label>
                    <label for="state1" class="btn btn-to-1">Rotate</label>
                </div>

                <button type="reset" class="reset-btn">Reset</button>

                <button type="submit" class="submit-btn">Verify</button>
            </form>

        </div>
    </div>
</body>