<?php include("header.php"); ?>
<div class="innerBanner">
	<picture>
		<img src="images/inner-banner.jpg" alt="" class="img-fluid">
	</picture>
	<div class="container">
		<div class="text-center">
			<span class="innerTitle">Contact Us</span>
		</div>
	</div>
</div>

<section class="innerPage pPad contactPage">
	<div class="container">
		<div class="head text-center">
			<h1>Contact Info</h1>
		</div>
		<div class="contacyDEtails">
			<div class="row justify-content-center">
				<div class="col-lg-4 col-md-6">
					<div class="ctBx">
						<picture><img src="images/location-icon.png" alt="" class="img-fluid"></picture>
						<h2>Location</h2>
						<p>Baltimore, MD, USA Kathmandu, Nepal</p>
					</div>
				</div>
				<div class="col-lg-4 col-md-6">
					<div class="ctBx">
						<picture><img src="images/mail-icon.png" alt="" class="img-fluid"></picture>
						<h2>Email</h2>
						<a href="mailto:basnyat@aisenseusa.com">basnyat@aisenseusa.com</a>
					</div>
				</div>
				<div class="col-lg-4 col-md-6">
					<div class="ctBx border-0">
						<picture><img src="images/phone-call-icon.png" alt="" class="img-fluid"></picture>
						<h2>Call Us</h2>
						<a href="tel:+01 240 444 2669">+01 240 444 2669</a>
					</div>
				</div>
			</div>
		</div>
		<div class="row align-items-center">
			<div class="col-lg-6 text-center">
				<span class="ctTT2">Contact now</span>
				<h2>Leave A Message</h2>

				<ul class="headSocial">
                  <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
                  <li><a href="#"><i class="fa-brands fa-x-twitter"></i></a></li>
                </ul>

			</div>
			<div class="col-lg-6">
				<div class="contactForm">
					<form>
						<div class="row wow fadeIn" data-wow-duration="0.5s" data-wow-delay="0.5s">
							<div class="col-lg-6">
								<div class="form-group mb-3">
									<div class="form-floating">
									  <input type="text" class="form-control" id="floatingInput" placeholder="">
									  <label for="floatingInput">Your Name</label>
									</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="form-group mb-3">
									<div class="form-floating">
									  <input type="email" class="form-control" id="floatingInput" placeholder="">
									  <label for="floatingInput">Your Email</label>
									</div>
								</div>
							</div>
							<div class="col-lg-12">
								<div class="form-group mb-3">
									<div class="form-floating">
									  <input type="text" class="form-control" id="floatingInput" placeholder="">
									  <label for="floatingInput">Subject</label>
									</div>
								</div>
							</div>
							<div class="col-lg-12">
								<div class="form-floating mb-3">
								 	<textarea class="form-control" placeholder="Leave a comment here" id="floatingTextarea2" style="height: 100px"></textarea>
									<label for="floatingTextarea2">Message</label>
								</div>
							</div>
							<div class="col-lg-12 mb-3">
								<div class="form-group">
									<input type="submit" class="submitBtn" value="Submit">
								</div>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</section>

<?php include("footer.php"); ?>