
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
        .error-box {
            background: #fff;
            padding: 30px 35px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 380px;
            width: 100%;
        }
        .error-box h3 {
            color: #c0392b;
            margin-bottom: 15px;
        }
        .error-box p {
            color: #555;
            font-size: 15px;
            margin-bottom: 25px;
        }
        .error-box button {
            background: #c0392b;
            color: #fff;
            border: none;
            padding: 10px 22px;
            border-radius: 6px;
            font-size: 14px;
            cursor: pointer;
        }
        .error-box button:hover {
            background: #a93226;
        }
    </style>
</head>
<body>

<div class="error-box">
    <h3>Login Failed</h3>
    <p><?= $message ?? 'Invalid username or password' ?></p>

    <button onclick="window.location.href='<?= base_url('home/index') ?>'">
        OK
    </button>
</div>


