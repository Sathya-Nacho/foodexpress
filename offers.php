<?php
include("includes/db.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Offers - FoodExpress</title>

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

.offers-grid{
    max-width:1000px;
    margin:0 auto;
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:25px;
}

.offer-card{
    background:white;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 12px 30px rgba(0,0,0,.08);
    position:relative;
    transition:.3s;
}

.offer-card:hover{
    transform:translateY(-8px);
    box-shadow:0 20px 40px rgba(0,0,0,.14);
}

.offer-banner{
    padding:28px;
    color:white;
    position:relative;
    overflow:hidden;
}

.offer-banner::before{
    content:'';
    position:absolute;
    top:-40px;
    right:-40px;
    width:120px;
    height:120px;
    background:rgba(255,255,255,.15);
    border-radius:50%;
}

.offer-banner.orange{
    background:linear-gradient(135deg,#ff5722,#ff8a50);
}

.offer-banner.green{
    background:linear-gradient(135deg,#28a745,#4cd965);
}

.offer-banner.navy{
    background:linear-gradient(135deg,#0f3460,#16213e);
}

.offer-banner.pink{
    background:linear-gradient(135deg,#e91e63,#ff6b9d);
}

.offer-tag{
    display:inline-block;
    background:rgba(255,255,255,.25);
    padding:4px 14px;
    border-radius:20px;
    font-size:12px;
    font-weight:600;
    margin-bottom:12px;
    text-transform:uppercase;
    letter-spacing:.5px;
}

.offer-discount{
    font-size:34px;
    font-weight:700;
    margin-bottom:6px;
    position:relative;
}

.offer-desc{
    font-size:14px;
    opacity:.95;
    position:relative;
}

.offer-body{
    padding:20px 24px;
}

.offer-code-row{
    display:flex;
    align-items:center;
    justify-content:space-between;
    background:#fafafa;
    border:1.5px dashed #ff5722;
    border-radius:10px;
    padding:12px 16px;
    margin-bottom:14px;
}

.offer-code{
    font-weight:700;
    color:#ff5722;
    font-size:15px;
    letter-spacing:1px;
}

.copy-btn{
    background:#ff5722;
    color:white;
    border:none;
    padding:6px 14px;
    border-radius:8px;
    font-size:12px;
    font-weight:600;
    cursor:pointer;
    transition:.3s;
}

.copy-btn:hover{
    background:#e64a19;
}

.offer-validity{
    font-size:12px;
    color:#999;
    display:flex;
    align-items:center;
    gap:6px;
}

.offer-validity i{
    color:#ff5722;
}

.back-home{
    display:block;
    text-align:center;
    margin-top:35px;
    font-size:14px;
    color:#888;
    text-decoration:none;
}

.back-home:hover{
    color:#ff5722;
}

@media (max-width: 700px){
    .offers-grid{
        grid-template-columns:1fr;
    }
}

</style>
</head>

<body>

<div class="page-header">
    <div class="icon">🎁</div>
    <h1>Exclusive Offers</h1>
    <p>Grab these deals before they expire!</p>
</div>

<div class="offers-grid">

    <div class="offer-card">
        <div class="offer-banner orange">
            <span class="offer-tag">First Order</span>
            <div class="offer-discount">50% OFF</div>
            <div class="offer-desc">On your first order above ₹299</div>
        </div>
        <div class="offer-body">
            <div class="offer-code-row">
                <span class="offer-code">WELCOME50</span>
                <button class="copy-btn" onclick="copyCode('WELCOME50', this)">Copy</button>
            </div>
            <div class="offer-validity">
                <i class="fa-solid fa-clock"></i> Valid till 31st August 2026
            </div>
        </div>
    </div>

    <div class="offer-card">
        <div class="offer-banner green">
            <span class="offer-tag">Weekend Special</span>
            <div class="offer-discount">₹100 OFF</div>
            <div class="offer-desc">On orders above ₹499, Sat-Sun only</div>
        </div>
        <div class="offer-body">
            <div class="offer-code-row">
                <span class="offer-code">WEEKEND100</span>
                <button class="copy-btn" onclick="copyCode('WEEKEND100', this)">Copy</button>
            </div>
            <div class="offer-validity">
                <i class="fa-solid fa-clock"></i> Every Saturday & Sunday
            </div>
        </div>
    </div>

    <div class="offer-card">
        <div class="offer-banner navy">
            <span class="offer-tag">Free Delivery</span>
            <div class="offer-discount">FREE DELIVERY</div>
            <div class="offer-desc">On all orders above ₹399</div>
        </div>
        <div class="offer-body">
            <div class="offer-code-row">
                <span class="offer-code">FREEDEL</span>
                <button class="copy-btn" onclick="copyCode('FREEDEL', this)">Copy</button>
            </div>
            <div class="offer-validity">
                <i class="fa-solid fa-clock"></i> Limited time offer
            </div>
        </div>
    </div>

    <div class="offer-card">
        <div class="offer-banner pink">
            <span class="offer-tag">Combo Deal</span>
            <div class="offer-discount">20% OFF</div>
            <div class="offer-desc">On combo meals & family packs</div>
        </div>
        <div class="offer-body">
            <div class="offer-code-row">
                <span class="offer-code">COMBO20</span>
                <button class="copy-btn" onclick="copyCode('COMBO20', this)">Copy</button>
            </div>
            <div class="offer-validity">
                <i class="fa-solid fa-clock"></i> Valid till 15th August 2026
            </div>
        </div>
    </div>

</div>

<a href="index.php" class="back-home">
    <i class="fa-solid fa-arrow-left"></i> Back to Home
</a>

<script>
function copyCode(code, btn){
    navigator.clipboard.writeText(code).then(() => {
        const original = btn.innerText;
        btn.innerText = "Copied!";
        setTimeout(() => { btn.innerText = original; }, 1500);
    });
}
</script>

</body>
</html>