<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MEMADOPT | Register</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #edf3f5;
        }

        .container {
            width: 96%;
            height: 96vh;
            margin: 15px auto;
            background: #e8f0f3;
            border-radius: 20px;
            overflow: hidden;
        }

        /*================ NAVBAR ================*/

        header {

            height: 80px;

            display: flex;

            justify-content: space-between;

            align-items: center;

            padding: 0 40px;

        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo img {
            width: 40px;
        }

        .logo ul {
            display: flex;
            list-style: none;
            gap: 45px;
        }

        .logo a {
            text-decoration: none;
            color: #D8783C;
            font-weight: 700;
        }

        .logo a:hover {
            color: #a14f1c;
        }

        nav {

            display: flex;

            gap: 45px;

        }

        nav a {

            text-decoration: none;

            color: #222;

            letter-spacing: 3px;

            font-size: 13px;

            transition: .3s;

        }

        nav a:hover {

            color: #DD8244;

        }

        .active {

            font-weight: bold;

        }

        /*================ CONTENT ================*/

        .main {

            height: calc(100% - 80px);

            display: flex;

            gap: 25px;

            padding: 0 25px 25px;

        }

        /*================ LEFT IMAGE ================*/

        .left {

            width: 50%;

        }

        .left img {

            width: 100%;

            height: 100%;

            object-fit: cover;

            border-radius: 30px;

        }

        /*================ RIGHT FORM ================*/

        .right {

            width: 50%;

            background: #f8fbfc;

            border-radius: 30px;

            padding: 35px;

            overflow-y: auto;

        }

        .right::-webkit-scrollbar {

            width: 7px;

        }

        .right::-webkit-scrollbar-thumb {

            background: #c8c8c8;

            border-radius: 20px;

        }

        .title {

            color: #DD8244;

            font-size: 52px;

            font-weight: 700;

        }

        .subtitle {

            color: #444;

            margin-bottom: 30px;

        }

        .section {

            margin-bottom: 35px;

        }

        .section h3 {

            color: #DD8244;

            margin-bottom: 15px;

        }

        .row {

            display: flex;

            gap: 15px;

            margin-bottom: 15px;

        }

        .input {

            flex: 1;

        }

        .input label {

            display: block;

            font-size: 13px;

            margin-bottom: 5px;

        }

        .input input,

        .input select {

            width: 100%;

            height: 48px;

            border: none;

            outline: none;

            border-radius: 30px;

            padding: 15px;

            background: white;

            box-shadow: 0 2px 6px rgba(0, 0, 0, .08);

        }

        textarea {

            width: 100%;

            height: 120px;

            border: none;

            outline: none;

            resize: none;

            border-radius: 25px;

            padding: 15px;

            background: white;

            box-shadow: 0 2px 6px rgba(0, 0, 0, .08);

        }

        /*================ UPLOAD BOX ================*/

        .upload-box {

            margin-top: 15px;

            border: 2px dashed #DD8244;

            border-radius: 25px;

            padding: 30px;

            text-align: center;

            background: white;

        }

        .upload-box h4 {

            color: #DD8244;

            margin-bottom: 10px;

        }

        .upload-box p {

            font-size: 14px;

            color: #666;

            line-height: 25px;

        }

        .next-btn {

            width: 260px;

            height: 60px;

            display: block;

            margin: 35px auto;

            border: none;

            border-radius: 40px;

            background: #DD8244;

            color: white;

            font-size: 22px;

            font-weight: 600;

            cursor: pointer;

            transition: .3s;

        }

        .next-btn:hover {

            background: #c86d31;

            transform: scale(1.03);

        }

        @media(max-width:1000px) {

            .main {

                flex-direction: column;

                height: auto;

            }

            .left,

            .right {

                width: 100%;

            }

            .left img {

                height: 450px;

            }

        }
    </style>

</head>

<body>

    <div class="container">

        <header>

            <div class="logo">
                <img src="Memadopt logo_Official.png">
                <ul>
                    <li>
                        <a href="Homepage.php">
                            <h2>MEMADOPT</h2>
                        </a>
                    </li>
                </ul>
            </div>

            <nav>

                <a href="#">HOME</a>

                <a href="#">PETS</a>

                <a href="#" class="active">REGISTER</a>

                <a href="#">CONTACT US</a>

            </nav>

        </header>

        <div class="main">

            <div class="left">

                <img src="register.png">

            </div>

            <div class="right">

                <div class="title">Register</div>

                <div class="subtitle">

                    Answer the form to be a member.

                </div>

                <!-- ================= Applicant Information ================= -->

                <div class="section">

                    <h3>Applicant Information</h3>

                    <div class="row">

                        <div class="input">
                            <label>First Name</label>
                            <input type="text" placeholder="Enter First Name">
                        </div>

                        <div class="input">
                            <label>Middle Name</label>
                            <input type="text" placeholder="Enter Middle Name">
                        </div>

                    </div>

                    <div class="row">

                        <div class="input">
                            <label>Last Name</label>
                            <input type="text" placeholder="Enter Last Name">
                        </div>

                        <div class="input">
                            <label>Birth Date</label>
                            <input type="date">
                        </div>

                    </div>

                    <div class="row">

                        <div class="input">
                            <label>Contact Number</label>
                            <input type="text" placeholder="09XXXXXXXXX">
                        </div>

                        <div class="input">
                            <label>Email Address</label>
                            <input type="email" placeholder="example@email.com">
                        </div>

                    </div>

                </div>

                <!-- ================= Government ID ================= -->

                <div class="section">

                    <h3>Identity Verification</h3>

                    <div class="upload-box">

                        <h4>📷 Upload Government ID</h4>

                        <p>

                            Accepted IDs

                            <br><br>

                            • National ID

                            <br>

                            • Driver's License

                            <br>

                            • Birth Certificate

                            <br>

                            • Passport

                            <br>

                            • Other Government ID

                        </p>

                        <br>

                        <input type="file">

                    </div>

                </div>

                <!-- ================= Household & Living Situation ================= -->

                <div class="section">

                    <h3>Household & Living Situation</h3>

                    <div class="row">

                        <div class="input">
                            <label>Housing Type</label>

                            <select>
                                <option>Select Housing Type</option>
                                <option>House</option>
                                <option>Apartment</option>
                                <option>Condominium</option>
                                <option>Dormitory</option>
                                <option>Other</option>
                            </select>

                        </div>

                        <div class="input">
                            <label>Ownership</label>

                            <select>
                                <option>Select</option>
                                <option>Owned</option>
                                <option>Rented</option>
                            </select>

                        </div>

                    </div>

                    <div class="row">

                        <div class="input">
                            <label>If Renting, Are Pets Allowed?</label>

                            <select>
                                <option>Select</option>
                                <option>Yes</option>
                                <option>No</option>
                            </select>

                        </div>

                        <div class="input">
                            <label>Household Composition</label>

                            <select>
                                <option>Select</option>
                                <option>Lives Alone</option>
                                <option>Lives with Family</option>
                                <option>Lives with Roommates</option>
                            </select>

                        </div>

                    </div>

                    <div class="row">

                        <div class="input">
                            <label>Does anyone have pet allergies?</label>

                            <select>
                                <option>Select</option>
                                <option>Yes</option>
                                <option>No</option>
                            </select>

                        </div>

                        <div class="input">
                            <label>Number of Household Members</label>
                            <input type="number" placeholder="0">
                        </div>

                    </div>

                </div>

                <!-- ================= Pet Lifestyle & Experience ================= -->

                <div class="section">

                    <h3>Pet Lifestyle & Experience</h3>

                    <div class="row">

                        <div class="input">

                            <label>Have you owned pets before?</label>

                            <select>

                                <option>Select</option>

                                <option>Yes</option>

                                <option>No</option>

                            </select>

                        </div>

                        <div class="input">

                            <label>Current Pets</label>

                            <input type="text" placeholder="Dog, Cat, etc.">

                        </div>

                    </div>

                    <div class="row">

                        <div class="input">

                            <label>How many hours will the pet be left alone?</label>

                            <input type="text" placeholder="Example: 4 Hours">

                        </div>

                        <div class="input">

                            <label>Where will the pet stay?</label>

                            <input type="text" placeholder="Indoor / Outdoor">

                        </div>

                    </div>

                    <div class="row">

                        <div class="input">

                            <label>Who will primarily take care of the pet?</label>

                            <input type="text" placeholder="Owner / Family Member">

                        </div>

                    </div>

                </div>

                <!-- ================= Veterinary Information ================= -->

                <div class="section">

                    <h3>Veterinary Information</h3>

                    <div class="row">

                        <div class="input">

                            <label>Preferred Veterinary Clinic</label>

                            <input type="text" placeholder="Clinic Name">

                        </div>

                        <div class="input">

                            <label>Veterinarian</label>

                            <input type="text" placeholder="Doctor's Name">

                        </div>

                    </div>

                </div>

                <!-- ================= Adoption Preferences ================= -->

                <div class="section">

                    <h3>Adoption Preferences</h3>

                    <div class="row">

                        <div class="input">

                            <label>Preferred Animal</label>

                            <select>

                                <option>Select</option>

                                <option>Dog</option>

                                <option>Cat</option>

                            </select>

                        </div>

                        <div class="input">

                            <label>Preferred Breed</label>

                            <input type="text" placeholder="Golden Retriever">

                        </div>

                    </div>

                    <div class="row">

                        <div class="input">

                            <label>Preferred Age</label>

                            <select>

                                <option>Select</option>

                                <option>Baby</option>

                                <option>Young</option>

                                <option>Adult</option>

                                <option>Senior</option>

                            </select>

                        </div>

                        <div class="input">

                            <label>Preferred Gender</label>

                            <select>

                                <option>Select</option>

                                <option>Male</option>

                                <option>Female</option>

                                <option>No Preference</option>

                            </select>

                        </div>

                    </div>

                    <div class="row">

                        <div class="input">

                            <label>Preferred Size</label>

                            <select>

                                <option>Select</option>

                                <option>Small</option>

                                <option>Medium</option>

                                <option>Large</option>

                            </select>

                        </div>

                        <div class="input">

                            <label>Energy Level</label>

                            <select>

                                <option>Select</option>

                                <option>Low</option>

                                <option>Moderate</option>

                                <option>High</option>

                            </select>

                        </div>

                    </div>

                </div>

                <!-- ================= Emergency Contact ================= -->

                <div class="section">

                    <h3>Emergency Contact</h3>

                    <div class="row">

                        <div class="input">

                            <label>Contact Person</label>

                            <input type="text" placeholder="Full Name">

                        </div>

                        <div class="input">

                            <label>Relationship</label>

                            <input type="text" placeholder="Mother, Brother, etc.">

                        </div>

                    </div>

                    <div class="row">

                        <div class="input">

                            <label>Contact Number</label>

                            <input type="text" placeholder="09XXXXXXXXX">

                        </div>

                    </div>

                </div>
                <!-- ================= Pet Lifestyle & Experience ================= -->

                <div class="section">

                    <h3>Pet Lifestyle & Experience</h3>

                    <div class="row">

                        <div class="input">

                            <label>Have you owned pets before?</label>

                            <select>

                                <option>Select</option>

                                <option>Yes</option>

                                <option>No</option>

                            </select>

                        </div>

                        <div class="input">

                            <label>Current Pets</label>

                            <input type="text" placeholder="Dog, Cat, etc.">

                        </div>

                    </div>

                    <div class="row">

                        <div class="input">

                            <label>How many hours will the pet be left alone?</label>

                            <input type="text" placeholder="Example: 4 Hours">

                        </div>

                        <div class="input">

                            <label>Where will the pet stay?</label>

                            <input type="text" placeholder="Indoor / Outdoor">

                        </div>

                    </div>

                    <div class="row">

                        <div class="input">

                            <label>Who will primarily take care of the pet?</label>

                            <input type="text" placeholder="Owner / Family Member">

                        </div>

                    </div>

                </div>

                <!-- ================= Veterinary Information ================= -->

                <div class="section">

                    <h3>Veterinary Information</h3>

                    <div class="row">

                        <div class="input">

                            <label>Preferred Veterinary Clinic</label>

                            <input type="text" placeholder="Clinic Name">

                        </div>

                        <div class="input">

                            <label>Veterinarian</label>

                            <input type="text" placeholder="Doctor's Name">

                        </div>

                    </div>

                </div>

                <!-- ================= Adoption Preferences ================= -->

                <div class="section">

                    <h3>Adoption Preferences</h3>

                    <div class="row">

                        <div class="input">

                            <label>Preferred Animal</label>

                            <select>

                                <option>Select</option>

                                <option>Dog</option>

                                <option>Cat</option>

                            </select>

                        </div>

                        <div class="input">

                            <label>Preferred Breed</label>

                            <input type="text" placeholder="Golden Retriever">

                        </div>

                    </div>

                    <div class="row">

                        <div class="input">

                            <label>Preferred Age</label>

                            <select>

                                <option>Select</option>

                                <option>Baby</option>

                                <option>Young</option>

                                <option>Adult</option>

                                <option>Senior</option>

                            </select>

                        </div>

                        <div class="input">

                            <label>Preferred Gender</label>

                            <select>

                                <option>Select</option>

                                <option>Male</option>

                                <option>Female</option>

                                <option>No Preference</option>

                            </select>

                        </div>

                    </div>

                    <div class="row">

                        <div class="input">

                            <label>Preferred Size</label>

                            <select>

                                <option>Select</option>

                                <option>Small</option>

                                <option>Medium</option>

                                <option>Large</option>

                            </select>

                        </div>

                        <div class="input">

                            <label>Energy Level</label>

                            <select>

                                <option>Select</option>

                                <option>Low</option>

                                <option>Moderate</option>

                                <option>High</option>

                            </select>

                        </div>

                    </div>

                </div>

                <!-- ================= Emergency Contact ================= -->

                <div class="section">

                    <h3>Emergency Contact</h3>

                    <div class="row">

                        <div class="input">

                            <label>Contact Person</label>

                            <input type="text" placeholder="Full Name">

                        </div>

                        <div class="input">

                            <label>Relationship</label>

                            <input type="text" placeholder="Mother, Brother, etc.">

                        </div>

                    </div>

                    <div class="row">

                        <div class="input">

                            <label>Contact Number</label>

                            <input type="text" placeholder="09XXXXXXXXX">

                        </div>

                    </div>

                </div>

                <!-- ================= Additional Questions ================= -->

                <div class="section">

                    <h3>Additional Questions</h3>

                    <div class="input">

                        <label>Why do you want to adopt a pet?</label>

                        <textarea placeholder="Tell us why you'd like to adopt a pet..."></textarea>

                    </div>

                    <br>

                    <div class="input">

                        <label>How will you care for your pet?</label>

                        <textarea placeholder="Describe your daily care routine..."></textarea>

                    </div>

                    <br>

                    <div class="input">

                        <label>Anything else you'd like us to know?</label>

                        <textarea placeholder="Additional information..."></textarea>

                    </div>

                </div>

                <!-- ================= Agreement ================= -->

                <div class="section">

                    <h3>Declaration</h3>

                    <label style="display:flex;align-items:flex-start;gap:10px;font-size:14px;line-height:24px;">

                        <input type="checkbox" style="margin-top:5px;">

                        <span>

                            I certify that the information provided above is true and complete. I understand that submitting this application does not automatically guarantee approval for pet adoption.

                        </span>

                    </label>

                </div>

                <button class="next-btn">

                    SUBMIT FORM

                </button>

            </div>

        </div>

    </div>

</body>

</html>