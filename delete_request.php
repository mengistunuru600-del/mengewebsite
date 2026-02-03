<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Responses to Requests</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f4f9;
      margin: 0;
      padding: 0;
    }
    .container {
      max-width: 800px;
      margin: 40px auto;
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    h1 {
      text-align: center;
      color: #333;
    }
    .request, .response {
      margin: 20px 0;
      padding: 15px;
      border-radius: 8px;
    }
    .request {
      background: #e3f2fd;
      border-left: 5px solid #2196F3;
    }
    .response {
      background: #e8f5e9;
      border-left: 5px solid #4CAF50;
    }
    .btn {
      display: inline-block;
      background: #4CAF50;
      color: #fff;
      padding: 10px 20px;
      border-radius: 6px;
      text-decoration: none;
      margin-top: 10px;
      transition: background 0.3s ease;
    }
    .btn:hover {
      background: #45a049;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Responses to Requests</h1>

    <div class="request">
      <strong>Client Request:</strong>
      <p>Can you build me a responsive dashboard with user login?</p>
    </div>

    <div class="response">
      <strong>My Response:</strong>
      <p>Yes! I can design a secure login system with role-based access and a modern dashboard layout. It will be fully responsive and optimized for both desktop and mobile.</p>
      <a href="order.html" class="btn">Order This Service</a>
    </div>

    <div class="request">
      <strong>Client Request:</strong>
      <p>I need video upload and YouTube embedding features.</p>
    </div>

    <div class="response">
      <strong>My Response:</strong>
      <p>I can integrate a video upload system using PHP and allow seamless YouTube embedding for tutorials or media sharing.</p>
      <a href="order.html" class="btn">Order This Service</a>
    </div>
  </div>

  <script>
    // Example: dynamically add a new response
    function addResponse(requestText, responseText) {
      const container = document.querySelector('.container');
      const requestDiv = document.createElement('div');
      requestDiv.className = 'request';
      requestDiv.innerHTML = `<strong>Client Request:</strong><p>${requestText}</p>`;

      const responseDiv = document.createElement('div');
      responseDiv.className = 'response';
      responseDiv.innerHTML = `<strong>My Response:</strong><p>${responseText}</p><a href="order.html" class="btn">Order This Service</a>`;

      container.appendChild(requestDiv);
      container.appendChild(responseDiv);
    }

    // Example usage
    addResponse("Can you design a portfolio site?", "Absolutely! I’ll create a modern, expressive portfolio with media integration and client-friendly UI.");
  </script>
</body>
</html>
