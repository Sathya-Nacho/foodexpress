<?php
include("includes/db.php");

$message = "";
$success = false;

if(isset($_POST['send_message'])){

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $msg = trim($_POST['message']);

    $stmt = mysqli_prepare($conn, "INSERT INTO contact_messages(name, email, message) VALUES(?,?,?)");
    mysqli_stmt_bind_param($stmt, "sss", $name, $email, $msg);

    if(mysqli_stmt_execute($stmt)){
        $message = "Thanks for reaching out! We'll get back to you soon.";
        $success = true;
    } else {
        $message = "Something went wrong. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us - FoodExpress</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    min-height:100vh;
    background: linear-gradient(-45deg, #fff5e6, #ffe0cc, #ffd1b3, #ffe8d6);
    background-size:400% 400%;
    animation:gradientShift 15s ease infinite;
    padding:50px 20px;
}

@keyframes gradientShift {
    0%{ background-position:0% 50%; }
    50%{ background-position:100% 50%; }
    100%{ background-position:0% 50%; }
}

.page-header{
    text-align:center;
    margin-bottom:40px;
}

.page-header .icon{
    font-size:40px;
}

.page-header h1{
    font-size:28px;
    color:#222;
    margin-top:8px;
}

.page-header p{
    color:#888;
    font-size:14px;
    margin-top:5px;
}

.contact-wrapper{
    max-width:950px;
    margin:0 auto;
    display:grid;
    grid-template-columns:1fr 1.3fr;
    gap:0;
    background:white;
    border-radius:20px;
    box-shadow:0 20px 50px rgba(0,0,0,.15);
    overflow:hidden;
}

.contact-info{
    background:linear-gradient(135deg,#ff5722,#ff8a50);
    color:white;
    padding:45px 35px;
    position:relative;
    overflow:hidden;
}

.contact-info::before{
    content:'';
    position:absolute;
    bottom:-60px;
    left:-60px;
    width:180px;
    height:180px;
    background:rgba(255,255,255,.1);
    border-radius:50%;
}

.contact-info h2{
    font-size:22px;
    margin-bottom:10px;
}

.contact-info p.desc{
    font-size:14px;
    opacity:.9;
    margin-bottom:30px;
    line-height:1.6;
}

.contact-detail{
    display:flex;
    align-items:flex-start;
    gap:14px;
    margin-bottom:22px;
}

.contact-detail i{
    background:rgba(255,255,255,.2);
    width:38px;
    height:38px;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:15px;
    flex-shrink:0;
}

.contact-detail .label{
    font-size:12px;
    opacity:.8;
    text-transform:uppercase;
    letter-spacing:.5px;
}

.contact-detail .value{
    font-size:14px;
    font-weight:600;
    margin-top:2px;
}

.social-icons{
    display:flex;
    gap:12px;
    margin-top:30px;
}

.social-icons a{
    width:38px;
    height:38px;
    background:rgba(255,255,255,.2);
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    color:white;
    text-decoration:none;
    transition:.3s;
}

.social-icons a:hover{
    background:rgba(255,255,255,.35);
    transform:translateY(-3px);
}

.contact-form{
    padding:45px 40px;
}

.contact-form h2{
    font-size:20px;
    color:#222;
    margin-bottom:25px;
}

.success-msg{
    background:#e6f7ec;
    color:#28a745;
    padding:12px 16px;
    border-radius:8px;
    font-size:14px;
    margin-bottom:20px;
    border:1px solid #b8e6c5;
}

.error-msg{
    background:#fdecea;
    color:#e53935;
    padding:12px 16px;
    border-radius:8px;
    font-size:14px;
    margin-bottom:20px;
    border:1px solid #f5c6cb;
}

.input-group{
    position:relative;
    margin-bottom:20px;
}

.input-group i{
    position:absolute;
    left:16px;
    top:18px;
    color:#ff5722;
    font-size:15px;
}

.input-group input,
.input-group textarea{
    width:100%;
    padding:14px 16px 14px 45px;
    border:1.5px solid #eee;
    border-radius:10px;
    font-size:15px;
    outline:none;
    transition:.3s;
    background:#fafafa;
    font-family:'Poppins',sans-serif;
}

.input-group textarea{
    min-height:110px;
    resize:vertical;
    padding-top:14px;
}

.input-group input:focus,
.input-group textarea:focus{
    border-color:#ff5722;
    background:white;
    box-shadow:0 0 0 4px rgba(255,87,34,.1);
}

button.send-btn{
    width:100%;
    padding:14px;
    background:linear-gradient(135deg,#ff5722,#ff8a50);
    color:white;
    border:none;
    border-radius:10px;
    font-size:16px;
    font-weight:600;
    letter-spacing:.5px;
    cursor:pointer;
    box-shadow:0 8px 20px rgba(255,87,34,.35);
    transition:.3s;
}

button.send-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 12px 25px rgba(255,87,34,.45);
}

.back-home{
    display:block;
    text-align:center;
    margin-top:30px;
    font-size:14px;
    color:#888;
    text-decoration:none;
}

.back-home:hover{
    color:#ff5722;
}

@media (max-width: 750px){
    .contact-wrapper{
        grid-template-columns:1fr;
    }
}
@media (max-width: 480px){
    .login-wrapper,
    .register-wrapper,
    .checkout-wrapper,
    .cart-wrapper,
    .success-wrapper,
    .form-wrapper{
        padding:35px 25px;
    }

    .page-header h1{
        font-size:22px;
    }

    .cart-item{
        flex-wrap:wrap;
        gap:10px;
    }

    .cart-item img{
        width:55px;
        height:55px;
    }
}

</style>
</head>

<body>

<div class="page-header">
    <div class="icon">📞</div>
    <h1>Get In Touch</h1>
    <p>We'd love to hear from you</p>
</div>

<div class="contact-wrapper">

    <div class="contact-info">
        <h2>Contact Information</h2>
        <p class="desc">Have a question, feedback, or just want to say hi? Reach out to us anytime.</p>

        <div class="contact-detail">
            <i class="fa-solid fa-location-dot"></i>
            <div>
                <div class="label">Address</div>
                <div class="value"> M.SATHYA MOORTHY <BR>6/167,Nazareth,Thoothukudi, Tamil Nadu</div>
            </div>
        </div>

        <div class="contact-detail">
            <i class="fa-solid fa-phone"></i>
            <div>
                <div class="label">Phone</div>
                <div class="value">+91 79045 13580</div>
            </div>
        </div>

        <div class="contact-detail">
            <i class="fa-solid fa-envelope"></i>
            <div>
                <div class="label">Email</div>
                <div class="value">support@foodexpress.com</div>
            </div>
        </div>

        <div class="contact-detail">
            <i class="fa-solid fa-clock"></i>
            <div>
                <div class="label">Working Hours</div>
                <div class="value">Mon - Sun, 9:00 AM - 11:00 PM</div>
            </div>
        </div>

        <div class="social-icons">
            <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="#"><i class="fa-brands fa-instagram"></i></a>
            <a href="#"><i class="fa-brands fa-whatsapp"></i></a>
            <a href="#"><i class="fa-brands fa-twitter"></i></a>
        </div>
    </div>

    <div class="contact-form">
        <h2>Send us a Message</h2>

        <?php if($message != ""): ?>
            <div class="<?= $success ? 'success-msg' : 'error-msg' ?>"><?= $message ?></div>
        <?php endif; ?>

        <form method="POST">

            <div class="input-group">
                <i class="fa-solid fa-user"></i>
                <input type="text" name="name" placeholder="Your Name" required>
            </div>

            <div class="input-group">
                <i class="fa-solid fa-envelope"></i>
                <input type="email" name="email" placeholder="Your Email" required>
            </div>

            <div class="input-group">
                <i class="fa-solid fa-comment"></i>
                <textarea name="message" placeholder="Your Message" required></textarea>
            </div>

            <button type="submit" name="send_message" class="send-btn">Send Message</button>

        </form>
    </div>

</div>

<a href="index.php" class="back-home">
    <i class="fa-solid fa-arrow-left"></i> Back to Home
</a>

</body>
</html>