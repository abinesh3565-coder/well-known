<?php include 'includes/header.php' ?>

<!--Start Contact Details One-->
<section class="contact-details-one">
    <div class="container">
        <div class="row">
            <!--Start Single Contact Details One-->
            <div class="col-xl-4 col-lg-4">
                <div class="contact-details-one__single">
                    <div class="contact-details-one__single-icon">
                        <span class="icon-chat"></span>
                    </div>
                    <div class="contact-details-one__single-text">
                        <h4><a href="tel:+917200221411">+91 72002 21411</a></h4>
                        <p>Call Anytime</p>
                    </div>
                </div>
            </div>
            <!--End Single Contact Details One-->

            <!--Start Single Contact Details One-->
            <div class="col-xl-4 col-lg-4">
                <div class="contact-details-one__single">
                    <div class="contact-details-one__single-icon">
                        <span class="icon-message-1"></span>
                    </div>
                    <div class="contact-details-one__single-text">
                        <h4><a href="mailto:info@mrcodershub.com">info@mrcodershub.com</a></h4>
                        <p>Send Email</p>
                    </div>
                </div>
            </div>
            <!--End Single Contact Details One-->

            <!--Start Single Contact Details One-->
            <div class="col-xl-4 col-lg-4">
                <div class="contact-details-one__single">
                    <div class="contact-details-one__single-icon">
                        <span class="icon-address"></span>
                    </div>
                    <div class="contact-details-one__single-text">
                        <h4>Kamarajar Nagar, Avadi</h4>
                        <p>Visit</p>
                    </div>
                </div>
            </div>
            <!--End Single Contact Details One-->
        </div>
    </div>
</section>
<!--End Contact Details One-->

<!--Contact Page Start-->
<section class="contact-page">
    <div class="container">
        <div class="row">
            <div class="col-xl-4 col-lg-4">
                <div class="contact-page__left">
                    <div class="section-title">
                        <span class="section-title__tagline">Send a Message</span>
                        <h2 class="section-title__title">We Always <br>Ready to Hear <br>From You</h2>
                    </div>
                </div>
            </div>
            <div class="col-xl-8 col-lg-8">
                <div class="contact-page__right">
                    <form action="mailer.php" class="comment-one__form contact-form-validated" novalidate="novalidate">
                        <div class="row">
                            <div class="col-xl-6 col-lg-6">
                                <div class="comment-form__input-box">
                                    <input type="text" placeholder="Your name" name="name">
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6">
                                <div class="comment-form__input-box">
                                    <input type="email" placeholder="Email address" name="email">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xl-6 col-lg-6">
                                <div class="comment-form__input-box">
                                    <input type="text" placeholder="Phone number" name="phone">
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6">
                                <div class="comment-form__input-box">
                                    <input type="text" placeholder="Subject" name="subject">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xl-12 col-lg-12">
                                <div class="comment-form__input-box">
                                    <textarea name="message" placeholder="Write message"></textarea>
                                </div>
                                <button type="submit" class="thm-btn comment-form__btn">Submit Form</button>
                            </div>
                        </div>
                    </form>

                    <div class="result"></div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--Contact Page End-->

<!--Contact Page Google Map Start-->
<section class="contact-page-google-map">
    <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3885.845568553148!2d80.09549!3d13.108968!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a5289ab2644ba59%3A0xca62b190befdbd97!2sMR%20CODERS%20HUB!5e0!3m2!1sen!2sin!4v1748404592797!5m2!1sen!2sin"
        class="contact-page-google-map__one" allowfullscreen></iframe>
</section>
<!--Contact Page Google Map End-->






<?php include 'includes/footer.php' ?>