<?php /* Epic 5: Contact — relies on $errors and $old from index.php */ ?>
<section class="section" id="contact">
    <div class="wrap contact-grid">
        <div class="contact-intro">
            <h2>Talk to us about your shop</h2>
            <p>Tell us what you sell and how busy it gets. We'll show you QuickPOS running on a setup like yours — no sales pitch, no card required.</p>
            <ul class="contact-points">
                <li>A real demo on your kind of counter</li>
                <li>Answers on hardware and migration</li>
                <li>A straight quote, same day</li>
            </ul>
        </div>

        <div class="contact-card">
            <?php if ($errors): ?>
                <div class="form-alert" role="alert">
                    Please fix the highlighted fields and try again.
                </div>
            <?php endif; ?>

            <form class="contact-form" method="post" action="index.php#contact" novalidate>
                <div class="field">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" value="<?= e($old['name']) ?>"
                           autocomplete="name" aria-describedby="err-name"
                           <?= isset($errors['name']) ? 'aria-invalid="true"' : '' ?>>
                    <?php if (isset($errors['name'])): ?>
                        <p class="field-error" id="err-name"><?= e($errors['name']) ?></p>
                    <?php endif; ?>
                </div>

                <div class="field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?= e($old['email']) ?>"
                           autocomplete="email" aria-describedby="err-email"
                           <?= isset($errors['email']) ? 'aria-invalid="true"' : '' ?>>
                    <?php if (isset($errors['email'])): ?>
                        <p class="field-error" id="err-email"><?= e($errors['email']) ?></p>
                    <?php endif; ?>
                </div>

                <div class="field">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" rows="4" aria-describedby="err-message"
                              <?= isset($errors['message']) ? 'aria-invalid="true"' : '' ?>><?= e($old['message']) ?></textarea>
                    <?php if (isset($errors['message'])): ?>
                        <p class="field-error" id="err-message"><?= e($errors['message']) ?></p>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Send message</button>
                <p class="form-note">This demo doesn't send real email or store your details.</p>
            </form>
        </div>
    </div>
</section>
