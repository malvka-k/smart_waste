<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About Us - Smart Waste</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

/* Background image */
body {
    margin:0;
    padding:0;
    font-family:'Poppins', sans-serif;
    min-height:100vh;
    background: url('images/bg.jpg') no-repeat center center;
    background-size: cover;
}

/* Green overlay */
body::before{
    content:"";
    position:absolute;
    width:100%;
    height:100%;
    background: rgba(0,80,0,0.6);
    backdrop-filter: blur(6px);
    z-index:0;
}

/* Center container */
.container-hero {
    min-height: 100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    padding: 20px;
    position:relative;
    z-index:1;
}

/* Glass card */
.card-glass {
    width: 100%;
    max-width: 900px;
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(20px);
    border-radius: 25px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.4);
    color:white;
    overflow:hidden;
    display:flex;
    flex-wrap:wrap;
}

/* Image side */
.card-glass .card-image {
    flex:1 1 300px;
    min-height: 300px;
}

.card-glass .card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-top-left-radius: 25px;
    border-bottom-left-radius: 25px;
}

/* Content side */
.card-glass .card-content {
    flex:1 1 400px;
    padding: 40px 30px;
    display:flex;
    flex-direction:column;
    justify-content:center;
}

/* Heading */
.card-glass h2 {
    font-size:32px;
    font-weight:700;
    margin-bottom:20px;
}

/* Text */
.card-glass p {
    font-size:16px;
    line-height:1.6;
    margin-bottom:30px;
}

/* Button */
.card-glass .btn {
    width: fit-content;
    padding:12px 25px;
    border-radius:50px;
    font-weight:600;
    background: linear-gradient(135deg,#22c55e,#16a34a);
    color:white;
    text-decoration:none;
    transition:0.3s;
}

.card-glass .btn:hover {
    background: linear-gradient(135deg,#16a34a,#15803d);
    transform: scale(1.05);
}

/* Mobile responsive */
@media(max-width:768px){
    .card-glass {
        flex-direction: column;
    }
    .card-glass .card-image img {
        border-radius: 25px 25px 0 0;
        min-height: 200px;
    }
    .card-glass .card-content {
        padding: 30px 20px;
    }
}

</style>
</head>

<body>

<div class="container-hero">
    <div class="card-glass">

        <!-- IMAGE -->
        <div class="card-image">
            <img src="images/garbage_truck.jpg" alt="Garbage Truck">
        </div>

        <!-- CONTENT -->
        <div class="card-content">
            <h2>About Us</h2>
            <p>
                Welcome to our <b>Smart Waste & Drainage Reporting System</b>. 
                We provide citizens with an easy way to report waste and drainage issues 
                while allowing authorities to manage and track them efficiently. 
                Our system ensures transparency, speed, and community involvement 
                for cleaner neighborhoods and smarter cities.
            </p>

            <a href="index.php" class="btn">← Back to Home</a>
        </div>

    </div>
</div>

</body>
</html>