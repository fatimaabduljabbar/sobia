<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>About Us - Law Firm</title>
  <!-- Bootstrap CSS -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
    rel="stylesheet"
  />
  <style>
    body {
      background: #f9fafb;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      color: #212529;
      line-height: 1.6;
    }
    .hero-section {
      background: linear-gradient(90deg, #0d3b66, #144d78);
      color: white;
      padding: 80px 15px;
      text-align: center;
    }
    .hero-section h1 {
      font-weight: 700;
      font-size: 3.5rem;
      margin-bottom: 15px;
      letter-spacing: 1.2px;
    }
    .hero-section p {
      font-size: 1.25rem;
      font-weight: 300;
      max-width: 700px;
      margin: 0 auto;
    }
    .section {
      padding: 60px 15px;
    }
    .section h2 {
      color: #0d3b66;
      font-weight: 700;
      margin-bottom: 30px;
      letter-spacing: 0.5px;
    }
    .section p {
      font-size: 1.1rem;
      max-width: 900px;
      margin-bottom: 1.3rem;
    }
    .team-member {
      background: white;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgb(0 0 0 / 0.1);
      padding: 25px;
      margin-bottom: 30px;
      transition: transform 0.3s ease;
      text-align: center;
    }
    .team-member:hover {
      transform: translateY(-8px);
      box-shadow: 0 8px 25px rgb(0 0 0 / 0.15);
    }
    .team-member img {
      width: 140px;
      height: 140px;
      object-fit: cover;
      border-radius: 50%;
      margin-bottom: 15px;
      border: 3px solid #0d3b66;
    }
    .team-member h5 {
      font-weight: 700;
      color: #144d78;
      margin-bottom: 5px;
    }
    .team-member p.position {
      font-style: italic;
      color: #666;
      margin-bottom: 15px;
      font-size: 0.95rem;
    }
    .values-list {
      max-width: 900px;
      margin: 0 auto;
      list-style-type: none;
      padding-left: 0;
    }
    .values-list li {
      font-size: 1.1rem;
      margin-bottom: 15px;
      padding-left: 30px;
      position: relative;
      color: #0d3b66;
    }
    .values-list li::before {
      content: "✓";
      position: absolute;
      left: 0;
      top: 2px;
      color: #144d78;
      font-weight: bold;
      font-size: 1.3rem;
      line-height: 1;
    }
    footer {
      background: #0d3b66;
      color: white;
      text-align: center;
      padding: 20px 15px;
      margin-top: 60px;
      font-size: 0.9rem;
    }
  </style>
</head>
<body>
  <!-- Hero Banner -->
  <section class="hero-section">
    <div class="container">
      <h1>About Our Law Firm</h1>
      <p>Committed to justice, integrity, and excellence. Discover our story, mission, and the passionate team dedicated to serving your legal needs.</p>
    </div>
  </section>

  <main>
    <!-- Our History -->
    <section class="section bg-white">
      <div class="container">
        <h2>Our History</h2>
        <p>
          Founded in 1998, our law firm has grown from a small practice to a respected institution known for its unwavering commitment to client success.
          Over the past two decades, we have built a reputation for excellence, ethical practice, and personalized attention.
        </p>
        <p>
          Our experienced attorneys have successfully handled thousands of cases across multiple legal disciplines — including corporate law, civil litigation, family law, and criminal defense. 
          We continually adapt to the changing legal landscape to provide the most effective strategies and results for our clients.
        </p>
      </div>
    </section>

    <!-- Our Mission -->
    <section class="section">
      <div class="container">
        <h2>Our Mission</h2>
        <p>
          Our mission is to provide professional, compassionate, and expert legal services to individuals and businesses alike.
          We believe in fighting for justice, protecting rights, and ensuring our clients receive the best possible outcomes.
        </p>
        <p>
          Transparency, integrity, and dedication form the foundation of every case we undertake. 
          We strive to empower our clients with knowledge and guidance throughout their legal journey.
        </p>
      </div>
    </section>

    <!-- Meet Our Team -->
    <section class="section bg-white">
      <div class="container">
        <h2>Meet Our Expert Team</h2>
        <div class="row">
          <!-- Team Member 1 -->
          <div class="col-md-4">
            <div class="team-member">
              <img src="https://randomuser.me/api/portraits/men/75.jpg" alt="John Doe" />
              <h5>John Doe</h5>
              <p class="position">Senior Partner</p>
              <p>John has over 25 years of experience in corporate law and litigation, leading complex cases with a strategic approach and dedication.</p>
            </div>
          </div>

          <!-- Team Member 2 -->
          <div class="col-md-4">
            <div class="team-member">
              <img src="https://randomuser.me/api/portraits/women/65.jpg" alt="Jane Smith" />
              <h5>Jane Smith</h5>
              <p class="position">Lead Family Law Attorney</p>
              <p>Jane specializes in family law with a compassionate approach, helping clients through sensitive situations with clarity and care.</p>
            </div>
          </div>

          <!-- Team Member 3 -->
          <div class="col-md-4">
            <div class="team-member">
              <img src="https://randomuser.me/api/portraits/men/60.jpg" alt="Michael Lee" />
              <p class="position">Criminal Defense Specialist</p>
              <h5>Michael Lee</h5>
              <p>Michael is a fierce advocate in criminal defense cases, known for his thorough preparation and aggressive courtroom tactics.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Our Core Values -->
    <section class="section">
      <div class="container">
        <h2>Our Core Values</h2>
        <ul class="values-list">
          <li>Integrity and Ethical Practice</li>
          <li>Client-Centered Service</li>
          <li>Transparency and Clear Communication</li>
          <li>Professional Excellence</li>
          <li>Continuous Learning and Innovation</li>
          <li>Respect and Empathy</li>
        </ul>
      </div>
    </section>
  </main>

  <footer>
    &copy; 2025 Law Firm. All rights reserved.
  </footer>

  <!-- Bootstrap JS Bundle with Popper -->
  <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"
  ></script>
</body>
</html>
