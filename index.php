<?php
declare(strict_types=1);
$today = new DateTimeImmutable('today', new DateTimeZone('America/Los_Angeles'));
$key = $_GET['month'] ?? '';
if (!is_string($key) || !preg_match('/^(19\d{2}|20\d{2})-(0[1-9]|1[0-2])$/D', $key)) {
    $key = $today->format('Y-m');
}
$first = $today->modify($key . '-01');
$months = ['Январь','Февраль','Март','Апрель','Май','Июнь','Июль','Август','Сентябрь','Октябрь','Ноябрь','Декабрь'];
$title = $months[(int)$first->format('n') - 1] . ' ' . $first->format('Y');
$offset = (int)$first->format('N') - 1;
$days = (int)$first->format('t');
?>
<!doctype html>
<html lang="ru">
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $title ?> · Календарь</title>
<style>
*{box-sizing:border-box}
body{margin:0;background:#f6f5ef;color:#193f38;font:16px system-ui,sans-serif}
main{width:min(94%,840px);margin:8vh auto}
header,nav{display:flex;align-items:center;gap:8px}
header{justify-content:space-between;margin:20px 0}
h1{font:normal clamp(23px,5vw,46px) Georgia,serif;margin:0}
a{color:inherit;text-decoration:none;background:white;padding:9px 12px;border-radius:12px}
a:hover,a:focus-visible{background:#cceade}
section{display:grid;grid-template-columns:repeat(7,1fr);background:white;border-radius:20px;padding:2%;box-shadow:0 6px 30px #17372d08}
b,time,span{display:grid;place-items:center}
b{font-size:13px;color:#67827a;height:44px}
time,span{height:clamp(48px,10vw,88px);border-top:1px solid #edf0eb;font-size:clamp(16px,3vw,22px)}
section>:nth-child(7n),section>:nth-child(7n-1){color:#b44a32}
i{font-style:normal;padding:8px}
[aria-current] i{background:#176751;color:white;border-radius:50%;width:2em;height:2em;display:grid;place-items:center;padding:0}
@media(max-width:480px){nav{gap:4px}a{padding:8px;font-size:14px}main{margin:4vh auto}}
</style>
<main>
<strong>Календарь</strong>
<header>
<h1><?= $title ?></h1>
<nav aria-label="Выбор месяца">
<?php if ($key > '1900-01'): ?><a aria-label="Предыдущий месяц" href="?month=<?= $first->modify('-1 month')->format('Y-m') ?>">←</a><?php endif ?>
<a href="./">Сегодня</a>
<?php if ($key < '2099-12'): ?><a aria-label="Следующий месяц" href="?month=<?= $first->modify('+1 month')->format('Y-m') ?>">→</a><?php endif ?>
</nav>
</header>
<section aria-label="<?= $title ?>">
<?php foreach (['Пн','Вт','Ср','Чт','Пт','Сб','Вс'] as $name): ?>
<b><?= $name ?></b>
<?php endforeach ?>
<?= str_repeat('<span></span>', $offset) ?>
<?php for ($day = 1; $day <= $days; $day++):
    $date = sprintf('%s-%02d', $key, $day); ?>
<time datetime="<?= $date ?>"<?= $date === $today->format('Y-m-d') ? ' aria-current="date"' : '' ?>><i><?= $day ?></i></time>
<?php endfor ?>
</section>
</main>
</html>
