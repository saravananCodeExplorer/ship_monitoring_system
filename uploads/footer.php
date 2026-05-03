<!-- Modern Footer Component -->
<footer class="bg-dark text-white pt-5 pb-4 mt-auto">
    <div class="container">
        <div class="row g-4">
            <!-- Brand & About -->
            <div class="col-lg-4 col-md-6">
                <h4 class="fw-bold mb-4 text-info">
                    <i class="bi bi-ship"></i> Ship Monitoring
                </h4>
                <p class="text-secondary">
                    Advanced maritime intelligence and environmental management system. 
                    Providing real-time tracking and compliance solutions for the global shipping industry.
                </p>
                <div class="d-flex gap-3 mt-4">
                    <a href="#" class="btn btn-outline-info btn-sm rounded-circle"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="btn btn-outline-info btn-sm rounded-circle"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" class="btn btn-outline-info btn-sm rounded-circle"><i class="bi bi-linkedin"></i></a>
                    <a href="#" class="btn btn-outline-info btn-sm rounded-circle"><i class="bi bi-instagram"></i></a>
                </div>
            </div>

            <!-- Quick Navigation -->
            <div class="col-lg-2 col-md-6">
                <h6 class="text-white fw-bold mb-4">Navigation</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="index.php" class="text-secondary text-decoration-none hover-link">Home</a></li>
                    <li class="mb-2"><a href="about.php" class="text-secondary text-decoration-none hover-link">About Us</a></li>
                    <li class="mb-2"><a href="services.php" class="text-secondary text-decoration-none hover-link">Services</a></li>
                    <li class="mb-2"><a href="contacts.php" class="text-secondary text-decoration-none hover-link">Contact</a></li>
                </ul>
            </div>

            <!-- Dashboard Links -->
            <div class="col-lg-2 col-md-6">
                <h6 class="text-white fw-bold mb-4">Dashboard</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="dashboard.php" class="text-secondary text-decoration-none hover-link">Control Panel</a></li>
                    <li class="mb-2"><a href="environmental_compliance.php" class="text-secondary text-decoration-none hover-link">Compliance</a></li>
                    <li class="mb-2"><a href="waste_management.php" class="text-secondary text-decoration-none hover-link">Waste Logs</a></li>
                    <li class="mb-2"><a href="reports.php" class="text-secondary text-decoration-none hover-link">System Reports</a></li>
                </ul>
            </div>

            <!-- Contact Information -->
            <div class="col-lg-4 col-md-6">
                <h6 class="text-white fw-bold mb-4">Contact Info</h6>
                <p class="text-secondary mb-2">
                    <i class="bi bi-geo-alt-fill text-info me-2"></i> 123 Ocean Street, Maritime City
                </p>
                <p class="text-secondary mb-2">
                    <i class="bi bi-envelope-fill text-info me-2"></i> venkatesan0912d@gmail.com
                </p>
                <p class="text-secondary mb-0">
                    <i class="bi bi-telephone-fill text-info me-2"></i> +1 234 567 890
                </p>
            </div>
        </div>

        <hr class="mt-5 mb-4 border-secondary opacity-25">

        <div class="row align-items-center">
            <div class="col-md-7 text-center text-md-start">
                <p class="mb-0 text-secondary small">
                    &copy; <?php echo date("Y"); ?> <span class="text-info fw-bold">Ship Monitoring System</span>. 
                    All Rights Reserved. Developed by Saravanan.
                </p>
            </div>
            <div class="col-md-5 text-center text-md-end mt-3 mt-md-0">
                <img src="https://img.icons8.com/color/48/000000/visa.png" alt="Visa" width="30">
                <img src="https://img.icons8.com/color/48/000000/mastercard.png" alt="Mastercard" width="30" class="ms-2">
                <img src="https://img.icons8.com/color/48/000000/paypal.png" alt="Paypal" width="30" class="ms-2">
            </div>
        </div>
    </div>
</footer>

<style>
    .hover-link:hover {
        color: #0dcaf0 !important;
        padding-left: 5px;
        transition: all 0.3s ease;
    }
    footer {
        font-family: 'Outfit', sans-serif;
    }
</style>

<!-- Ensure Bootstrap Icons and Bundle are included -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
