<?php
/*
Template Name: Contact Page
*/
?>

<?php get_header(); ?>

<div class="container">
    <h1>Contact Us</h1>

    <div class="contact-content">
        <div class="contact-form">
            <?php if ( isset($_GET['success']) ) : ?>
                <div class="form-success">
                    <p>Your message has been sent successfully!</p>
                </div>
            <?php elseif ( isset($_GET['error']) ) : ?>
                <div class="form-error">
                    <p>Please fill in all fields correctly.</p>
                </div>
            <?php endif; ?>
            <form action="<?php echo esc_url( admin_url('admin-post.php') ); ?>" method="post">
                <input type="hidden" name="action" value="contact_form_submission">
                <label for="name">Name</label>
                <input type="text" name="name" id="name" required>

                <label for="email">Email</label>
                <input type="email" name="email" id="email" required>

                <label for="message">Message</label>
                <textarea name="message" id="message" rows="5" required></textarea>

                <button type="submit">Send Message</button>
            </form>
        </div>
        <div class="contact-info">
            <h3>Our Location</h3>
            <p>123 Main Street, Anytown, USA</p>

            <h3>Contact Details</h3>
            <p>Email: contact@example.com</p>
            <p>Phone: (123) 456-7890</p>
        </div>
    </div>
</div>

<?php get_footer(); ?>
