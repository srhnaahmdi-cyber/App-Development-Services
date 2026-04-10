<?php
/*
================================================================================
PROJECT: Internet Application Development Services
ACADEMIC YEAR: 2026
GROUP PROJECT - IT Students

TEAM MEMBERS:
- Raghad Al-Arifi
- Mieaad Al-Hatami
- Banan Al-Hatami
- Arjuana Bajouda
- Afnan Al-Sulami

DESCRIPTION: Homepage
This is the main landing page of the website. It has been designed and
implemented by the team to showcase the company's services, display featured
services, customer testimonials, and pricing information. The page is fully
responsive and optimized for all devices.
================================================================================
*/

include 'db.php';
include 'header.php';

$page_title = 'Home - App Development Services';
?>

<!-- Hero Section -->
<section style="background: linear-gradient(135deg, #0066cc 0%, #0052a3 100%); color: white; padding: 100px 0; text-align: center;">
    <div class="container">
        <h1 style="font-size: 3.5rem; font-weight: bold; margin-bottom: 20px;">
            Professional Web & App Development
        </h1>
        <p style="font-size: 1.3rem; margin-bottom: 30px; opacity: 0.95;">
            Transform your ideas into powerful digital solutions
        </p>
        <a href="services.php" class="btn btn-success btn-lg" style="background-color: #00cc66; border: none; padding: 12px 40px; font-size: 1.1rem;">
            Explore Our Services
        </a>
    </div>
</section>

<!-- Featured Services Section -->
<section style="padding: 80px 0; background-color: #f8f9fa;">
    <div class="container">
        <h2 style="text-align: center; margin-bottom: 50px; color: #0066cc; font-weight: bold;">
            Our Services
        </h2>
        
        <div class="row">
            <?php
            // Fetch first 6 services from database
            $query = "SELECT * FROM services LIMIT 6";
            $result = mysqli_query($conn, $query);
            
            if (mysqli_num_rows($result) > 0) {
                while ($service = mysqli_fetch_assoc($result)) {
                    ?>
                    <div class="col-md-4 mb-4">
                        <div class="card" style="border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.1); height: 100%; transition: transform 0.3s ease;">
                            <div class="card-body">
                                <h5 class="card-title" style="color: #0066cc; font-weight: bold;">
                                    <?php echo htmlspecialchars($service['name']); ?>
                                </h5>
                                <p class="card-text" style="color: #666; font-size: 0.95rem;">
                                    <?php echo htmlspecialchars(substr($service['description'], 0, 100)) . '...'; ?>
                                </p>
                                <p style="color: #00cc66; font-weight: bold; font-size: 1.3rem; margin: 15px 0;">
                                    $<?php echo number_format($service['price'], 2); ?>
                                </p>
                                <a href="services.php" class="btn btn-success" style="background-color: #00cc66; border: none; width: 100%;">
                                    Learn More
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            }
            ?>
        </div>
    </div>
</section>

<!-- Customer Testimonials Section -->
<section style="padding: 80px 0; background-color: white;">
    <div class="container">
        <h2 style="text-align: center; margin-bottom: 50px; color: #0066cc; font-weight: bold;">
            What Our Clients Say
        </h2>
        
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card" style="border: none; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                    <div class="card-body">
                        <p style="color: #666; font-style: italic; margin-bottom: 15px;">
                            "Excellent service! The team delivered exactly what we needed. Highly recommended!"
                        </p>
                        <p style="color: #0066cc; font-weight: bold;">- John Smith, CEO</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card" style="border: none; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                    <div class="card-body">
                        <p style="color: #666; font-style: italic; margin-bottom: 15px;">
                            "Professional team with great communication. Project completed on time!"
                        </p>
                        <p style="color: #0066cc; font-weight: bold;">- Sarah Johnson, Manager</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card" style="border: none; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                    <div class="card-body">
                        <p style="color: #666; font-style: italic; margin-bottom: 15px;">
                            "Best investment for our business. Results exceeded our expectations!"
                        </p>
                        <p style="color: #0066cc; font-weight: bold;">- Mike Davis, Founder</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Pricing Preview Section -->
<section style="padding: 80px 0; background-color: #f8f9fa;">
    <div class="container">
        <h2 style="text-align: center; margin-bottom: 50px; color: #0066cc; font-weight: bold;">
            Pricing
        </h2>
        
        <div class="row">
            <?php
            // Fetch all services for pricing display
            $query = "SELECT * FROM services LIMIT 3";
            $result = mysqli_query($conn, $query);
            
            while ($service = mysqli_fetch_assoc($result)) {
                ?>
                <div class="col-md-4 mb-4">
                    <div class="card" style="border: 2px solid #0066cc; text-align: center;">
                        <div class="card-body">
                            <h5 class="card-title" style="color: #0066cc; font-weight: bold;">
                                <?php echo htmlspecialchars($service['name']); ?>
                            </h5>
                            <p style="color: #00cc66; font-size: 2rem; font-weight: bold; margin: 20px 0;">
                                $<?php echo number_format($service['price'], 2); ?>
                            </p>
                            <p style="color: #666; font-size: 0.9rem;">
                                Duration: <?php echo htmlspecialchars($service['duration']); ?>
                            </p>
                        </div>
                    </div>
                </div>
                <?php
            }
            ?>
        </div>
        
        <div style="text-align: center; margin-top: 40px;">
            <a href="services.php" class="btn btn-primary btn-lg" style="background-color: #0066cc; border: none; padding: 12px 40px;">
                View All Services
            </a>
        </div>
    </div>
</section>

<!-- Call to Action Section -->
<section style="background-color: #0066cc; color: white; padding: 60px 0; text-align: center;">
    <div class="container">
        <h2 style="margin-bottom: 20px; font-weight: bold;">Ready to Start Your Project?</h2>
        <p style="font-size: 1.1rem; margin-bottom: 30px;">
            Get in touch with us today and let's build something amazing together!
        </p>
        <a href="contact.php" class="btn btn-success btn-lg" style="background-color: #00cc66; border: none; padding: 12px 40px; font-size: 1.1rem;">
            Contact Us Now
        </a>
    </div>
</section>

<?php include 'footer.php'; ?>
