<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('styles/homepage.css') }}">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
  <title>Home Page</title>
</head>

<body>

  <div class="bg-color">
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
      <div class="container-fluid">

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">

          <div class="navbar-nav me-auto">
            <img src="{{ asset('images/logo.jpg') }}" alt = "Logo">
            <h6 class="mb-0">CebuTech Innovations</h6>
          </div>

          <ul class="navbar-nav">

            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle active" href="#" data-bs-toggle="dropdown">
                Products
              </a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="#">Product 1</a></li>
                <li><a class="dropdown-item" href="#">Product 2</a></li>
              </ul>
            </li>

            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle active" href="#" data-bs-toggle="dropdown">
                Services
              </a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="#">Service 1</a></li>
                <li><a class="dropdown-item" href="#">Service 2</a></li>
              </ul>
            </li>

            <li class="nav-item"><a class="nav-link active" href="#">About Us</a></li>
            <li class="nav-item"><a class="nav-link active" href="#">Blog</a></li>
            <li class="nav-item"><button class="nav-link active">Contact Us</button></li>

          </ul>
        </div>
      </div>
    </nav>

    <section class="innovation">
      <div class="innovation-wrapper">

        <div class="innovation-card">
          <h2>CubeTech Innovations</h2>
          <h5>Shaping Tomorrow’s Digital Solutions Today</h5>

          <p>
            CubeTech Innovations is a technology company focused on creating
            cutting-edge solutions that drive progress and transform ideas into
            reality. We provide scalable, efficient solutions to help businesses
            stay ahead in a rapidly evolving digital landscape.
          </p>

          <div class="innovation-actions">
            <button class="btn-contact btn-primary">CONTACT US</button>
            <button class="btn-read btn-outline-secondary">READ MORE</button>
          </div>
        </div>
      </div>
    </section>

    <section class="stats-section">
      <div class="stats-wrapper">

        <div class="stat">
          <h2>100+</h2>
          <p>Skilled software experts ready to innovate</p>
        </div>

        <div class="stat">
          <h2>100+</h2>
          <p>Successful projects delivered across multiple industries</p>
        </div>

        <div class="stat">
          <h2>100+</h2>
          <p>Trusted clients gaining value from proven expertise</p>
        </div>

        <div class="stat">
          <h2>under 5%</h2>
          <p>Developer turnover rate consistently upheld</p>
        </div>

      </div>
    </section>

    <section class="snapserve-section">
      <div class="container snapserve-wrapper">

        <div class="snapserve-text">
          <h5>Discovering <span class="text-primary">"SnapServe"</span></h5>
          <h3>Taking Your Restaurant Online in Minutes</h3>
          <p>
            Eliminate the hassle of reprinting menus, reduce order errors, and speed up kitchen operations.
            With SnapServe QR code menu, easily integrate a seamless online ordering system into your restaurant,
            offering a faster and more enjoyable dining experience for your customers.
          </p>
          <p>
            Streamline dining with SnapServe—reduce waste, improve accuracy, and grow your business.
          </p>
          <button>Request Demo</button>
        </div>

        <div class="snapserve-image">
          <img src="{{ asset('images\image2.jpg') }}" alt="SnapServe QR code">
        </div>
      </div>

      <div class="container snapserve-wrapper2">
        <div class="snapserve-image">
          <img src="{{ asset('images\image3.jpg') }}" alt="SnapServe QR code">
        </div>

        <div class="snapserve-text">
          <p>
            SnapServe offers a powerful subscription service with a range of options tailored to meet your needs!
          </p>
          <p>
            Our basic subscription includes one menu and ordering service, allowing you to access essential features at
            an
            affordable price. You can utilize the basic plan without any obligation to upgrade, and your QR code will
            remain
            active at all times.
          </p>
          <p>
            With our service, you can receive unlimited dine-in, delivery, and takeaway orders under this plan.
          </p>
          <a href="#">More about our products -></a>
        </div>
      </div>

    </section>

  </div>

  <section class="pages">

    <div class="container py-5">

      <h5 class="text-center mb-5 text-primary fw-bold">
        We’re CubeTech
      </h5>

      <div class="row align-items-start">

        <div class="col-md-6 mb-4">
          <div class="image-grid">
            <img src="{{ asset('images\image4.jpg') }}" alt="">
            <img src="{{ asset('images\image5.jpg') }}" alt="">
            <img src="{{ asset('images\image6.jpg') }}" alt="">
            <img src="{{ asset('images\image7.jpg') }}" alt="">
          </div>
        </div>

        <div class="col-md-6">
          <p>
            We’re a passionate and innovative team based in Cebu, Philippines, dedicated to delivering exceptional
            products
            that our customers love and rely on. At CubeTech, we pride ourselves on our collaborative culture, fostering
            an
            environment where creativity thrives and every voice matters.
          </p>

          <p>
            Together, we strive for excellence in everything we do, ensuring that we exceed expectations
            and make a positive impact in our community.
          </p>

          <p>
            CubeTech is all about crafting software solutions that meet client needs and drive growth.
            We’re focused on building secure, user-friendly tools that add value—no hidden costs,
            just straightforward solutions.
          </p>
        </div>

      </div>

      <div class="row mt-5">
        <div class="col-md-6">
          <h5 class="text-primary fw-bold">Our Mission</h5>
          <p>
            Empower businesses every day by providing innovative software solutions
            that drive growth and unlock their full potential.
          </p>
        </div>

        <div class="col-md-6">
          <h5 class="text-primary fw-bold">Our Vision</h5>
          <p>
            CubeTech delivers innovative, secure, and user-friendly software tailored to client needs. We focus on
            transparency,
            efficiency, and long-term partnerships, empowering growth with reliable solutions that boost productivity.
          </p>
        </div>
      </div>

    </div>

    <div class="container">
      <div id="teamCarousel" class="teamCarousel carousel slide" data-bs-ride="carousel">

        <div class="carousel-inner">

          <div class="carousel-item active">
            <div class="row justify-content-start">
              <div class="col-md-3 text-center">
                <div class="team-card">
                  <img src="{{ asset('images\boy1.jpg') }}" alt="Sadik Rahman">
                  <h6>Sadik Rahman</h6>
                  <p class="text-primary">DIRECTOR</p>
                </div>
              </div>
              <div class="col-md-3 text-center">
                <div class="team-card">
                  <img src="{{ asset('images\girl1.jpg') }}" alt="Cherry White">
                  <h6>Cherry White</h6>
                  <p class="text-primary">SALES AND MARKETING</p>
                </div>
              </div>
              <div class="col-md-3 text-center">
                <div class="team-card">
                  <img src="{{ asset('images\girl1.jpg') }}" alt="Cherry White">
                  <h6>Cherry White</h6>
                  <p class="text-primary">SALES AND MARKETING</p>
                </div>
              </div>
              <div class="col-md-3 text-center">
                <div class="team-card">
                  <img src="{{ asset('images\girl1.jpg') }}" alt="Cherry White">
                  <h6>Cherry White</h6>
                  <p class="text-primary">SALES AND MARKETING</p>
                </div>
              </div>
            </div>
          </div>

          <div class="carousel-item">
            <div class="row justify-content-center">
              <div class="col-md-3 text-center">
                <div class="team-card">
                  <img src="{{ asset('images\girl2.jpg') }}" alt="Angeline Yap">
                  <h6>Angeline Yap</h6>
                  <p class="text-primary">FINANCE MANAGER</p>
                </div>
              </div>
              <div class="col-md-3 text-center">
                <div class="team-card">
                  <img src="{{ asset('images\boy2.jpg') }}" alt="Denver Son">
                  <h6>Denver Son</h6>
                  <p class="text-primary">FULL-STACK DEVELOPER</p>
                </div>
              </div>
              <div class="col-md-3 text-center">
                <div class="team-card">
                  <img src="{{ asset('images\boy2.jpg') }}" alt="Denver Son">
                  <h6>Denver Son</h6>
                  <p class="text-primary">FULL-STACK DEVELOPER</p>
                </div>
              </div>
              <div class="col-md-3 text-center">
                <div class="team-card">
                  <img src="{{ asset('images\boy2.jpg') }}" alt="Denver Son">
                  <h6>Denver Son</h6>
                  <p class="text-primary">FULL-STACK DEVELOPER</p>
                </div>
              </div>
            </div>
          </div>

        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#teamCarousel" data-bs-slide="prev">
          <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#teamCarousel" data-bs-slide="next">
          <span class="carousel-control-next-icon"></span>
        </button>

      </div>
    </div>

    <div class="carousel-page-indicator text-center mt-3">
      <span class="dot active" data-page="0"></span>
      <span class="dot" data-page="1"></span>
    </div>

  </section>

  <div class="bg-color">
    <section class="experience-section">
      <div class="col-md-9 mx-auto text-center">
        <h5 class="text-primary fw-bold">Experience it firsthand and discover true value</h5>
        <p>
          See how our solution delivers real-world benefits, designed to meet your unique needs, enhance efficiency,
          and exceed your expectations every step of the way.
        </p>

        <div class="comments-wrapper">

          <div class="comment">
            <img src="{{ asset('images/anne.jpg') }}" alt="Anne Curtis">
            <h2>Anne Curtis</h2>
            <h6>CEO @ WASHO WASHO LTD.</h6>
            <p>"Don't walk behind me; I may not lead. Don't walk in front of me; I may not follow.
              Just walk beside me and be my friend."</p>
          </div>

          <div class="comment">
            <img src="{{ asset('images/kim.jpg') }}" alt="Kim Sam Son">
            <h2>Kim Sam Son</h2>
            <h6>MARKETING @ WADIRI WADIDTO INC.</h6>
            <p>"The pessimist complains about the wind; the optimist expects it to change; the realist adjusts the
              sails."</p>
          </div>

          <div class="comment-korean">
            <img src="{{ asset('images/kimsohyun.jpg') }}" alt="Kim Soo-Hyun">
            <h2>Kim Soo-Hyun</h2>
            <h6>CFO @ WADIRI WADIDTO INC..</h6>
            <p>"길이 닿는 곳으로 가지 말고, 길이 없는 곳으로 가서 흔적을 남겨라."</p>
          </div>

        </div>
      </div>
    </section>

    <section class="partnership-section">
      <div class="col-md-9 mx-auto text-center">
        <h5 class="text-primary fw-bold">We are here for you</h5>
        <p>
          For further questions, including partnership opportunities
        </p>
        <div class="form-wrapper">
          <form id="contactForm" action = "{{ route('send.email') }}" method="POST">
            @csrf
            <div class="form-row">
              <div class="form-group">
                <label for="fullName">Full Name</label>
                <input type="text" id="fullName" name="full_name" required>
              </div>
              <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
              </div>
            </div>

            <div class="form-group">
              <label for="helpTopic">What can we help you with?</label>
              <input class="help" type="text" id="helpTopic" name="help_topic"
                placeholder="Describe your problem in at least 250 characters" required>
            </div>

            <button type="submit" class="btn-send">Send Message</button>
          </form>
        </div>

    </section>
  </div>

  <footer class="footer-section">
  <div class="container">
