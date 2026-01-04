<!-- FOOTER START -->
<footer class="footer">
  <div class="footer-container">
    <!-- Logo & About -->
    <div class="footer-section about">
      <img src="logo.png" alt="Website Logo" class="footer-logo">
      <p>We bring you the best content, updates, and services. Stay connected and enjoy a smooth experience on all devices!</p>
    </div>

    <!-- Quick Links -->
    <div class="footer-section links">
      <h3>Quick Links</h3>
      <ul>
        <li><a href="#">Home</a></li>
        <li><a href="#">Services</a></li>
        <li><a href="#">Blog</a></li>
        <li><a href="#">Contact</a></li>
        <li><a href="#">About Us</a></li>
      </ul>
    </div>

    <!-- Social Logos -->
    <div class="footer-section social">
      <h3>Follow Us</h3>
      <div class="social-icons">
        <a href="#"><img src="facebook.png" alt="Facebook"></a>
        <a href="#"><img src="twitter.png" alt="Twitter"></a>
        <a href="#"><img src="instagram.png" alt="Instagram"></a>
        <a href="#"><img src="linkedin.png" alt="LinkedIn"></a>
      </div>
    </div>
  </div>

  <!-- Bottom Text -->
  <div class="footer-bottom">
    <p>© 2026 YourWebsite. All Rights Reserved.</p>
  </div>
</footer>

<!-- FOOTER END -->

<style>
/* FOOTER BASE */
.footer {
  background: linear-gradient(135deg, #db5203ff, #dd6401ff);
  color: #fff;
  font-family: 'Arial', sans-serif;
  padding: 50px 20px 20px;
  position: relative;
  overflow: hidden;
}

.footer-container {
  display: flex;
  flex-wrap: wrap;
  justify-content: space-between;
  max-width: 1200px;
  margin: auto;
  gap: 30px;
}

.footer-section {
  flex: 1 1 250px;
}

.footer-logo {
  width: 120px;
  transition: transform 0.5s ease;
}

.footer-logo:hover {
  transform: rotate(-10deg) scale(1.1);
}

.footer-section h3 {
  margin-bottom: 20px;
  font-size: 20px;
  border-bottom: 2px solid #ff6347;
  display: inline-block;
  padding-bottom: 5px;
  animation: fadeInUp 1s ease;
}

.footer-section p {
  line-height: 1.6;
  animation: fadeInUp 1.2s ease;
}

.footer-section ul {
  list-style: none;
  padding: 0;
}

.footer-section ul li {
  margin-bottom: 10px;
  animation: fadeInUp 1.4s ease;
}

.footer-section ul li a {
  color: #fff;
  text-decoration: none;
  transition: color 0.3s;
}

.footer-section ul li a:hover {
  color: #ff6347;
}

.social-icons a {
  margin-right: 15px;
  display: inline-block;
  transition: transform 0.3s ease;
}

.social-icons a img {
  width: 35px;
}

.social-icons a:hover {
  transform: scale(1.2) rotate(10deg);
}

.footer-bottom {
  text-align: center;
  padding: 15px 0;
  border-top: 1px solid #444;
  margin-top: 30px;
  animation: fadeIn 1s ease;
}

/* RESPONSIVE */
@media (max-width: 900px) {
  .footer-container {
    flex-direction: column;
    align-items: center;
    text-align: center;
  }

  .footer-section {
    margin-bottom: 30px;
  }
}

/* ANIMATIONS */
@keyframes fadeInUp {
  0% { opacity: 0; transform: translateY(20px);}
  100% { opacity: 1; transform: translateY(0);}
}

@keyframes fadeIn {
  0% { opacity: 0;}
  100% { opacity: 1;}
}
</style>
