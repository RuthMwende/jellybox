<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Jellybox Tech Incubator</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

   
    <link rel="stylesheet" href="assets/css/style.css?v=2">

    
</head>
<body>

<header class="site-header">
    <div class="nav-container">
        
        <a href="index.php" class="logo">
    <img src="assets/images/logo.jpg" alt="Jellybox Tech Incubator">
</a>
        
        <nav class="nav-menu" id="navMenu">
    <a href="index.php">Home</a>
    <a href="apply.php">Incubation</a>
    <a href="co-working_page.php">Co-working</a>
    <a href="events.php">Events</a>
    <a href="startups.php">Startups</a>
     <a href="startups.php">Projects</a>
    <a href="investors.php">Investors</a>
    <a href="studio.php">Studio</a>
</nav>


        <div class="burger" id="burger">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
</header>

<script>
const burger = document.getElementById("burger");
const navMenu = document.getElementById("navMenu");

burger.addEventListener("click", () => {
    navMenu.classList.toggle("active");
    burger.classList.toggle("open");
});
</script>
