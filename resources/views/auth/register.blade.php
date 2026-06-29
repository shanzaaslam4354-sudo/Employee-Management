{{-- <form method="POST" action="{{ route('register') }}">
    @csrf

    <input type="text" name="name" placeholder="Name">

    <input type="email" name="email" placeholder="Email">

    <input type="password" name="password" placeholder="Password">

    <input type="password" name="password_confirmation"
           placeholder="Confirm Password">

    <button type="submit">Register</button>
</form> --}}


<div class="login-form">
    <h2>Register</h2>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <input type="text" name="name" placeholder="Full Name">

        <input type="email" name="email" placeholder="Email Address">

        <input type="password" name="password" placeholder="Password">

        <input type="password"
               name="password_confirmation"
               placeholder="Confirm Password">

        <button type="submit">Create Account</button>
    </form>

    <p style="text-align:center;margin-top:15px;">
        Already have an account?
        <a href="{{ route('login') }}">Login</a>
    </p>
</div>

<style>
body{
    margin:0;
    padding:0;
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#4f46e5,#7c3aed);
    font-family:Arial, sans-serif;
}

.login-form{
    width:400px;
    background:#fff;
    padding:40px;
    border-radius:15px;
    box-shadow:0 15px 35px rgba(0,0,0,0.2);
}

.login-form h2{
    text-align:center;
    color:#333;
    margin-bottom:25px;
}

.login-form input{
    width:100%;
    padding:12px 15px;
    margin-bottom:15px;
    border:1px solid #ddd;
    border-radius:8px;
    font-size:15px;
    box-sizing:border-box;
}

.login-form input:focus{
    outline:none;
    border-color:#4f46e5;
    box-shadow:0 0 8px rgba(79,70,229,0.3);
}

.login-form button{
    width:100%;
    padding:12px;
    background:#4f46e5;
    color:#fff;
    border:none;
    border-radius:8px;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
    transition:.3s;
}

.login-form button:hover{
    background:#4338ca;
}

.login-form p{
    text-align:center;
    margin-top:15px;
}

.login-form a{
    text-decoration:none;
    color:#4f46e5;
    font-weight:bold;
}
</style>