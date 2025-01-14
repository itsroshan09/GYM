
<?php
include 'header.php';
  if (!isset($_SESSION['username'])) {
    echo "<h1>You are a guest user. Please log in to access this page.</h1>";
    exit; // Stop further execution
}
?>
<!DOCTYPE html>
<html lang="zxx">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="FLEXIFYGYM Template">
    <meta name="keywords" content="FLEXIFYGYM, unica, creative, html">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Workout Videos</title>

    <!-- Add your existing head content here -->

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,500,700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Oswald:300,400,500,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <!-- Css Styles -->
    <link rel="stylesheet" href="css/bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="css/font-awesome.min.css" type="text/css">
    <link rel="stylesheet" href="css/themify-icons.css" type="text/css">
    <link rel="stylesheet" href="css/owl.carousel.min.css" type="text/css">
    <link rel="stylesheet" href="css/magnific-popup.css" type="text/css">
    <link rel="stylesheet" href="css/slicknav.min.css" type="text/css">
    <link rel="stylesheet" href="css/styleuser.css" type="text/css">

    <style>

       
        /* Add your existing styles here */
            .maincontents{
               
                background-repeat:no-repeat;
                background-size: cover; 
            }
        .single-blog-item {
           
            background:url('img/bgwork.jpeg');
            padding: 20px;
            background-size: 100% 100%; 
            transition: all 0.3s ease;
            margin:10%;
            border-radius:20px;
        }

        .single-blog-item:hover {
           
            background-color: #09A6E5;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            transform: translateY(-5px);
            color:white;
        }
        .blog-pic{
            margin-left:15%;
            
        }

        .blog-text{
            margin-left:15%;
        }
        @import url('https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Koulen&family=Lato&family=Nunito&family=Playfair+Display:ital@1&family=Prata&family=Raleway:ital,wght@1,100&family=Roboto&family=Roboto+Condensed&family=Teko&display=swap');

.btn{

font-family: Roboto, sans-serif;
font-weight: 0;
font-size: 14px;

background-color: red;
padding: 10px 30px;

box-shadow: rgb(0, 0, 0) 0px 0px 0px 0px;
border-radius: 50px;
transition : 1000ms;
transform: translateY(0);
display: flex;
flex-direction: row;
align-items: center;
cursor: pointer;
margin-left:50%;

}

.btn:hover{

transition : 500ms;
padding: 5px 20px;
transform : translateY(-0px);
background: linear-gradient(90deg, #81bdfa 0%, #0700cc 100%);
color: white;
border: solid 2px #0066cc;

}
       
    </style>

</head>

<body>

   <div class="maincontents">

    <!-- Workout Section Begin -->
    <section class="workout-section spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="workout-items row" id="workoutItems">
                        <!-- Workout cards will be dynamically added here using JavaScript -->
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Workout Section End -->

  
    </div>
      <!-- Footer Section Begin -->
      <footer class="footer-section">
      <?php
include 'footer.php';
?>
    </footer>
    <!-- Footer Section End -->


    <!-- Js Plugins -->
    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.magnific-popup.min.js"></script>
    <script src="js/mixitup.min.js"></script>
    <script src="js/jquery.slicknav.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/main.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const workouts = [
            { media: "animations/animation1.gif", name: "Bicep Curl" },
            { media: "animations/animation2.gif", name: "Rope Skipping" },
            { media: "animations/animation3.gif", name: "Bicep Curll Barbell" },
            { media: "animations/animation4.gif", name: "Arm Circles" },
            { media: "animations/animation5.gif", name: "Bent Knee Crunch" },
            { media: "animations/animation6.gif", name: "Bent Elbow Joint" },
            { media: "animations/animation7.gif", name: "Backward Lunge with Leg Lift" },
            { media: "animations/animation8.gif", name: "Crawling Pushups" },
            { media: "animations/animation9.gif", name: "Chair Lunge" },
            { media: "animations/animation10.gif", name: "Running" },
            { media: "animations/animation11.gif", name: "Side Stretch" },
            { media: "animations/animation12.gif", name: "Leg Lift " },
            { media: "animations/animation13.gif", name: "Leg Press" },
            { media: "animations/animation14.gif", name: "Weight Lift" },
            { media: "animations/animation15.gif", name: "Tricep Weight Cable Pull" },
            { media: "animations/animation16.gif", name: "Plank" },
            { media: "animations/animation17.gif", name: "Chinup" },
            { media: "animations/animation18.gif", name: "Jump Squat" },
            { media: "animations/animation19.gif", name: "Weight Lifting " }
            // Add more workouts as needed
        ];

            const workoutItemsContainer = document.getElementById("workoutItems");

            workouts.forEach((workout, index) => {
                const workoutCard = document.createElement("div");
                workoutCard.className = "col-lg-4"; // Set the width to half of the container

                if (workout.media.endsWith(".mp4")) {
                    workoutCard.innerHTML = `
                        <div class="single-blog-item">
                            <div class="blog-pic">
                                <video width="20%" height="100%;" autoplay controls>
                                    <source src="${workout.media}" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                            </div>
                            <div class="blog-text">
                                <div class="blog-tag">
                                    <div class="tag-details">
                                        <a href="#" class="tag-event">
                                            <i class="fa fa-tag"></i>
                                            Workout
                                        </a>
                                    </div>
                                </div>
                                <h3 >${workout.name}</h3>
                            </div>
                        </div>
                    `;
                } else if (workout.media.endsWith(".gif")) {
                    workoutCard.innerHTML = `
                        <div class="single-blog-item">
                            <div class="blog-pic">
                                <img src="${workout.media}" alt="${workout.name}">
                            </div>
                            <div class="blog-text">
                                <div class="blog-tag">
                                    <div class="tag-details" >
                                        <a href="#" class="tag-event" style="color:white;">
                                            <i class="fa fa-tag" ></i>
                                            Workout
                                        </a>
                                    </div>
                                </div>
                                <h3 style="color:yellow;">${workout.name}</h3>
                            </div>
                        </div>
                    `;
                }

                workoutItemsContainer.appendChild(workoutCard);
            });
        });
    </script>
</body>

</html>

  