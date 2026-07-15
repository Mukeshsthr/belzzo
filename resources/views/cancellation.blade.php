<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <link rel="icon" type="image/svg+xml" href="/vite.svg" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Cancellation & Refund Policy - Belzzo</title>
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
        <h1>Cancellation & Refund Policy</h1>
        <p class="last-updated">Last Updated: October 30, 2025</p>
      </header>

      <main class="content">
        <section>
          <h2>1. Order Cancellation</h2>
          <p>At Belzzo, we understand that sometimes you may need to cancel an order. Orders can be cancelled before they are shipped. Once your order has been dispatched, it cannot be cancelled.</p>
          <ul>
            <li>If you wish to cancel an order, please contact us immediately at <strong>{{ $SiteSettings->email_1 ?? 'belzzollp@gmail.com' }}</strong> or call <strong>{{ $SiteSettings->contact_1 ?? '9909777951' }}</strong>.</li>
            <li>Once the cancellation request is approved, the order will be cancelled, and a confirmation email will be sent to you.</li>
          </ul>
        </section>

        <section>
          <h2>2. Cancellation by Belzzo</h2>
          <p>Belzzo reserves the right to cancel any order for reasons including but not limited to:</p>
          <ul>
            <li>Product out of stock or discontinued</li>
            <li>Pricing or technical errors</li>
            <li>Payment issues or suspected fraudulent transactions</li>
            <li>Incomplete or invalid shipping details</li>
          </ul>
          <p>In such cases, you will be notified via email, and the paid amount (if any) will be refunded within 5-7 business days.</p>
        </section>

        <section>
          <h2>3. Refund Policy</h2>
          <p>Refunds are applicable only for eligible cancellations or returns as per our return policy. Once your return or cancellation is approved, the refund will be processed to your original payment method within <strong>7-10 business days</strong>.</p>
          <ul>
            <li>Refund timelines may vary based on your bank or payment provider.</li>
            <li>Shipping or handling charges are non-refundable unless the return is due to a product defect or error on our part.</li>
          </ul>
        </section>

        <section>
          <h2>4. Non-Refundable Items</h2>
          <p>Refunds will not be issued for:</p>
          <ul>
            <li>Used or damaged items not due to our error</li>
            <li>Customized or personalized products</li>
            <li>Products sold under "Final Sale" or "Clearance" categories</li>
          </ul>
        </section>

        <section>
          <h2>5. Return Shipping</h2>
          <p>If you are returning a product for a refund, you may be responsible for return shipping costs unless the return is due to a product defect or incorrect item received.</p>
        </section>

        <section>
          <h2>6. How to Request a Refund</h2>
          <p>To initiate a cancellation or refund request, please contact our support team:</p>
          <p>
            Email: <strong>{{ $SiteSettings->email_1 ?? 'belzzollp@gmail.com' }}</strong><br>
            Phone: <strong>{{ $SiteSettings->contact_1 ?? '9909777951' }}</strong><br>
            Address: <strong>{{ $SiteSettings->address ?? '2, Rudram Skyview, Gota, Sola Police Station, Ahmedabad' }}</strong>
          </p>
        </section>

        <section>
          <h2>7. Changes to This Policy</h2>
          <p>Belzzo reserves the right to modify or update this Cancellation & Refund Policy at any time. Changes will be effective immediately upon posting on our website. Please review this page periodically for updates.</p>
        </section>
      </main>

      <footer>
        <a href="{{ route('home') }}">Back to Home</a>
       
        <a href="{{ route('privacy') }}">Privacy Policy</a>
      </footer>
    </div>
  </body>
</html>
