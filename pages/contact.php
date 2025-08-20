<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | ShopSphere</title>

    <!-- External Libraries -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="../styling/style.css">
    <link rel="stylesheet" href="../styling/contactstyle.css">
    <link rel="stylesheet" href="../styling/headerstyle.css">
    <link rel="stylesheet" href="../styling/footerstyle.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Google Maps with async defer and valid API key -->
    <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_VALID_API_KEY&callback=initMap" async defer></script>
</head>
<body>
    <?php include '../common/header.php'; ?>

    <!-- Contact Section -->
    <div class="contact-container">
        <div class="page-header">
            <h1>Contact Us</h1>
            <p>Have questions, feedback, or need assistance? Our team is ready to help you with any inquiries.</p>
        </div>

        <div class="contact-content">
            <div class="contact-form-section">
                <h2>Send us a message</h2>
                <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_ACTUAL_API_KEY&callback=initMap" async defer></script>

<form id="contactForm" onsubmit="addContact(event)">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone Number </label>
                        <input type="tel" id="phone" name="phone" class="form-control">
                    </div>
                  <!-- <div class="form-group">
                        <label for="subject">Subject</label>
                        <select id="subject" name="subject" class="form-control" required>
                            <option value="" disabled selected>Select a subject</option>
                            <option value="order">Order Inquiry</option>
                            <option value="return">Returns & Exchanges</option>
                            <option value="product">Product Questions</option>
                            <option value="shipping">Shipping Information</option>
                            <option value="account">Account Issues</option>
                            <option value="other">Other</option>
                        </select>
                    </div>  -->
                    <div class="form-group">
                        <label for="message">Your Message</label>
                        <textarea id="message" name="message" class="form-control" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary mt-3">Send Message</button>
                </form>
 
                <div class="contact-info mt-4">
                    <h3>Contact Information</h3>
                    <div class="info-item"><i class="fas fa-map-marker-alt"></i>  Rajendra nagar gali no-10 behind new vip school </div>
                    <div class="info-item"><i class="fas fa-phone-alt"></i> 8962359377</div>
                    <div class="info-item"><i class="fas fa-envelope"></i> support@shopsphere.com</div>
                    <div class="info-item"><i class="fas fa-clock"></i> Mon–Fri: 9AM–8PM, Sat: 10AM–6PM EST</div>
                </div>
            </div>

            <!-- Map Section -->
            <div class="map-section mt-4">
                <div id="map" style="height: 400px; width: 100%;"></div>
                <div class="map-overlay">
                    <h3>Our Headquarters</h3>
                    <p><i class="fas fa-map-marker-alt"></i>Rajendra nagar gali no-10 behind new vip school</p>
                    <p><i class="fas fa-city"></i>Satna</p>
                    <p><i class="fas fa-phone"></i> 8962359377 </p>
                    <p><i class="fas fa-envelope"></i> support@shopsphere.com</p>
                </div>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script>
        

        

        // Form submission handler
        // document.getElementById('contactForm').addEventListener('submit', function(e) {
        //     e.preventDefault();
        //     const name = document.getElementById('name').value;
        //     const email = document.getElementById('email').value;
        //    const phone  = document.getElementById('phone').value;
        //    const phone  = document.getElementById('message').value;
        //     alert(Thank you, ${name}! Your message about "${subject}" has been received. We'll respond to ${email} shortly.);
        //     this.reset();
        // });

addContact=()=>{
    event.preventDefault();
    $.ajax({
        url: "clintefunction.php",
        type: "POST",
        data: {
            name: $("#name").val(),
            email: $("#email").val(),
            phone: $("#phone").val(),
            message: $("#message").val()
        },
        success: function(response) {
            alert(response);
            $("#contactForm")[0].reset();
        },
        error: function(xhr, status, error) {
            alert("An error occurred while submitting the form. Please try again.");
        }
    })
}
   

    </script>
</body>
</html>