<?php include './partials/header.php';
?>

<!-- header section ends -->

<div class="container5">
    <h1>Contact Us</h1>
    <p>Have a question or just want to say hello? We'd love to hear from you!</p>

    <a href="./privacy_policy.php" class="btn-light">Our Privacy Policy</a>
    <form action="./contact_logic.php" method="post" class="contact-form">
        <?php if (isset($_SESSION['contact'])) : ?>
            <div>
                <p>
                    <?= $_SESSION['contact'];
                    unset($_SESSION['contact']); ?>
                </p>
            </div>
        <?php elseif (isset($_SESSION['contact-success'])) : ?>
            <div>
                <p>
                    <?= $_SESSION['contact-success'];
                    unset($_SESSION['contact-success']); ?>
                </p>
            </div>
        <?php endif ?>
        <label for="subject">Subject:</label>
        <input id="subject" name="subject" required>

        <label for="description">Your Message:</label>
        <textarea id="description" name="description" rows="5" required></textarea>

        <button type="submit" name="submit">Send Message</button>
    </form>
</div>


<!-- Footer start here -->
<?php include './partials/footer.php'; ?>