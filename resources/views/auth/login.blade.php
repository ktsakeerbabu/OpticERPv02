<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login — OptiVisionERP</title>
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
body {
    font-family: "Segoe UI", Tahoma, sans-serif;
    background: #f0f0f0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 100vh;
    overflow: hidden;
}
.main-container {
    width: 500px;
    display: flex;
    flex-direction: column;
    align-items: center;
}
.brand-logo {
    font-size: 36px;
    font-weight: 800;
    margin-bottom: 20px;
    color: #000;
    letter-spacing: -1px;
}
.brand-logo span { color: #e74c3c; font-weight: 400; font-size: 28px; margin-left: 5px; }
.brand-logo .dot { color: #000; margin-right: -2px; }
.brand-logo .line { color: #999; font-weight: 300; }

.login-window {
    width: 100%;
    background: url('https://img.freepik.com/free-vector/digital-technology-background-with-abstract-circuit-board_1017-31023.jpg?w=1380&t=st=1711710000~exp=1711710600~hmac=...'), linear-gradient(to right, #2c3e50, #2980b9);
    background-size: cover;
    border: 1px solid #999;
    box-shadow: 5px 5px 15px rgba(0,0,0,0.3);
    position: relative;
    padding: 60px 40px;
    display: flex;
    justify-content: flex-start;
}

.login-box {
    background: rgba(255, 255, 255, 0.95);
    border: 2px solid #fff;
    box-shadow: 2px 2px 10px rgba(0,0,0,0.2);
    width: 260px;
    padding: 0;
    display: flex;
    flex-direction: column;
}

.login-box-header {
    background: linear-gradient(to bottom, #7fb2d9, #4a86b8);
    color: #fff;
    padding: 4px 10px;
    font-size: 13px;
    font-weight: 600;
}

.login-box-body {
    padding: 15px;
}

.form-group {
    margin-bottom: 10px;
}

.form-group label {
    display: block;
    font-size: 13px;
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 2px;
}

.form-group select, .form-group input {
    width: 100%;
    padding: 3px 5px;
    border: 1px solid #7f9db9;
    font-size: 13px;
    outline: none;
}

.button-row {
    display: flex;
    gap: 10px;
    margin-top: 15px;
}

.btn {
    flex: 1;
    padding: 5px;
    border: 1px solid #707070;
    background: linear-gradient(to bottom, #f2f2f2, #ebebeb);
    font-size: 13px;
    cursor: pointer;
    box-shadow: inset 0 1px 0 #fff;
}

.btn:hover {
    background: linear-gradient(to bottom, #e5f1fb, #e5f1fb);
    border-color: #0078d7;
}

.btn:active {
    background: #cce4f7;
}

.footer {
    margin-top: 30px;
    font-size: 12px;
    color: #666;
}

.alert-err {
    position: absolute;
    top: 10px;
    right: 10px;
    background: #fee2e2;
    border: 1px solid #ef4444;
    color: #b91c1c;
    padding: 8px 12px;
    font-size: 12px;
    border-radius: 4px;
}
</style>
</head>
<body>

<div class="main-container">
    <div class="brand-logo">
        OptiVision<span>ERP</span>
    </div>

    <div class="login-window">
        @if($errors->any())
            <div class="alert-err">{{ $errors->first() }}</div>
        @endif

        <div class="login-box">
            <div class="login-box-header">User Login</div>
            <div class="login-box-body">
                <form method="post" action="{{ route('login.submit') }}">
                    @csrf
                    <div class="form-group">
                        <label>Location:</label>
                        <select name="branch_id" required>
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}" @selected(old('branch_id') == $branch->id)>{{ strtoupper($branch->short_name ?: $branch->name) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>User Name:</label>
                        <input type="text" name="username" value="{{ old('username') }}" required autofocus>
                    </div>
                    <div class="form-group">
                        <label>Password:</label>
                        <input type="password" name="password" required>
                    </div>
                    <div class="button-row">
                        <button type="submit" class="btn"><u>O</u>k</button>
                        <button type="button" class="btn" onclick="window.location.reload()"><u>C</u>ancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="footer">
        © OptiVisionERP - Copyright KTS Technologies LLC
    </div>
</div>

</body>
</html>
