<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <link rel="icon" type="image/svg+xml" href="/vite.svg" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Shipping Policy - Belzzo</title>
    <style>
      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
      }

      :root {
        font-family: Inter, system-ui, Avenir, Helvetica, Arial, sans-serif;
        line-height: 1.5;
        font-weight: 400;
        text-rendering: optimizeLegibility;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
      }

      body {
        min-height: 100vh;
        background-color: #f5f5f5;
        color: #333;
      }

      .container {
        max-width: 900px;
        margin: 0 auto;
        padding: 2rem;
        background-color: white;
        min-height: 100vh;
      }

      header {
        text-align: center;
        padding: 2rem 0;
        border-bottom: 2px solid #e0e0e0;
        margin-bottom: 2rem;
      }

      header h1 {
        font-size: 2.5rem;
        margin-bottom: 0.5rem;
        color: #2c3e50;
      }

      .last-updated {
        font-size: 0.875rem;
        color: #888;
      }

      section {
        margin-bottom: 2.5rem;
      }

      h2 {
        font-size: 1.75rem;
        margin-bottom: 1rem;
        color: #34495e;
        margin-top: 2rem;
      }

      p {
        font-size: 1rem;
        color: #666;
        line-height: 1.8;
        margin-bottom: 1rem;
      }

      ul {
        margin-left: 2rem;
        margin-bottom: 1rem;
      }

      li {
        font-size: 1rem;
        color: #666;
        line-height: 1.8;
        margin-bottom: 0.5rem;
      }

      footer {
        text-align: center;
        padding: 2rem 0;
        border-top: 2px solid #e0e0e0;
        margin-top: 3rem;
      }

      footer a {
        color: #3498db;
        text-decoration: none;
        margin: 0 1rem;
        font-weight: 500;
        transition: color 0.3s ease;
      }

      footer a:hover {
        color: #2980b9;
        text-decoration: underline;
      }

      @media (max-width: 768px) {
        .container {
          padding: 1rem;
        }

        header h1 {
          font-size: 2rem;
        }

        h2 {
          font-size: 1.5rem;
        }
      }
    </style>
  </head>

  <body>
    <div class="container">
      <header>
        <h1>Shipping Policy</h1>
        <p class="last-updated">Last Updated: October 30, 2025</p>
      </header>

      <main class="content">
        <section>
          <h2>1. General Information</h2>
          <p>At Belzzo, we aim to deliver your products safely and on time. This Shipping Policy outlines our shipping terms, estimated delivery timelines, and other important details related to the shipment of your orders.</p>
        </section>

        <section>
          <h2>2. Shipping Coverage</h2>
          <p>We currently ship across India through our trusted logistics partners, including Shiprocket and other courier networks. Delivery to remote or rural areas may take additional time or be subject to limited availability.</p>
        </section>

        <section>
          <h2>3. Processing Time</h2>
          <p>Orders are typically processed within <strong>1–2 business days</strong> after payment confirmation. Orders placed on weekends or public holidays will be processed on the next working day.</p>
        </section>

        <section>
          <h2>4. Shipping Time and Delivery</h2>
          <ul>
            <li><strong>Standard Delivery:</strong> 5–7 business days</li>
            <li><strong>Express Delivery:</strong> 2–3 business days (available in select locations)</li>
          </ul>
          <p>Delivery timelines may vary based on your location, product availability, and courier constraints. You will receive an email or SMS with tracking details once your order is shipped.</p>
        </section>

        <section>
          <h2>5. Shipping Charges</h2>
          <p>Shipping charges are calculated at checkout based on the delivery location, product weight, and shipping method. From time to time, Belzzo may offer free shipping promotions or discounts.</p>
        </section>

        <section>
          <h2>6. Order Tracking</h2>
          <p>Once your order has been shipped, you will receive a tracking number via email or SMS. You can track your shipment directly through the courier partner’s website or from your Belzzo account under “My Orders.”</p>
        </section>

        <section>
          <h2>7. Delays and Exceptions</h2>
          <p>While we strive to ensure timely delivery, unforeseen circumstances like weather conditions, courier delays, or strikes may impact delivery schedules. Belzzo is not responsible for delays beyond our control.</p>
        </section>

        <section>
          <h2>8. Undeliverable or Returned Packages</h2>
          <p>If an order is returned due to an incorrect address, failed delivery attempts, or non-collection by the customer, additional shipping fees may apply for re-delivery.</p>
        </section>

        <section>
          <h2>9. International Shipping</h2>
          <p>Currently, we do not offer international shipping. This policy may change in the future, and updates will be reflected on this page.</p>
        </section>

        <section>
          <h2>10. Damaged or Missing Items</h2>
          <p>If your order arrives damaged or with missing items, please contact us within <strong>48 hours of delivery</strong> at <strong>{{ $SiteSettings->email_1 ?? 'belzzollp@gmail.com' }}</strong> with photos of the package and items received. We will investigate and resolve the issue promptly.</p>
        </section>

        <section>
          <h2>11. Contact Us</h2>
          <p>If you have any questions about our Shipping Policy, please reach out to us:</p>
          <p>
            Email: <strong>{{ $SiteSettings->email_1 ?? 'belzzollp@gmail.com' }}</strong><br />
            Phone: <strong>{{ $SiteSettings->contact_1 ?? '9909777951' }}</strong><br />
            Address: <strong>{{ $SiteSettings->address ?? '2, Rudram Skyview, Gota, Sola Police Station, Ahmedabad' }}</strong>
          </p>
        </section>
      </main>

      <footer>
        <a href="{{ route('home') }}">Back to Home</a>
       
        <a href="{{ route('cancellation') }}">Cancellation & Refund Policy</a>
        <a href="{{ route('privacy') }}">Privacy Policy</a>
      </footer>
    </div>
  </body>
</html>
