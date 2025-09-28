<?php
session_start();
if (!isset($_SESSION['cards'])) {
    $vals = array_merge(range(1,8),range(1,8));
    shuffle($vals);
    $_SESSION['cards'] = $vals;
    $_SESSION['flipped'] = [];
    $_SESSION['matched'] = [];
    $_SESSION['turns'] = 0;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $i = (int)$_POST['flip'];
    if (!in_array($i, $_SESSION['matched']) && !in_array($i, $_SESSION['flipped']) && count($_SESSION['flipped']) < 2) {
        $_SESSION['flipped'][] = $i;
    }
    if (count($_SESSION['flipped']) == 2) {
        $_SESSION['turns']++;
        $a = $_SESSION['flipped'][0];
        $b = $_SESSION['flipped'][1];
        if ($_SESSION['cards'][$a] == $_SESSION['cards'][$b]) {
            $_SESSION['matched'][] = $a;
            $_SESSION['matched'][] = $b;
        }
        $_SESSION['flipped'] = [];
    }
    if (isset($_POST['reset'])) {
        session_destroy();
        header("Location: ".$_SERVER['PHP_SELF']);
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Memory Game</title>
<style>
body { font-family: Arial; margin: 40px;}
.card { width: 60px; height: 60px; display: inline-block; margin: 8px; font-size: 2em;
background: #eee; border: 2px solid #888; border-radius: 10px; text-align: center; line-height: 60px; cursor: pointer;}
.matched { background: #bdf; color: #fff; }
.flipped { background: #9e9; }
</style>
</head>
<body>
<h1>Memory Game</h1>
<form method="post">
    <button name="reset" value="1">Restart</button>
</form>
<div>
<?php foreach ($_SESSION['cards'] as $i=>$v): ?>
    <?php $show = in_array($i,$_SESSION['flipped'])||in_array($i,$_SESSION['matched']); ?>
    <form style="display:inline;" method="post">
        <input type="hidden" name="flip" value="<?= $i ?>">
        <button class="card<?= $show&&in_array($i,$_SESSION['matched'])?' matched':'' ?><?= $show&&!in_array($i,$_SESSION['matched'])?' flipped':'' ?>"
            <?= $show?'disabled':'' ?>><?= $show?$v:"" ?></button>
    </form>
<?php endforeach; ?>
</div>
<div>Turns: <?= $_SESSION['turns'] ?></div>
<?php if (count($_SESSION['matched']) == 16): ?>
    <h2 style="color:green;">You Win!</h2>
<?php endif; ?>
</body>
</html>