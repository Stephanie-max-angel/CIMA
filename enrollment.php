<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enrollment</title>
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
         top: 0;              
         left: 0;
        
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
      .vertical_line{
         border-right: 1px solid;
         height: 100%;
        margin: 0;
        
      }
      .menu{
        display: flex;
        align-items: center;
        margin: 0
      }
        .main{
            margin-top: 100px;
            margin-left: 250px;
        }
        .title{
            font-size: 80px;
        }
        .myInput{
            width: 800px;
            height: 30px;
        }
        .select{
             width: 800px;
            height: 30px;
        }
        .line{
            border: 0.2px solid rgb(119, 118, 118);
            margin-right: 400px;
            transform: scaleY(0.2);
            transform-origin: top;
            width: 1250px;

        }
        .myTextarea{
            width: 800px;
            height: 70px;
            resize: none;
          
        }
        button{
            width: 150px;
            height: 60px;
            background-color: black;
            color: #fff;
            cursor: pointer;
            font-size: large;
        }
        button:hover{
            background-color: #666666;
        }
        p{
            font-size: large;
        }
        .asterik{
            color: palevioletred;
        }
        .pop_up{
            color: red;
            word-spacing: 3px;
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


    <!--Header-->
</head>
<body>

    <header class="header-main" id="header">
        <nav class="header-main-nav">
            <div class="header-main-logo"><img src="images/cima-1.png" alt=""></div>
            <div class="header-main-menu">
                    <ul>
                        <li class="donate"><a href="don.html">DONATE</a></li>
                        <div class="vertical_line"></div>
                        <li><a href="Enroll.html">ENROLL</a></li>
                        <li class="menu"><span><a href="#"><img src="images/bars-solid-full.svg"  height="25px" width="30px"></span><span>MENU</span></a></li>
                    </ul>
            </div>
    
        </nav>
    </header>

   
    <form action="" method="" onsubmit="return validation ()">
        <main class="main">
        <h1 class="title">CIMA Academy <br> Enrollment Form</h1>
            <p>The questions marked by an asterik(*) are mandatory</p>
            <label for="Grade_Level">Grade Level <span class="asterik">*</span>:</label>
            <select id="Select_Grade" class="select" name="Grade_Level" id="">
                    <option value="" disabled selected hidden>Please Select</option>
                    <option value="SS3">Senior Secondary 3</option>
                    <option value="SS2">Senior Secondary 2</option>
                    <option value="SS1">Senior Secondary 1</option>
                    <option value="JSS3">Junior Secondary 3</option>
                    <option value="JSS2">Junior Secondary 2</option>
                    <option value="JSS1">Junior Secondary 1</option>
                    <option value="Primary5">Primary 5</option>
                    <option value="Primary4">Primary 4</option>
                    <option value="Primary3">Primary 3</option>
                    <option value="Primary2">Primary 2</option>
                    <option value="Primary1">Primary 1</option>
                    <option value="Nursery3">Nursey3</option>
                    <option value="Nursery2">Nursery 2</option>
                    <option value="Nursery1">Nursery 1</option>
                </select> <br>
                <span style="margin-left: 100px;" class="pop_up" id="Grade1"></span><br><br>
            <div>
                <h1>Student Information</h1> <br> 
               
                <label>Student First Name and Last Name <span class="asterik">*</span>:</label><br> <br>
                <input type="text" name="Student_Full_Name" id="Student_Full_Name" class="myInput"><br><span class="pop_up" id="Fullname1"></span> <br> <br> 
                <label>Student Middle Name(Initial): </label><br> <br>
                <input type="text" name="Student_Middle_Name" id="Student_Middle_Name" class="myInput"><br><span class="pop_up"  id="Middlename1"></span> <br> <br><br>
                <label>Gender</label><br> <br>
                <input type="radio" id="myRadio" name="Student_Gender"><span>Male</span><br> <br>
                <input type="radio" id="myRadio" name="Student_Gender"><span>Female</span><br> <br>
                <span class="pop_up" id="Gender1"></span>
                <label>Street Address:</label> <br><br>
                <input type="text" name="Student_Street_Address" id="Student_Street_Address" class="myInput"><br><span class="pop_up"  id="Street1"></span> <br> <br>  <br> <br>
                <label>City:</label> <br> <br>
                <input type="text" name="Student_City" id="Student_City" class="myInput"><br><span class="pop_up"  id="City1"></span> <br> <br>  <br> <br>
                
                <label>State:</label> <br> <br>
                <select id="select" class="select"  name="Student_State" id="Student_State">
                    <option value="" disabled selected hidden>Please Select</option>
                    <option value="Edo">Edo</option>
                    <option value="Lagos">Lagos</option>
                    <option value="Ogun">Ogun</option>
                    <option value="Abuja">Abuja</option>
                    <option value="Ekiti">Ekiti</option>
                    <option value="Borno">Borno</option>
                    <option value="Bayelsa">Bayelsa</option>
                    <option value="Rivers">Rivers</option>
                    <option value="Kano">Kano</option>
                    <option value="Kaduna">Kaduna</option>
                    <option value="Katsina">Katsina</option>
                    <option value="Kebbi">Kebbi</option>
                    <option value="Jigawa">Jigawa</option>
                    <option value="Oyo">Oyo</option>
                    <option value="Osun">Osun</option>
                    <option value="Plateau">Plateau</option>
                    <option value="Akwa Ibom">Akwa Ibom</option>
                    <option value="Nasarawa">Nasarawa</option>
                    <option value="Niger">Niger</option>
                    <option value="Benue">Benue</option>
                    <option value="Cross River">Cross River</option>
                    <option value="Delta">Delta</option>
                    <option value="Ebonyi">Ebonyi</option>
                    <option value="Enugu">Enugu</option>
                    <option value="Gombe">Gombe</option>
                    <option value="Imo">Imo</option>
                    <option value="Abia">Abia</option>
                    <option value="Adamawa">Adamawa</option>
                    <option value="Anambra">Anambra</option>
                    <option value="Bauchi">Bauchi</option>
                    <option value="Ondo">Ondo</option>
                    <option value="Kogi">Kogi</option>
                    <option value="Taraba">Taraba</option>
                    <option value="Yobe">Yobe</option>
                    <option value="Zamfarawa">Zamfarawa</option>
                    <option value="Sokoto">Sokoto</option>
                </select> <br> <br>
            
                <label>Zip/Postal:</label><br> <br>
                <input type="tel" name="Student_Zip_Code" id="Student_Zip_Code" class="myInput"><br>
                <span class="pop_up"  id="Zipcode1"></span> <br> <br>  <br> 
                <label>Email:</label><br> <br>
                <input type="email" name="Student_Email" id="Student_Email" class="myInput"><br> 
                <span class="pop_up"  id="Email1"></span> <br> <br>  <br> 
                <label>Phone Number:</label><br> <br>
                <input type="tel" name="Student_Phone_Number" id="Student_Phone_Number" class="myInput"><br><span class="pop_up" id="Phonenumber1"></span> <br> <br>  <br> 
                <label>Date Of Birth<span class="asterik">*</span>:</label><br> <br>
                <input type="date" name="Student_Date_Of_Birth" id="Student_Date_Of_Birth" class="myInput"><br><span class="pop_up"  id="DOB1"></span> <br><br><br> 


                <label>Student lives with (check all that apply)<span class="asterik">*</span></label><br> <br><br>
                <input type="radio" id="Student_Guardians" name="Student_Guardians"><span>Both Parents</span> <br><br>
                <input type="radio" id="Student_Guardians" name="Student_Guardians"><span>Father</span> <br><br>
                <input type="radio" id="Student_Guardians" name="Student_Guardians"><span>Mother</span> <br><br>
                <input type="radio" id="Student_Guardians" name="Student_Guardians"><span>Step Father</span> <br><br>
                <input type="radio" id="Student_Guardians" name="Student_Guardians"><span>Step Mother</span><br><br>
                <input type="radio" id="Student_Guardians" name="Student_Guardians"><span>Guardian</span><br><br>
                <input type="radio" id="Student_Guardians" name="Student_Guardians"><span>Relative</span><br><br>
                <input type="radio" id="Student_Guardians" name="Student_Guardians"><span>Both parents alternatively</span><br><br>
                <input type="radio" id="Student_Guardians" name="Student_Guardians"><span>Foster Home</span><br><br>
                <input type="radio" id="Student_Guardians" name="Student_Guardians"><span>Others</span>
            </div>
            <div>
                <h1>Family Information</h1>
                <label>Father's Full Name:</label><br> <br>
                <input type="text" name="Father_Full_Name" id="Father_Fullname" class="myInput"><br><span id="Fullname2" class="pop_up"></span> <br>
                <label>Phone Number: </label><br> <br>
                <input type="tel" name="Father_Phone_Number" id="Father_Phonenumber" class="myInput"><br> <span id="Phonenumber2" class="pop_up"></span><br>
                <label>Email: </label><br> <br>
                <input type="email" name="Father_Email" id="Father_Email" class="myInput"><br> <span id="Email2" class="pop_up"></span><br><br>

                <label>Mother's Full Name: </label><br> <br>
                <input type="text" name="Mother_Full_Name" id="Mother_Fullname" class="myInput"><br> <span id="Fullname3" class="pop_up"></span><br><br>

                <label>Phone Number: </label><br> <br>
                <input type="tel" name="Mother_Phone_Number" id="Mother_Phonenumber" class="myInput"><br> <span id="Phonenumber3" class="pop_up"></span><br><br>
<br>
                <label>Email: </label><br> <br>
                <input type="Email" name="Mother_Email" id="Mother_Email" class="myInput"><br> <span id="Email3" class="pop_up"></span><br><br>
<br>
            </div> <br> <br><br>


                    <div class="line"></div>
                    <br><br><br>

                
                    <div>
                        <h1>Emergency Medical Treatment</h1>
                        <label>Doctors name </label><br> <br>
                        <input type="text" id="myInput" class="myInput"><br> <br>
                        <label>Doctors Phone Number: </label><br> <br>
                        <input type="text" id="myInput" class="myInput"><br> <br>
                        <label>Hospital Plan: </label><br> <br>
                        <input type="text" id="myInput" class="myInput" placeholder="Please Select"><br> <br>
                        <label>My child is allergic to the following medication/food: </label><br> <br>
                        <textarea name="text" id="myText"class="myTextarea"></textarea> <br><br>
                        <label>Other medications used: </label><br> <br>
                        <textarea name="text" id="myText" class="myTextarea" ></textarea> <br><br>
                        
                    </div>
                    

                </div
                <div>
                        <h1>Previous School Information</h1>
                        <label>Name of School:</label><br> <br>
                        <input type="text" name="Previous_School_Name" id="myInput" class="myInput"><br> <br>
                        <label>Grade Exited: </label><br> <br>
                        <select id="select" class="select"  name="Class_Exited">
                            <option value="" disabled selected hidden>Please Select</option>
                            <option value="SS3">Senior Secondary 3</option>
                            <option value="SS2">Senior Secondary 2</option>
                            <option value="SS1">Senior Secondary 1</option>
                            <option value="JSS3">Junior Secondary 3</option>
                            <option value="JSS2">Junior Secondary 2</option>
                            <option value="JSS1">Junior Secondary 1</option>
                            <option value="Primary5">Primary 5</option>
                            <option value="Primary4">Primary 4</option>
                            <option value="Primary3">Primary 3</option>
                            <option value="Primary2">Primary 2</option>
                            <option value="Primary1">Primary 1</option>
                            <option value="Nursery3">Nursey3</option>
                            <option value="Nursery2">Nursery 2</option>
                            <option value="Nursery1">Nursery 1</option>
                        </select> <br><br>  
                        <label>Reason for leaving: </label><br> <br>
                        <input type="text" id="myInput" class="myInput" placeholder="Please Select"><br> <br>
                        <label>What City: </label><br> <br>
                        <input type="text" id="myInput" class="myInput"><br> <br>
                        <label>What State: </label><br> <br>
                        <select id="select" class="select"  name="state" >
                            <option value="" disabled selected hidden>Please Select</option>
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
                        </select> <br> <br>
                        
                        <div>
                            <h1>Acknowledgement</h1>
                            <p>Dear Parents and students,It is your responsibility to read and become familiar with the information contained in the Parent/Student Handbook of Vista Charter Public Schools. Please visit www.vistacharterpublicschools.org and click on “Parent/Student Handbook” to review this document. If you are unable to access this document online, you may obtain a hard copy form the school’s main office.Your signature below, acknowledges that you have read, understood, and agree with the information contained in the Vista Charter Public Schools Parent/Student Handbook.
                        </p>
                        </div>
                        <div>
                            <h1>Signature</h1> <br>
                            <p><b>I verify that these information are true and correct</b></p> <br> 
                            <label>Date:</label><br> <br>
                            <input type="date" id="myInput" class="myInput"><br> <br>

                            <label>Signature Of:</label> <br> <br>
                            <input type="radio" id="myRadio" name="gender"><span>Parent</span> <br><br>
                            <input type="radio" id="myRadio" name="gender"><span>Legal Guardian</span> <br><br>
                            <input type="radio" id="myRadio" name="gender"><span>Others</span> <br><br>
                            <input type="text" id="myInput"> <br> <br>
                            <label>Confirmation Email:</label> <br> <br>
                            <input type="text" id="myInput" class="myInput"> <br> <br>

                        </div>
                            
                    </div> <br> <br>
                    <button type="submit" value="submit" id="submit">Submit</button>
        </main> <br><br><br>
    </form>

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

     <!-- JAVASCRIPT FILE LINK -->
 <script src="enrollment.js"></script>


</body>
</html>