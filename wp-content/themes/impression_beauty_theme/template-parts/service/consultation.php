<?php
/**
 * Free consultation banner + enquiry form.
 * Used by the Service Page and Treatment Page templates. Reads the
 * service_cta_* fields of the current page, with the same defaults as before.
 */
$cta_badge         = get_field('service_cta_badge');
$cta_heading       = get_field('service_cta_heading');
$cta_text          = get_field('service_cta_text');
$cta_phone_text    = get_field('service_cta_phone_text');
$cta_phone_link    = get_field('service_cta_phone_link');
$cta_whatsapp_text = get_field('service_cta_whatsapp_text');
$cta_whatsapp_link = get_field('service_cta_whatsapp_link');
$cta_hours         = get_field('service_cta_hours');
?>
    <section class="py-5" id="consultation">
        <div class="container">
            <div class="consultation-banner">

                <div class="row align-items-center g-5">

                    <div class="col-lg-6 text-lg-start text-center">
                        <span class="badge-beauty-light mb-3 d-inline-block">
                            <?php echo esc_html($cta_badge ? $cta_badge : 'Get Started Today'); ?>
                        </span>
                        <h2 class="mb-3">
                            <?php echo esc_html($cta_heading ? $cta_heading : 'Book Your Free Consultation'); ?>
                        </h2>
                        <p class="mb-4" style="opacity:0.9">
                            <?php echo esc_html($cta_text ? $cta_text : 'Our friendly staff will be happy to answer your questions. Fill in the form or contact us directly — we will get back to you shortly.'); ?>
                        </p>
                        <div class="d-flex flex-wrap gap-3 justify-content-lg-start justify-content-center">
                            <a href="<?php echo esc_url($cta_phone_link ? $cta_phone_link : 'tel:+6563339093'); ?>"
                                class="btn btn-light rounded-pill px-4"
                                style="color:var(--primary); font-weight:600;">
                                <?php echo esc_html($cta_phone_text ? $cta_phone_text : '📞 +65 6333 9093'); ?>
                            </a>
                            <a href="<?php echo esc_url($cta_whatsapp_link ? $cta_whatsapp_link : 'https://wa.me/6598678787'); ?>"
                                target="_blank"
                                rel="noopener"
                                class="btn btn-outline-light rounded-pill px-4">
                                <?php echo esc_html($cta_whatsapp_text ? $cta_whatsapp_text : 'WhatsApp Us'); ?>
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <form class="consultation-form-wrap" method="post"
                            action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                            <?php impression_enquiry_notice(); ?>
                            <?php impression_enquiry_hidden_fields('consultation'); ?>
                            <input type="hidden" name="contact_treatment" value="<?php echo esc_attr(get_the_title()); ?>">

                            <div class="mb-3">
                                <input type="text" name="contact_name" required
                                    class="form-control consultation-input"
                                    placeholder="Your Name">
                            </div>
                            <div class="mb-3">
                                <input type="email" name="contact_email" required
                                    class="form-control consultation-input"
                                    placeholder="Email Address">
                            </div>
                            <div class="mb-3">
                                <input type="tel" name="contact_phone"
                                    class="form-control consultation-input"
                                    placeholder="Contact Number">
                            </div>
                            <button type="submit" class="btn btn-light w-100 consultation-submit">
                                Send Enquiry
                            </button>

                            <p class="mt-3 text-center" style="opacity:0.75; font-size:0.85rem;">
                                <?php echo esc_html($cta_hours ? $cta_hours : 'Operating Hours: Mon–Fri 11:30am–9:00pm • Sat & Sun 10:00am–6:00pm'); ?>
                            </p>

                        </form>
                    </div>

                </div>
            </div>
        </div>
    </section>
