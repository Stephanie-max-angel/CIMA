<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donate</title>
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
         width: 200px;
         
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
      .menu{
        display: flex;
        align-items: center;
        margin: 0
      }
        .img-container{
            position: relative;
            display: inline-block;
            width: 100%;
        }
        .img-container img{
            width: 100%;
            height: 700px;
            position: relative;
        } 
        .text-overlay{
            color: #fff;
            font-size: 100px;
            font-weight: bold;
            position: absolute;
            top: 500px;
            left: 50px;
            text-shadow: 2px 2px 2px black;
            transform: translate(-50% -50%);
        }
        .pay{
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            justify-content: space-between;
            line-height: 80px;
            padding-right: 60px;
            margin-top: 20px;
        }
        .box1{
            width: 250px;
            height: 100px;
            background-color: black;
            color: #fff;
            text-align: center;
            vertical-align: middle;
            cursor: pointer;
        }
         .box1:hover{
            background-color: rgb(50, 49, 49);
        }
        .box2 {
            background-color: black;
            color: #fff;
            width: 250px;
            height: 100px;
            text-align: center;
            cursor: pointer;
        }
         .box2:hover{
            background-color: rgb(50, 49, 49);
        }
        .box3 {
            background-color: black;
            color: #fff;
            width: 250px;
            height: 100px;
            text-align: center;
            cursor: pointer;
        }
         .box3:hover{
            background-color: rgb(50, 49, 49);
        }
        .box4 {
            background-color: black;
            color: #fff;
            width: 250px;
            height: 100px;
            text-align: center;
            cursor: pointer;
        }
         .box4:hover{
            background-color: rgb(50, 49, 49);
        }
        .box5 {
            background-color: black;
            color: #fff;
            width: 250px;
            height: 100px;
            text-align: center;
            cursor: pointer;
        }
        .box5:hover{
            background-color: rgb(50, 49, 49);
        }
        .box6 {
            background-color: black;
            color: #fff;
            width: 250px;
            height: 100px;
            text-align: center;
            cursor: pointer;
        }
         .box6:hover{
            background-color: rgb(50, 49, 49);
        }
        input[type = radio]{
            appearance: none;
            -webkit-appearance: none;
            width: 16px;
            height: 16px;
            border: 2px solid #64b379;
        }
        input[type = 'radio']:checked{
            background: #66df7c;
        }
        .radiobox{
            margin-left: 170px;
            margin-top: 20px;
        }
        .line{
            border: 0.5px solid #000 ;
            transform: scaleY(0.2);
            transform-origin: top;
            width: 1250px;
            margin-top: 50px;
            margin-left: 100px;
        }
        form{
            margin-left: 170px;
        }
        form input{
            height: 30px;
            width: 800px;  
        }
        .radiobox2{
            margin-left: 170px;
            margin-top: 40px;  
        }
        textarea{
            height: 70px;
            width: 800px;
            resize: none;
        }
        .selection{
            display: flex;
            margin-top: -20px;
            margin-left: 305px;
            gap: 30px;
        }
        .selection select{
            width: 120px;
            height: 30px;
            margin-top: 5px;
            margin-bottom: 20px;

        }
        .selection2{
            display: flex;
            margin-top: -35px;
            margin-left: 305px;
            margin-bottom: -25px;
            gap: 70px;
        }
        .selection2 select{
            width: 120px;
            height: 30px;
            margin-top: 15px;
            margin-bottom: 1px;
        }
            
        button{
           width: 150px;
            height: 60px;
            font-size: larger;
            font-weight: bold;
            text-align: center;
            background-color: black;
            color: #fff;
            cursor: pointer;
            margin-left: 170px;
        }
        button:hover{
            background-color: rgb(58, 57, 57);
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
                        <li class="donate"><a href="don.php">DONATE</a></li>
                        <div class="ver_line"></div>
                        <li><a href="Enroll.php">ENROLL</a></li>
                        <li class="menu"><span><a href="#"><img src="images/bars-solid-full.svg"  height="25px" width="30px"></span><span>MENU</span></a></li>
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
    <div class="img-container">
        <img src="images/donation.jpg" alt="">
        <div class="text-overlay">DONATE</div>
    </div>

    <div class="pay">
        <button class="box1" onclick="pay(1000)">₦1,000</button>
        <button class="box2" onclick="pay(3000)">₦3,000</button>
        <button class="box3" onclick="pay(5000)">₦5,000</button> 
        <button class="box4" onclick="pay(10000)">₦10,000</button>
        <button class="box5" onclick="pay(20000)">₦20,000</button>
        <button class="box6" onclick="enterCustom()">Others</button>
     </div>  
     <script src="https://js.paystack.co/v1/inline.js">
     </script>
     

     <div class="radiobox">
        <input type="radio" name="monthly donation" id="radio"><span>Make this a monthly donation</span> <br> <br>
        <input type="radio" name="monthly donation" id="radio"><span>Make this a yearly donation</span>
     </div>

     <div class="line"></div>

     <h1 style="margin-left: 170px;">Donor Information</h1> <br> 
     <form action="">
        <label style="display: inline-block;  width: 300px;">First Name:</label>
        <input type="text" name="First_Name" id="input1"><br><br>
        <label  style="display: inline-block;  width: 300px;">Last Name:</label>
        <input type="text" name="Last_Name" id="input2"><br><br>
        <label  style="display: inline-block;  width: 300px;">Email:</label>
        <input type="email" name="Email" id="input3"><br><br>
        <label  style="display: inline-block;  width: 300px;">Phone Number:</label>
        <input type="tel" name="Phone_Number" id="input4"> <br><br>
        <label  style="display: inline-block;  width: 300px;">Other Options-Gift Dedication Note:</label>
        <textarea name="Other_Options_Gift Dedication_Note" id="textarea1"></textarea> <br><br>
        <label  style="display: inline-block;  width: 300px;">School to support:</label>
        <textarea name="School_to_support" id="textarea2" placeholder="Kindergatin
Primary School
Secondary School"></textarea>
     </form>

         <div class="line"></div>
         <h1 style="margin-left: 170px;">Additional Options</h1>
         <div class="radiobox2">
        <input type="radio" name="Donate_Anonymously" value="Is_Anonymous" id="radio"><span>Donate Annonymously</span> <br> <br>
        <input type="radio" name="Donation_Dedication" value="Is_Dedication" id="radio"><span>Donation Dedication</span>
         </div>

           <div class="line"></div>
           <h1 style="margin-left: 170px;">Payment Information</h1>
           <form action="">
                <label style="display: inline-block;  width: 300px;">Credit Card Number:</label>
                <input type="text" name="Credit_Card_Number" id="input5"><br><br>
                <label  style="display: inline-block;  width: 300px;">Credit Card CVV:</label>
                <input type="text" name="Credit_Card_CVV" id="input6"><br><br>
                <label  style="display: inline-block;  width: 300px;">Credit Card Expiration:</label>
                <div class="selection" >
                    <select name="Exp_Month" id="month" style="width: 120px;">
                        <option value="" disabled selected hidden>Month</option>
                        <option value="">January</option>
                        <option value="">Febuary</option>
                        <option value="">March</option>
                        <option value="">April</option>
                        <option value="">May</option>
                        <option value="">June</option>
                        <option value="">July</option>
                        <option value="">August</option>
                        <option value="">September</option>
                        <option value="">October</option>
                        <option value="">November</option>
                        <option value="">December</option>
                    </select> <br><br>
                    <select name="Exp_Year" id="year" style="width: 100px;">
                        <option value="" disabled selected hidden>Year</option>
                        <option value="">2025</option>
                        <option value="">2026</option>
                        <option value="">2027</option>
                        <option value="">2028</option>
                        <option value="">2029</option>
                        <option value="">2030</option>
                        <option value="">2031</option>
                        <option value="">2032</option>
                        <option value="">2033</option>
                        <option value="">2034</option>
                        <option value="">2035</option>
                    </select>
                </div>
                <label style="display: inline-block;  width: 300px;">Zip Code</label>
                <input type="text" name="Zip_Code" id="input7">
           </form>

           
         <div class="line"></div>
         <h1 style="margin-left: 170px;">Billing Address</h1>

         <form action="">
            <label  style="display: inline-block;  width: 300px;">First Name:</label> 
            <input type="text" name="First_Name2" id="input8"><br><br>
            <label style="display: inline-block;  width: 300px;">Last  Name:</label>
            <input type="text" name="Last_Name2" id="input9"><br><br>
            <label style="display: inline-block;  width: 300px;">Street Address:</label>
            <input type="text" name="Street_Address" id="input10"><br><br>
            <label style="display: inline-block;  width: 300px;">Apt/Suit:</label>
            <input type="text" name="Apt_Suit" id="input11"><br><br>
            <label style="display: inline-block;  width: 300px;">City:</label>
            <input type="text" name="City" id="input12"> <br><br>
            <label style="display: inline-block;  width: 300px;">Country/State:</label>  
            <div class="selection2">
            <select name="Country" id="country" style="width: 120px;">
                <option value="" disabled selected hidden>Nigeria</option>
            </select>
            <select name="State" id="state" >
                <option value="" disabled selected hidden>Edo</option>
                 <option value="">Edo</option>
                    <option value="">Lagos</option>
                    <option value="">Ogun</option>
                    <option value="">Abuja</option>
                    <option value="">Ekiti</option>
                    <option value="">Borno</option>
                    <option value="">Bayelsa</option>
                    <option value="">Rivers</option>
                    <option value="">Kano</option>
                    <option value="">Kaduna</option>
                    <option value="">Katsina</option>
                    <option value="">Kebbi</option>
                    <option value="">Jigawa</option>
                    <option value="">Oyo</option>
                    <option value="">Osun</option>
                    <option value="">Plateau</option>
                    <option value="">Akwa Ibom</option>
                    <option value="">Nasarawa</option>
                    <option value="">Niger</option>
                    <option value="">Benue</option>
                    <option value="">Cross River</option>
                    <option value="">Delta</option>
                    <option value="">Ebonyi</option>
                    <option value="">Enugu</option>
                    <option value="">Gombe</option>
                    <option value="">Imo</option>
                    <option value="">Abia</option>
                    <option value="">Adamawa</option>
                    <option value="">Anambra</option>
                    <option value="">Bauchi</option>
                    <option value="">Ondo</option>
                    <option value="">Kogi</option>
                    <option value="">Taraba</option>
                    <option value="">Yobe</option>
                    <option value="">Zamfarawa</option>
                    <option value="">Sokoto</option>
            </select>
            </div><br><br>
            <label style="display: inline-block; width: 300px;">Zip Code:</label>
            <input type="text" name="Zip_Code2" id="input13">


         </form> <br><br><br><br><br><br>

         <button onclick="payWithPayStack()">DONATE</button><br><br><br>

    <script>
        function pay(amount){
            var handler = PaystackPop.setup({
                key: 'pk_test_f62381d3637ddccaac1f39f69b2fc7f1caa590e0',
                email: 'stephanieedeigba33@gmail.com',
                amount: amount * 100,
                currency: 'NGN',
                ref: 'REF-' + Math.floor(Math.random() * 10000000000),

                callback: function(response){
                    alert('Payment Successful! Reference: ' + response.reference);
                },
                onClose: function(){
                    alert('Payment window closed.');
                }
            });

            handler.openIframe();
        }

        function enterCustom() {
            let custom = prompt("Enter amount:");
            if(custom && !isNaN(custom)){
                pay(Number(custom));
            }
        }
        </script>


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