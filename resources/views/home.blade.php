<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    @auth
        <h3>User Logged In.....</h3>
        <form action="/logout" method="POST">
            @csrf
            <button>Log Out</button>
        </form>
        <hr>
        <h2>Create Post</h2>
        <div>
            <form action="/create-posts" method="POST">
                @csrf
                <input type="text" placeholder="Add Post Name Here...." name="title" id="">
                <textarea name="body" placeholder="Enter Your Post Content...." id=""></textarea>
                <button type="submit">Save Post</button>
            </form>
        </div>
    @else
    <h2>Login Form</h2>
    <form action="/login" method="POST">
        @csrf
        <label for="">Username</label>
        <input type="text" name="loginname" placeholder="Enter Your Name" id="">

        <label for="">Password</label>
        <input type="password" name="loginpassword" placeholder="Enter Your Password" id="">

        <button type="submit">Login</button>
    </form>
    <h2>Contact Form</h2>
    <form action="/register" method="POST">
        @csrf
        <label for="">Username</label>
        <input type="text" name="name" placeholder="Enter Your Name" id="">

        <label for="">Email</label>
        <input type="email" name="email" placeholder="Enter Your Email" id="">

        <label for="">Password</label>
        <input type="password" name="password" id="">

        <button type="submit">Register</button>
    </form>
    @endauth
</body>
</html>