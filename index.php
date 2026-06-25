<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Premium Form</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Inter", Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #0f172a, #1e3a8a);
        }

        .container {
            width: 100%;
            max-width: 650px;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(12px);
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.3);
            color: white;
        }

        h1 {
            text-align: center;
            margin-bottom: 25px;
            font-size: 26px;
            letter-spacing: 1px;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        label {
            font-size: 14px;
            opacity: 0.8;
        }

        input, textarea {
            width: 100%;
            padding: 12px 14px;
            border-radius: 10px;
            border: 1px solid rgba(255,255,255,0.2);
            background: rgba(255,255,255,0.1);
            color: white;
            outline: none;
            transition: 0.3s;
        }

        input:focus, textarea:focus {
            border-color: #60a5fa;
            background: rgba(255,255,255,0.15);
        }

        textarea {
            min-height: 100px;
            resize: none;
        }

        .btn-group {
            display: flex;
            gap: 10px;
        }

        input[type="submit"] {
            background: #3b82f6;
            border: none;
            cursor: pointer;
            font-weight: bold;
        }

        input[type="submit"]:hover {
            background: #2563eb;
        }

        input[type="reset"] {
            background: transparent;
            border: 1px solid rgba(255,255,255,0.3);
            cursor: pointer;
        }

        input[type="reset"]:hover {
            background: rgba(255,255,255,0.1);
        }

        .footer-note {
            text-align: center;
            margin-top: 15px;
            font-size: 12px;
            opacity: 0.6;
        }
.gender-group {
    display: flex;
    gap: 15px;
    margin-top: 5px;
}

.gender-option {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 14px;
    border-radius: 10px;
    border: 1px solid rgba(255,255,255,0.2);
    background: rgba(255,255,255,0.08);
    cursor: pointer;
    transition: 0.3s;
}

.gender-option:hover {
    background: rgba(255,255,255,0.15);
    border-color: #60a5fa;
}

.gender-option input {
    width: auto;
    accent-color: #3b82f6;
    cursor: pointer;
}

.gender-option span {
    font-size: 14px;
}
.error {
    display: block;
    margin-top: 6px;
    padding: 8px 12px;
    border-radius: 8px;
    color: #f87171;
    font-size: 13px;
    font-weight: 500;
    animation: fadeIn 0.2s ease-in-out;
}
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(-4px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
    </style>
    <?php 

$nameErr = $emailErr = $genderErr = $websiteErr = $commentErr = "";

$name = $email = $gender = $website = $comment = "";

if($_SERVER["REQUEST_METHOD"] == "GET") {

    if(empty($_POST["name"])) {
        $nameErr = "Name is required";
    } else {
        $name = $_POST["name"];
    }

    if(empty($_POST["email"])) {
        $emailErr = "Email is required";
    } else if(str_contains($_POST["email"],"@gmail.com")){

        $email = $_POST["email"];
    }else{
        $emailErr = "Invalid email";
    }

    if(empty($_POST["gender"])) {
        $genderErr = "Gender is required";
    } else {
        $gender = $_POST["gender"];
    }

    if(empty($_POST["website"])) {
        $websiteErr = "Website is required";
    } else {
        $website = $_POST["website"];
    }

    if(empty($_POST["comment"])) {
        $commentErr = "Comment is required";
    } else {
        $comment = $_POST["comment"];
    }
}

?>
</head>

<body>

<div class="container">

    <h1> Please fill your details</h1>

    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) ?>" method="get">

        <label>Name</label>
        <input type="text" name="name" placeholder="Enter your name">
        <span class="error"><?php echo $nameErr;?></span>

        <label>Email</label>
        <input type="email" name="email" placeholder="Enter your email">
        <span class="error"><?php echo $emailErr;?></span>

        <label>Gender</label>

        <div class="gender-group">
  
        <label class="gender-option">
        <input type="radio" name="gender" value="Male">
        <span>Male</span>
        </label>

    <label class="gender-option">
        <input type="radio" name="gender" value="Female">
        <span>Female</span>
    </label>
</div>
   <span class="error"><?php echo $genderErr;?></span>
        <label>Website</label>
        <input type="text" name="website" placeholder="Your website">
        <span class="error"><?php echo $websiteErr;?></span>

        <label>Comment</label>
        <textarea name="comment" placeholder="Write your message..."></textarea>
        <span class="error"><?php echo $commentErr;?></span>

        <div class="btn-group">
            <input type="submit" value="Submit">
            <input type="reset" value="Reset">
        </div>

    </form>

    <div class="footer-note">
        Powered by PHP + Ubuntu Server 
    </div>

</div>
</body>
</html>