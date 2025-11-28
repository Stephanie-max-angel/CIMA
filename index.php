<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="index.css">
    <link rel = 'stylesheet' href='display.css'>
    <title>Homepage</title>
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-brands/css/uicons-brands.css'>
    
</head>
<body>
    <header class="header-main" id="header">
        <nav class="header-main-nav">
            <div class="header-main-logo"><img src="images/cima-1.png" alt=""></div>
            <div class="header-main-menu">
                    <ul>
                        <li class="donate"><a href="don.php">DONATE</a></li>
                        <div class="line"></div>
                        <li><a href="Enroll.php">ENROLL</a></li>
                        <li class="menu"><span><a href="#"><img src="images/bars-solid-full.svg"  height="25px" width="30px"></span><span>MENU</span></a>
                          <ul class="dropdown-menu">
                            <li><a href="signup.php">School Portal</a></li>
                            <li><a href="motto.php">Motto & Vision</a></li>
                            <li><a href="enrollment.php">Enrollment Form</a></li>
                          </ul>
                        </li>
                    </ul>
            </div>
    
        </nav>
    </header>


   

    <main>
        <video class="video-bg" src="images/0830 (1)(2).mp4"   autoplay  muted loop></video>
    </main>

    <div class="section">
        <img src="images/teacherkids2.avif" alt=""> <br> <br>
    <h1>We Transform  <br> School <br>Experience</h1> <br> <br>
    <p>At CIMA Academy, we are committed to transforming the school experince by nuturing life long learners with strong values, creativity and excellence, empowerin them to make a positive impact in their communities and in their world. <br>We create a safe student centered, technology driven and holistic enviroment that empowers teachers, engages families, nurturres creativity, builds character as well ad building ducation in faith and leadership to prepare student for life and service. <br> <br> <br>
    </p>
    </div>

    <div class="section2"> <img src="images/teacherkids.jpg" alt=""> <br> <br> <br>
    <div class="section2statements">
    <h1>Our Mission </h1> <br> 
    <p>As a Global Academy, we are committed to educating our students <br>to become globally competent by: <br> 
        <ul>
        <li>1. Investigating the World </li>
        <li>2. Recognizing Perspectives </li>
        <li>3. Communicating Ideas </li>
        <li>4. Taking Action </li>
        </ul> 
    <p>In Elementary School, students begin by developing an understanding <br> and appreciation of their own culture and identity, along with others aro<br>und them. <br> Upon Elementary graduation, students will be able to compare and <br>contrast different perspectives on global issues, articulate their perspective <br> to a variety of audiences, and identify solutions to address situations or <br> issues of global significance.</p> <br> <br> <br>
    </div>
    </div>

    <div class="boxjs" id="stats-section">
  <div>
    <label id="students">0</label>
    <p>Students</p>
  </div>
  <div>
    <label id="ratio">1:5</label>
    <p>Teacher-to-Students Ratio</p>
  </div>
  <div>
    <label id="satisfaction">0%</label>
    <p>Parent Satisfaction</p>
  </div>
</div>




 

<div class="container">
      <h1 style="text-align: center;">Community Partners</h1> <br><br>
        <div class="container1">
            <img src="images/amazon1.jpg" alt="">
            <img src="images/jumia1.jfif" alt="">
            <img src="images/ebay.png" height="20px"  alt="">
            <img src="images/moniepoint2.webp" alt="">
            <img src="images/McDonalds1.jpg" alt="">
        </div>
</div>

<!--footer-->
 <footer>
    <div class="bg">
        <div class="first">
            <h4>Our School</h4>
            <ul>
                <li><a href="#">CIMA Academy Kindergatin 1-3</a></li>
                <li><a href="#">CIMA Academy Primary 1-5</a></li>
                <li><a href="#">CIMA Academy Junior Secondary 1-3</a></li>
                <li><a href="#">CIMA Academy Senior Secondary 1-3</a></li>
            </ul>
        </div>
        <div class="second">
            <h4>Staff</h4>
            <ul>
                <li><a href="#">Leadership</a></li>
                <li><a href="#">Employmwent Opportunities</a></li>
                <li><a href="#">Volunteering</a></li>
            </ul>
        </div>
        <div class="third">
            <h4>Contact Us</h4>
            <p class="p">CIMA ACADEMY <br>
                No 18 Ukpoke Street <br>
                Back Of New Market <br>
                Ekpoma, Edostate, Nigeria <br>
                Phone: +234 805 745 0667 <br>
                <a href="#"><i class="fi fi-brands-youtube"></i></a> &nbsp; &nbsp; <a href="#"><i class="fi fi-brands-facebook"></i></a> &nbsp; &nbsp;<a href=""><i class="fi fi-brands-instagram"></i></a> 
            </p>
        </div> 
    </div>
     <img src="images/cima-1.png" class="footer" height="50px" width="150px" alt="">
</footer>




<script>
// TO hide menu
 document.querySelector('.menu > a').addEventListener('click', e => {
        e.preventDefault();
        e.currentTarget.parentElement.querySelector('.dropdown-menu').classList.toggle('show');
      });

    //JavaScript code for header movement
        let lastScroll = 0;
        const header = document.getElementById("header");
        window.addEventListener("scroll", () => {
            let currentScroll = window.pageYOffset;

            if(currentScroll > lastScroll){
                header.style.top = "-80px";
            }
            else {
                 header.style.top = "0";
            }
            lastScroll = currentScroll;
        })



/* ---- Animation function ---- */
function animateNumbers() {
  // STUDENTS
  let studentCount = 0;
  const studentTarget = 120;     // final value
  const studentLabel = document.getElementById("students");
  const studentSpeed = 25;       // lower = faster, higher = slower

  const studentInterval = setInterval(() => {
    studentCount++;
    studentLabel.textContent = studentCount;
    if (studentCount >= studentTarget) clearInterval(studentInterval);
  }, studentSpeed);


  // RATIO: animate from 1:5 down to 1:1 (feel free to change)
  const ratioLabel = document.getElementById("ratio");
  let ratioTeacher = 1;
  let ratioStudent = 5;          // starting student number
  const ratioSpeed = 500;        // ms between steps (higher = slower)

  const ratioInterval = setInterval(() => {
    ratioLabel.textContent = `${ratioTeacher}:${ratioStudent}`;
    if (ratioStudent <= 1) {
      // final stable display
      ratioLabel.textContent = "1:1";
      clearInterval(ratioInterval);
    } else {
      ratioStudent--; // count down towards 1
    }
  }, ratioSpeed);


  // SATISFACTION
  let satisfaction = 0;
  const satisfactionTarget = 98; // final %
  const satisfactionLabel = document.getElementById("satisfaction");
  const satisfactionSpeed = 35;  // lower = faster

  const satisfactionInterval = setInterval(() => {
    satisfaction++;
    satisfactionLabel.textContent = satisfaction + "%";
    if (satisfaction >= satisfactionTarget) clearInterval(satisfactionInterval);
  }, satisfactionSpeed);
}

/* ---- Intersection Observer: start when section is visible ---- */
document.addEventListener("DOMContentLoaded", () => {
  const statsSection = document.getElementById("stats-section");
  if (!statsSection) return; // safety check

  let hasAnimated = false;
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting && !hasAnimated) {
        animateNumbers();
        hasAnimated = true; // run only once
        observer.unobserve(statsSection);
      }
    });
  }, { threshold: 0.5 }); // change threshold if you want earlier/later trigger

  observer.observe(statsSection);
});
</script>
</body>
</html>