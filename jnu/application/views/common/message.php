<!DOCTYPE html>
<html>
<head>
    <title><?= $title ?></title>
    <style>
        body {
            margin: 0;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f5f6fa;
            font-family: Arial, sans-serif;
        }
        .box {
            background: #fff;
            padding: 35px;
            border-radius: 14px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 380px;
            width: 100%;
        }
        .box h3 {
            color: <?= $color ?>;
            margin-bottom: 10px;
        }
        .box p {
            color: #555;
            font-size: 15px;
            margin-bottom: 25px;
        }
        .box button {
            background: <?= $color ?>;
            color: #fff;
            border: none;
            padding: 10px 26px;
            border-radius: 6px;
            font-size: 14px;
            cursor: pointer;
        }
        .box button:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>

<div class="box">
    <h3><?= $title ?></h3>
    <p><?= $message ?></p>
    <button onclick="window.location.href='<?= base_url($redirect) ?>'">
        OK
    </button>
</div>

</body>
</html>