<div class="row align-items-start footer-row tight-footer">

      <div class="col-md-3 mb-2">
        <h6 class="fw-bold">CubeTech Innovations © 2024</h6>

        <div class="mb-3 social-icons">
          <a href="#" class="me-2 text-dark"><img src = "{{ asset('images/facebook.png') }}" alt = "Facebook"><i class="bi bi-facebook"></i></a>
          <a href="#" class="me-2 text-dark"><img src = "{{ asset('images/linkedin.png') }}" alt = "Linkedin"><i class="bi bi-linkedin"></i></a>
          <a href="#" class="text-dark"><img src = "{{ asset('images/instagram.png') }}" alt = "Instagram"><i class="bi bi-instagram"></i></a>
        </div>

        <div class="d-flex">
          <input type="email" class="form-control me-2" placeholder="Email">
          <button class="subscribe-btn btn-primary">SUBSCRIBE</button>
        </div>
      </div>

  <div class="col-md-2 mb-2">
    <h6 class="fw-bold">Company</h6>
    <ul class="list-unstyled">
      <li><a href="#">About Us</a></li>
      <li><a href="#">Privacy Policy</a></li>
      <li><a href="#">Terms and Conditions</a></li>
    </ul>
  </div>

  <div class="col-md-2 mb-2">
    <h6 class="fw-bold">Products</h6>
    <ul class="list-unstyled">
      <li><a href="#">SnapServe</a></li>
    </ul>
  </div>

  <div class="col-md-2 mb-2">
    <h6 class="fw-bold">Services</h6>
    <ul class="list-unstyled">
      <li><a href="#">Barcode Generator</a></li>
      <li><a href="#">QR Code Generator</a></li>
      <li><a href="#">Job Search</a></li>
    </ul>
  </div>


    </div>
  </div>
</footer>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const carousel = document.getElementById('teamCarousel');
      const prevBtn = carousel.querySelector('.carousel-control-prev');
      const nextBtn = carousel.querySelector('.carousel-control-next');
      const dots = document.querySelectorAll('.carousel-page-indicator .dot');

      function updateControls() {
        const activeItem = carousel.querySelector('.carousel-item.active');
        const items = carousel.querySelectorAll('.carousel-item');
        const index = [...items].indexOf(activeItem);

        prevBtn.style.display = index === 0 ? 'none' : 'block';
        nextBtn.style.display = index === items.length - 1 ? 'none' : 'block';

        dots.forEach((dot, i) => dot.classList.toggle('active', i === index));
      }

      carousel.addEventListener('slid.bs.carousel', updateControls);

      dots.forEach(dot => {
        dot.addEventListener('click', function () {
          const page = parseInt(this.getAttribute('data-page'));
          const bsCarousel = bootstrap.Carousel.getInstance(carousel);
          bsCarousel.to(page);
        });
      });

      updateControls();
    });
  </script>


</body>

</html>