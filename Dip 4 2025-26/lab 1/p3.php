<!DOCTYPE html>
<html>
<head>
<title>HTML Sections with Div and CSS</title>
<style>
  /* Basic styling for the entire body */
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f4f4f9;
    padding: 20px;
  }

  h1 {
    color: #333;
    text-align: center;
  }

  /* CSS applied to the first div (Section 1) */
  #header-section {
    background-color: #007bff; /* Blue background */
    color: white; /* White text */
    padding: 15px;
    margin-bottom: 20px;
    border-radius: 8px; /* Rounded corners */
    text-align: center;
  }

  /* CSS applied to the second div (Section 2) */
  #main-content-section {
    background-color: white; /* White background */
    padding: 20px;
    margin-bottom: 20px;
    border: 1px solid #ddd; /* Light gray border */
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Subtle shadow */
  }

  /* CSS applied to the third div (Section 3) */
  #footer-section {
    background-color: #333; /* Dark gray background */
    color: #fff; /* White text */
    padding: 10px;
    text-align: center;
    font-size: 0.9em;
    border-radius: 8px;
  }
</style>
</head>
<body>

  <h1>Website Structure Example</h1>

  <div id="header-section">
    <h2>Welcome to My Website</h2>
    <p>This section acts as the primary header area of the page.</p>
  </div>

  <div id="main-content-section">
    <h2>Core Article Content</h2>
    <p>This is where the primary, distinguishing content of the document is placed. It is styled with a white background and a shadow to make it stand out.</p>
    <ul>
      <li>Content Point 1</li>
      <li>Content Point 2</li>
      <li>Content Point 3</li>
    </ul>
  </div>

  <div id="footer-section">
    <p>&copy; 2025 Div Section Demo. All rights reserved.</p>
  </div>

</body>
</html>