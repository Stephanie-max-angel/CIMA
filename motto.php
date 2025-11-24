<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Motto</title>
    <style>
        body{
        font-size: large;
        margin: 0;
        padding: 0;
        list-style: none;
      }
        .header-main{
         height: 60px;
         width: 100%;
         background-color: rgba(0, 0, 0, 0.1);
         font-size: large;
         color: #fff;
         transition: top 0.4s ease-in-out;
         z-index: 1000;
         position: fixed;
         
         
        
      }
      .header-main-nav{
            display: flex;
            justify-content: space-between;
      }
      .header-main-logo{
         height: 60px;
         width: 100px;
         /*background-color: aqua;*/
      }
      .header-main-logo img{
         height: 60px;
         width: 100px;
         
      }
      .header-main-menu{
         height: 60px;
         width: 400px;
         /*background-color: palevioletred;*/
        
      }
      .header-main-menu a{
         text-decoration: none;
         color: #fff;
      }
      .header-main-menu ul{
         display: flex;
         justify-content: space-around;
         list-style-type: none;
         
      }
      .donate{
         text-decoration: underline;
         text-underline-offset: 8px;
      }
      .line{
         border-right: 1px solid;
         height: 100%;
        margin: 0;
        
      }
      .menu{
        display: flex;
        align-items: center;
        margin: 0
      }
        .image{
            width: 100%;
            height: 700px;
        }
        .image-container{
            position: relative;
            display: inline-block;
            width: 100%;
        }
        .text-overlay{
            position: absolute;
            top: 500px;
            left: 50px;
            transform: translate(-50% -50%);
            font-size: 100px;
            color: #fff;
            font-weight: bold;
            text-shadow: 2px 2px 4px black;
        }
        .section{
            margin-top: 10px;
            background-color: rgb(241, 246, 251);
            width: 100%;
            height: 700px;
        }
        .section1{
            margin-left: 70px;
            margin-right: 90px;
            margin-bottom: 50px;
        }
        .section2{
             width: 100%;
            height: 700px;
            text-align: justify;
            background-color: rgb(220, 223, 224);
        }
        .section img{
            height: 500px;
            width: 50%;
            float: left;
            margin-right: 70px;
            margin-left: 70px;
            margin-top: 100px;
        }
      
        .section2 img {
            height: 500PX;
            width: 48%;
            float: right;
            margin-right: 70px;
            margin-left: 70px;
            margin-top: 100px;
        }
        .section3{
            margin-left: 70px;
            margin-right: 90px;
            
        }
        .h1{
            margin-top: 150px;
            font-size: 60px;
            
        }
        h2{
            margin-top: 50px;
        }
        p{
            font-size: large;
            text-align: left;

        }

        footer{
            background-color: black;
            width: 100%;
            height: 500px;
        }
        .bg{
            
            display: flex;
            color: #fff;
            justify-content: space-around;
            line-height: 30px;
            padding: 80px;
            align-items: flex-start;
            
            font-size: large;
            font-family: sans-serif system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
            
        }
        a{
            color: #fff;
            
        }

        li{
            list-style-type: none;
        }
        h4{
            margin-left: 35px;
        }
        .footer{
            margin-left: 50%;
        }
        .footer a{
            text-decoration: none;
        }
    
    </style>
</head>
<body>
        <header class="header-main" id="header">
        <nav class="header-main-nav">
            <div class="header-main-logo"><img src="images/cima-1.png" alt=""></div>
            <div class="header-main-menu">
                    <ul>
                        <li class="donate"><a href="don.html">DONATE</a></li>
                        <div class="line"></div>
                        <li><a href="Enroll.html">ENROLL</a></li>
                        <li class="menu"><span><a href="#"><img src="bars-solid-full.svg"  height="25px" width="30px"></span><span>MENU</span></a></li>
                    </ul>
            </div>
    
        </nav>
    </header>

    <!--JavaScript code for header movement-->
    <script>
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
    </script>

    <div class="image-container">
    <div class="image1"><img src="images/studentswrite.jpg" alt=""></div>
    <div class="text-overlay">MOTTO & VISION</div>
    
    </div>

    <section class="section">
        <div><img src="images/surround2.jpg" alt=""></div>
        <div class="section1"> <br>
            <h1 class="h1">Motto</h1> 

            <h1>"Empowering Minds, Shaping Futures."</h1>
            <p>The motto "Empowering Minds, Shaping Futures" reflects a holistic approach to education, where empowering minds signifies giving students the tools to think critically, explore their potential, and develop confidence in their abilities. This aspect focuses on nurturing intellectual curiosity, independence, and problem-solving skills, ensuring students are not just passive recipients of information but active learners. Meanwhile, shaping futures emphasizes the long-term influence of education, preparing students not only academically but also personally, socially, and ethically, to thrive in a rapidly changing world. Together, the motto embodies a vision of education as both a transformative and empowering journey that shapes both the individual and the world they will impact. <br><br><br><br><br></p>
        </div>
    </section> 

    <section class="section2">
        <div class="image2"><img src="images/handsup2.png" alt=""></div>
        <div class="section3"> <br>
            <h1 class="h1">VISION</h1> 
            <h2>To nurture a community of life long learners ho are rooted in strong moral values, empowerednwith knowledge and skills, and equipped to make meaningful contributions to their society and the world.</h2>
            <p>We envision a school that inspires a love for learning, builds strong character, and equips every student with the knowledge, skills and confidence to succeed in life and positively impact their community and the world. We are committed to nurturing creative critical thinking, and leadership in a safe and supportive environment. Our goal is to raise responsible global citizens who live with purpose and make a lasting difference.<br><br><br><br><br><br></p>
        </div>
    </section>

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
            <p>CIMA ACADEMY <br>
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

    

</body>
</html>