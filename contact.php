<?php include 'header.php'; ?>

<section class="contact-section">

    <h2>Contact Us</h2>
    <p class="contact-sub">We’d love to hear from you. Send us your inquiries anytime.</p>

    <div class="contact-container">

        <!-- LEFT SIDE -->
        <div class="contact-info">
            <h3>Our Office</h3>
            <p>Colombo Dockyard PLC</p>
            <p>Colombo Port, Sri Lanka</p>
            <p>📞 +94 11 2 123 456</p>
            <p>✉️ info@cdl.lk</p>
        </div>

        <!-- RIGHT SIDE FORM -->
        <div class="contact-form">
            <form action="process_contact.php" method="POST">

                <div class="input-group">
                    <input type="text" name="name" required>
                    <label>Your Name</label>
                </div>

                <div class="input-group">
                    <input type="email" name="email" required>
                    <label>Your Email</label>
                </div>

                <div class="input-group">
                    <textarea name="message" required></textarea>
                    <label>Your Message</label>
                </div>

                <button type="submit">Send Message</button>

            </form>
        </div>

    </div>

</section>

<?php include 'footer.php'; ?>