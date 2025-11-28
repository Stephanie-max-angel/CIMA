
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enroll</title>
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-brands/css/uicons-brands.css'>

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
        .ver_line{
         border-right: 1px solid;
         height: 100%;
        margin: 0;
        
      }

          .menu {
        position: relative; /* needed for dropdown to position correctly */
        display: inline-block; /* fixes double dropdown bug */
        margin: 0;
        padding: 0;
    }

/* Style the icon + text */
    .menu > a {
        align-items: center;
        gap: 6px;
        padding: 10px;
        }

    /* Dropdown styles */
    .dropdown-menu {
    position: absolute;
    top: 100%; /* below header */
    right: 0;
    background-color: #181a1d;
    width: 200px;
    list-style: none;
    padding: 0;
    margin: 0;
    border-radius: 4px;
    z-index: 999;
    display: none;

    }

    .dropdown-menu li a {
    display: block;
    color: #fff;
    padding: 12px 16px;
    text-decoration: none;
    font-size: 18px;
    text-align: left;
    }

    .dropdown-menu li a:hover {
    background-color: #ca8074;
    }

    .menu:hover > .dropdown-menu {
    display: block;
    }
    .dropdown-menu.show {
        display: flex;
    }

        .image-container img{
            width: 100%;
            height: 800px;
            position: relative;
        }
        .text-overlay{
            color: #fff;
            font-size: 100px;
            font-weight: bold;
            text-shadow: 2px 2px 4px black;
            position: absolute;
            top: 500px;
            left: 50px;
            transform: translate(-50% -50%);
        }
        .bigHeader h1{
            font-size: 100px;
            text-align: center;
            padding-bottom: 80px;
        }
        .image img{
            width: 50em;
            height: 509px;
            float: left;
            margin-right: 30px;

        }
        .section {
            margin-right: 30px;
            width: 100%;
            font-size: large;
            margin-top: 60px;
            align-items: center;
            background-color: rgb(229, 223, 224);
            
        }
        .section p{
            
        }
        .box{
            background-color: rgb(229, 223, 224);
            font-size: large;
            height: 500px;
            width: 100%;
            margin-bottom: px;
            margin-top: -90px;
        }
        .paragraph1{
            
            margin-right: 100px;
            margin-left: 100px;
            margin-top: 100px;
            margin-bottom: 100px;
            text-align: center;
            align-items: center;
            justify-content: center;
        }
        .paragraph2{
            
            margin-right: 100px;
            margin-left: 100px;
            margin-top: 100px;
            margin-bottom: 100px;
           
        }      
          
        .line{
              border-bottom: 0.5px solid black;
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
        li a{
            color: #fff;
            
        }
        li{
            list-style-type: none;
        }
        h4{
            margin-left: 35px;
        }
        .footer-img{
            margin-left: 50%;
        }


    </style>
</head>
<body>

     <header class="header-main" id="header">
        <nav class="header-main-nav">
            <div class="header-main-logo"><img src="images/cima-1.png" alt=""></div>
            <div class="header-main-menu">
                    <ul>
                        <li class="donate"><a href="don.php">DONATE</a></li>
                        <div class="ver_line"></div>
                        <li><a href="Enroll.php">ENROLL</a></li>
                        <li class="menu"><a href="#"><img src="images/bars-solid-full.svg"  height="25px" width="30px">MENU</a></li>
                    </ul>
            </div>
    
        </nav>
    </header>

    <!--JavaScript code for header movement-->
    <script>

          
       document.querySelector('.menu > a').addEventListener('click', e => {
        e.preventDefault();
        e.currentTarget.parentElement.querySelector('.dropdown-menu').classList.toggle('show');
      });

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


    <main class="image-container">
         <img src="images/write.jpg" alt="">
        <div class="text-overlay">ENROLL</div>
    </main>
    <div class="bigHeader"><h1>2025 - 2026 Enrollment</h1></div>
   <div class="main">
    
   
    </div>

    <section class="sec">

    <div class="image">
     <img src="images/surround.webp" alt="">
    
    <div class="section"> <br> <br>
    <h1>ENROLLMENT INFORMATION</h1>
    <p>The lottery procedure was held on (1/16/2024), we enrolled all new students first come first serve until we fill our capacity.

        For enrollment: Please visit the school website for detailed lottery procedures and dates.

        You can come to our school office to receive and complete the enrollment form. <br><br>
        You can download an Enrollment Form from the right column of our website and complete and send it with the documents.
        You can complete an <a href="enrollment.php">Online Enrollment Form </a>from our website, then we will contact you for signatures and documents. <br><br>
        Please bring the following documents to finalize your enrollment:
        Proof of birth: Birth Certificate, Baptismal Certificate, Passport (Please see AB 699 Compliance)
        Parent's photo ID: Guardianship documents if you are not the parent. <br><br>
        A document that shows the address: Utility bill (DWP, Gas, just for documentation purposes)
        Physical Exam(for new to country or state students), vaccination record, and TB test
        The latest report card
        A recent copy of IEP (if it is applicable)
        GATE program letter of the document (if it is applicable)</p> &nbsp;
</div> 
</div>
</section>


<div class="box">
<p class="paragraph1"><br> <br> <br> <br>CIMA Acadey does not charge tuition, are non-sectarian in admission policies, programs, and all other operations, and do not discriminate against any student, parent, community member, or employee on the basis of race, ethnicity, national origin, religion, gender identity, gender expression or disability. <br>  Vista Charter Public Schools are schools of choice, and parents may choose to send their children to a different school in the area. Parents can obtain additional information regarding enrollment procedures from the Orange County Department of Education (714) 966-4000 or Anaheim Elementary School District (714) 517-7500 or Los Angeles Unified School District (213) 241-6701

    <div class="line"></div>

</p>
<p class="paragraph2">If you have any questions, please call our main office at (+234)805-740-0667 or call our school's offices:

CIMA Academy Nursery School (+234)814-201-4000, CIMA Academy  &nbsp; &nbsp; &nbsp; &nbsp;Primary School (+234)083-224-6800, CIMA Academy Secondary School (+234)714-988-2719, CIMA Academy Extra Curricula Activities (+234)908-213-8980. <br></p>
</div>


 <footer>
    <div class="bg">
        <div class="1">
            <h4>Our School</h4>
            <ul>
                <li><a href="#">CIMA Academy Kindergatin 1-3</a></li>
                <li><a href="#">CIMA Academy Primary 1-5</a></li>
                <li><a href="#">CIMA Academy Junior Secondary 1-3</a></li>
                <li><a href="#">CIMA Academy Senior Secondary 1-3</a></li>
            </ul>
        </div>
        <div class="2">
            <h4>Staff</h4>
            <ul>
                <li><a href="#">Leadership</a></li>
                <li><a href="#">Employmwent Opportunities</a></li>
                <li><a href="#">Volunteering</a></li>
            </ul>
        </div>
        <div class="3">
            <h4>Contact Us</h4>
            <p>CIMA ACADEMY <br>
                No 18 Ukpoke Street <br>
                Back Of New Market <br>
                Ekpoma, Edostate, Nigeria <br>
                Phone: +234 805 745 0667 <br>
                <i class="fi fi-brands-youtube"></i> &nbsp; &nbsp; <i class="fi fi-brands-facebook"> &nbsp; &nbsp;</i> <i class="fi fi-brands-instagram"></i>
            </p>
        </div> 
    </div>
     <img src="images/cima-1.png" class="footer-img" height="50px" width="150px" alt="">
</footer>


</body>
</html>