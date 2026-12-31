<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loop Lab - PHP Practice</title>
    <style>
        :root {
            --ink: #182230;
            --muted: #687386;
            --line: #e7eaf0;
            --panel: #ffffff;
            --blue: #5b67f1;
            --blue-soft: #eef0ff;
            --green: #13a67d;
            --green-soft: #e9f8f2;
            --orange: #ef9d52;
            --orange-soft: #fff4e7;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: Inter, Segoe UI, Arial, sans-serif;
            color: var(--ink);
            background: radial-gradient(circle at 5% 5%, rgba(91, 103, 241, .09), transparent 24rem), #f7f8fb;
        }
        .app { max-width: 1180px; margin: 0 auto; padding: 28px; }
        .topbar { display: flex; align-items: center; justify-content: space-between; margin-bottom: 28px; }
        .brand { display: flex; align-items: center; gap: 12px; font-weight: 800; letter-spacing: -.02em; }
        .brand-mark {
            width: 44px; height: 44px; display: grid; place-items: center;
            border-radius: 14px; color: white;
            background: linear-gradient(145deg, #747df7, #4f5acb);
            box-shadow: 0 10px 24px rgba(91, 103, 241, .25);
        }
        .lesson { display: flex; align-items: center; gap: 8px; color: var(--muted); font-size: 14px; }
        .lesson strong { color: var(--ink); }
        .hero { display: grid; grid-template-columns: 1.25fr .75fr; gap: 18px; margin-bottom: 18px; }
        .hero-main, .stats-card, .card {
            border: 1px solid var(--line); background: var(--panel); border-radius: 22px;
            box-shadow: 0 12px 35px rgba(32, 43, 68, .055);
        }
        .hero-main {
            min-height: 210px; padding: 34px;
            background: linear-gradient(135deg, rgba(91, 103, 241, .04), transparent 55%), var(--panel);
        }
        .eyebrow {
            display: inline-flex; align-items: center; gap: 8px; color: var(--blue);
            font-size: 12px; font-weight: 800; text-transform: uppercase; letter-spacing: .12em;
        }
        .eyebrow::before { content: ""; width: 7px; height: 7px; border-radius: 50%; background: var(--blue); }
        h1 { margin: 14px 0 8px; font-size: clamp(32px, 5vw, 48px); line-height: 1; letter-spacing: -.045em; }
        .hero-main p { max-width: 570px; margin: 0; color: var(--muted); line-height: 1.7; }
        .stats-card { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; padding: 18px; }
        .stat {
            display: flex; flex-direction: column; justify-content: space-between;
            min-height: 164px; padding: 20px; border-radius: 16px;
        }
        .stat.even { background: var(--green-soft); }
        .stat.odd { background: var(--orange-soft); }
        .stat-label { color: var(--muted); font-size: 13px; font-weight: 700; }
        .stat-value { font-size: 38px; font-weight: 800; letter-spacing: -.04em; }
        .grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; }
        .card { overflow: hidden; }
        .card-header {
            display: flex; align-items: center; justify-content: space-between;
            padding: 20px 22px 15px; border-bottom: 1px solid var(--line);
        }
        .card-title { display: flex; align-items: center; gap: 10px; font-size: 15px; font-weight: 800; }
        .dot {
            width: 9px; height: 9px; border-radius: 50%; background: var(--blue);
            box-shadow: 0 0 0 5px var(--blue-soft);
        }
        .tag { color: var(--muted); font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: .08em; }
        .number-grid, .sequence { min-height: 196px; padding: 20px 22px; }
        .number-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 8px; }
        .number {
            aspect-ratio: 1; display: grid; place-items: center; border-radius: 10px;
            background: #f6f7fa; color: #596176; font-size: 13px; font-weight: 800;
        }
        .number.active { color: white; background: var(--blue); box-shadow: 0 7px 16px rgba(91, 103, 241, .22); }
        .sequence { display: flex; flex-wrap: wrap; align-content: flex-start; gap: 8px; }
        .sequence span {
            min-width: 42px; height: 42px; display: grid; place-items: center;
            border: 1px solid var(--line); border-radius: 10px; color: #596176; font-size: 12px; font-weight: 800;
        }
        .table-card { grid-column: 1 / -1; }
        .table-wrap {
            display: grid; grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px 24px; max-height: 430px; overflow: auto; padding: 20px 22px;
        }
        .table { border: 1px solid var(--line); border-radius: 14px; overflow: hidden; }
        .table h4 { margin: 0; padding: 12px 14px; color: white; background: #242d40; font-size: 13px; }
        .table-row { display: grid; grid-template-columns: repeat(5, 1fr); border-bottom: 1px solid var(--line); }
        .table-row:last-child { border-bottom: 0; }
        .table-row span {
            padding: 9px 6px; text-align: center; color: var(--muted);
            font-size: 11px; border-right: 1px solid var(--line);
        }
        .table-row span:last-child { border-right: 0; }
        @media (max-width: 900px) {
            .hero { grid-template-columns: 1fr; }
            .grid { grid-template-columns: 1fr 1fr; }
            .table-card { grid-column: 1 / -1; }
        }
        @media (max-width: 620px) {
            .app { padding: 18px; }
            .lesson { display: none; }
            .hero-main { padding: 24px; }
            .grid { grid-template-columns: 1fr; }
            .table-card { grid-column: auto; }
            .table-wrap { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <?php
    $whileNumbers = [];
    $i = 1;
    while ($i <= 10) {
        $whileNumbers[] = $i;
        $i++;
    }

    $doWhileNumbers = [];
    $i = 1;
    do {
        $doWhileNumbers[] = $i;
        $i++;
    } while ($i <= 10);

    $sequence5 = [];
    for ($i = 0; $i <= 20; $i += 5) {
        $sequence5[] = $i;
    }

    $sequence100 = [];
    for ($i = 0; $i <= 100; $i += 5) {
        $sequence100[] = $i;
    }

    $evenSum = 0;
    for ($i = 0; $i <= 100; $i += 2) {
        $evenSum += $i;
    }

    $oddSum = 0;
    for ($i = 1; $i <= 100; $i += 2) {
        $oddSum += $i;
    }
    ?>

    <main class="app">
        <header class="topbar">
            <div class="brand">
                <div class="brand-mark">&lt;/&gt;</div>
                <span>Loop Lab</span>
            </div>
            <div class="lesson">
                <span>PHP Basics</span>
                <strong>/ Loop Practice</strong>
            </div>
        </header>

        <section class="hero">
            <div class="hero-main">
                <div class="eyebrow">Chapter 04</div>
                <h1>Loops<br>in action</h1>
                <p>Explore while, do-while, and for loops through visual patterns and repeatable sequences.</p>
            </div>
            <div class="stats-card">
                <div class="stat even">
                    <span class="stat-label">Even sum</span>
                    <strong class="stat-value"><?php echo number_format($evenSum); ?></strong>
                </div>
                <div class="stat odd">
                    <span class="stat-label">Odd sum</span>
                    <strong class="stat-value"><?php echo number_format($oddSum); ?></strong>
                </div>
            </div>
        </section>

        <section class="grid">
            <article class="card">
                <div class="card-header">
                    <div class="card-title"><span class="dot"></span> While loop</div>
                    <span class="tag">1-10</span>
                </div>
                <div class="number-grid">
                    <?php foreach ($whileNumbers as $number): ?>
                        <span class="number<?php echo $number === 10 ? ' active' : ''; ?>"><?php echo $number; ?></span>
                    <?php endforeach; ?>
                </div>
            </article>

            <article class="card">
                <div class="card-header">
                    <div class="card-title"><span class="dot"></span> Do-while loop</div>
                    <span class="tag">1-10</span>
                </div>
                <div class="number-grid">
                    <?php foreach ($doWhileNumbers as $number): ?>
                        <span class="number<?php echo $number === 1 ? ' active' : ''; ?>"><?php echo $number; ?></span>
                    <?php endforeach; ?>
                </div>
            </article>

            <article class="card">
                <div class="card-header">
                    <div class="card-title"><span class="dot"></span> Step sequence</div>
                    <span class="tag">+5</span>
                </div>
                <div class="sequence">
                    <?php foreach ($sequence5 as $number): ?>
                        <span><?php echo $number; ?></span>
                    <?php endforeach; ?>
                </div>
            </article>

            <article class="card">
                <div class="card-header">
                    <div class="card-title"><span class="dot"></span> Multiples of 5</div>
                    <span class="tag">0-100</span>
                </div>
                <div class="sequence">
                    <?php foreach ($sequence100 as $number): ?>
                        <span><?php echo $number; ?></span>
                    <?php endforeach; ?>
                </div>
            </article>

            <article class="card table-card">
                <div class="card-header">
                    <div class="card-title"><span class="dot"></span> Multiplication tables</div>
                    <span class="tag">Nested loop</span>
                </div>
                <div class="table-wrap">
                    <?php for ($i = 1; $i <= 10; $i++): ?>
                        <div class="table">
                            <h4>Table of <?php echo $i; ?></h4>
                            <?php for ($row = 1; $row <= 2; $row++): ?>
                                <div class="table-row">
                                    <?php
                                    $start = ($row - 1) * 5 + 1;
                                    for ($j = $start; $j <= $start + 4; $j++):
                                    ?>
                                        <span><?php echo $i; ?> x <?php echo $j; ?> = <?php echo $i * $j; ?></span>
                                    <?php endfor; ?>
                                </div>
                            <?php endfor; ?>
                        </div>
                    <?php endfor; ?>
                </div>
            </article>
        </section>
    </main>
</body>
</html>
