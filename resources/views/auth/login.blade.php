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
    background: #031329;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 100vh;
    min-height: 100dvh;
    padding: 24px 16px;
}
.main-container {
    width: min(1100px, 100%);
    display: flex;
    flex-direction: column;
    align-items: center;
}
.brand-logo {
    font-size: 36px;
    font-weight: 800;
    margin-bottom: 20px;
    color: #fff;
    letter-spacing: -1px;
}
.brand-logo span { color: #e74c3c; font-weight: 400; font-size: 28px; margin-left: 5px; }
.brand-logo .dot { color: #000; margin-right: -2px; }
.brand-logo .line { color: #999; font-weight: 300; }

.login-window {
    width: 100%;
    background: #031329 url('{{ asset('images/optical-erp-login.png') }}') no-repeat left center;
    background-size: 68% auto;
    border: 1px solid #17446b;
    border-radius: 20px;
    box-shadow: 5px 5px 15px rgba(0,0,0,0.3);
    position: relative;
    padding: 80px 40px;
    min-height: 540px;
    display: flex;
    justify-content: flex-end;
    align-items: center;
}

.login-box {
    background: rgba(255, 255, 255, 0.95);
    border: 2px solid #fff;
    box-shadow: 2px 2px 10px rgba(0,0,0,0.2);
    width: 300px;
    max-width: 100%;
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
    padding: 10px;
    min-height: 44px;
    border: 1px solid #7f9db9;
    font-size: 16px;
    outline: none;
}

.button-row {
    display: flex;
    gap: 10px;
    margin-top: 15px;
}

.btn {
    min-height: 44px;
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
    color: #a9bfd5;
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
@media (max-width: 720px) {
    .login-window {
        background-position: center 12px;
        background-size: auto 260px;
        padding: 280px 20px 24px;
        min-height: 0;
        justify-content: center;
    }
    .brand-logo { font-size: 28px; }
    .footer { text-align: center; line-height: 1.5; }
    .alert-err { position: static; margin-bottom: 12px; }
    .login-window { flex-wrap: wrap; }
}
</style>
</head>
<body>

<div class="main-container">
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
