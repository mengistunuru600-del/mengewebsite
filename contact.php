<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Dropdown</title>
  <style>
    /* Dropdown container */
    .dropdown {
      position: relative;
      display: inline-block;
    }

    /* Button */
    .dropbtn {
      background-color: #4a90e2;
      color: white;
      padding: 12px 20px;
      font-size: 16px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }

    .dropbtn:hover {
      background-color: #357ABD;
    }

    /* Dropdown content */
    .dropdown-content {
      display: none;
      position: absolute;
      background-color: #fff;
      min-width: 200px;
      box-shadow: 0px 8px 16px rgba(0,0,0,0.2);
      border-radius: 5px;
      z-index: 1;
    }

    .dropdown-content a {
      color: #333;
      padding: 12px 16px;
      text-decoration: none;
      display: block;
    }

    .dropdown-content a:hover {
      background-color: #f1f1f1;
    }

    /* Show dropdown on hover */
    .dropdown:hover .dropdown-content {
      display: block;
    }
  </style>
</head>
<body>

  <div class="dropdown">
    <button class="dropbtn">Contact Me ▼</button>
    <div class="dropdown-content">
      <a href="tel:+2510917516532">📞 Contact me by Phone</a>
      <a href="mailto:mengistunuru600@gmai.com">📧 Contact me by Email</a>
      <a href="https://wa.me/251917516532">💬 Contact me by WhatsApp</a>
      <a href="sms:+251917516532">✉️ Contact me by Text</a>
      <a href="https://maps.google.com/?q=Addis+Ababa">📍 Location</a>
    </div>
  </div>

</body>
</html>
