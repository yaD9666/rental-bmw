<!DOCTYPE html>
<html>
<head>
    <title>Login M3XR</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            margin: 0;
            display: flex;
            height: 100vh;
        }

        /* LEFT SIDE */
        .left {
            width: 50%;
            background: url("https://images.unsplash.com/photo-1617531653332-bd46c24f2068?auto=format&fit=crop&w=1400&q=80") no-repeat center center;
            background-size: cover;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            text-align: center;
            position: relative;
        }

        .left::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            top: 0;
            left: 0;
        }

        .left-content {
            position: relative;
            z-index: 2;
        }

        .left h1 {
            font-size: 48px;
            margin: 0;
            letter-spacing: 3px;
        }

        .left h2 {
            font-weight: 300;
            margin-top: 10px;
        }

        /* RIGHT SIDE */
        .right {
            width: 50%;
            background: linear-gradient(135deg, #0b2c44, #124e78);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .form-container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            width: 320px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        .form-container h3 {
            text-align: center;
            margin-bottom: 20px;
        }

        .error {
            color: red;
            font-size: 14px;
            text-align: center;
            margin-bottom: 10px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 10px;
            border: 1px solid #ccc;
            outline: none;
            transition: 0.3s;
        }

        input:focus {
            border-color: #124e78;
            box-shadow: 0 0 5px rgba(18,78,120,0.5);
        }

        button {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: none;
            background: #124e78;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #0b2c44;
        }
    </style>
</head>
<body>

<!-- LEFT -->
<div class="left">
    <div class="left-content">
        <h1>M3XR</h1>
        <h2>M3 eXclusive Rent</h2>
    </div>
</div>

<!-- RIGHT -->
<div class="right">
    <form class="form-container" method="post" action="<?= base_url('/login') ?>">
        <h3>Login</h3>

        <?php if(session()->getFlashdata('error')): ?>
            <div class="error">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>

        <button type="submit">Login</button>
    </form> 
</div>

</body>
</html>