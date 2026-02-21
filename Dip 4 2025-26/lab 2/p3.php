<!DOCTYPE html>
<html>
<head>
<title>Simple Web Layout</title>
<style>
  /* ---------------------------------- */
  /* 1. GLOBAL STYLES (Applies to the whole page) */
  /* ---------------------------------- */
  body {
    /* Set a nice, easy-to-read font */
    font-family: Arial, sans-serif;
    /* Light background color for the page */
    background-color: #f4f4f4;
    margin: 0; /* Remove default browser margins */
    padding: 0;
  }

  /* ---------------------------------- */
  /* 2. CONTAINER (Centers the whole website content) */
  /* ---------------------------------- */
  .container {
    /* Sets the width of the main content area */
    max-width: 100%;
    height  : 100%;
    /* Centers the container horizontally on the screen */
    /* margin: 20px auto; */
    /* White background for the content box */
    background-color: #ffffff;
    /* Adds a soft shadow for a 3D effect */
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    /* Softly rounded corners */
    border-radius: 8px;
    /* Prevents content from touching the edges */
    padding: 0;
  }

  /* ---------------------------------- */
  /* 3. HEADER & FOOTER STYLES */
  /* ---------------------------------- */
  header {
    background-color: #007bff; /* Blue header color */
    color: white; /* White text */
    padding: 20px;
    text-align: center;
    border-radius: 8px 8px 0 0; /* Only top corners rounded */
  }

  footer {
    background-color: #333; /* Dark gray footer color */
    color: white;
    padding: 10px;
    text-align: center;
    font-size: 0.9em;
    border-radius: 0 0 8px 8px; /* Only bottom corners rounded */
  }

  /* ---------------------------------- */
  /* 4. LAYOUT: MAIN & SIDEBAR (Simple two-column using Flexbox) */
  /* ---------------------------------- */
  .main-layout {
    /* Flexbox is used to arrange children (main-content and sidebar) side-by-side */
    display: flex;
  }

  .main-content {
    /* Takes up 70% of the available space */
    flex: 3;
    padding: 20px;
  }

  .sidebar {
    /* Takes up 30% of the available space */
    flex: 1;
    background-color: #e9ecef; /* Light background for sidebar */
    padding: 20px;
    /* Adds a light gray line separating it from the main content */
    border-left: 1px solid #ccc;
    color: #555;
  }
</style>
</head>
<body>

  <!-- Main centered container for the entire page -->
  <div class="container">

    <!-- Header Section -->
    <header>
      <h1>My Simple Webpage</h1>
      <p>A demonstration of basic HTML structure and CSS layout.</p>
    </header>

    <!-- Main Content Area (Layout uses Flexbox to split into two columns) -->
    <div class="main-layout">

      <!-- Left Column: Primary Content -->
      <div class="main-content">
        <h2>Article Title</h2>
        <p>This is the main area of the webpage. We use padding to ensure the text has space around it and is not pressed against the edges. This area takes up the majority (70%) of the container's width.</p>

        <h3>Key Features</h3>
        <ul>
          <li>Clean and readable font.</li>
          <li>Simple color palette (Blue, White, Gray).</li>
          <li>Easy two-column design using the `display: flex;` property.</li>
        </ul>

        <p>This design is easy to modify and understand for anyone just starting with CSS.</p>
      </div>

      <!-- Right Column: Sidebar or Navigation -->
      <div class="sidebar">
        <h4>Navigation Links</h4>
        <p><a href="#">Home</a></p>
        <p><a href="#">About Us</a></p>
        <p><a href="#">Contact</a></p>
        <hr>
        <p>This sidebar is styled with a light gray background to differentiate it from the main article.</p>
      </div>
    </div>

    <!-- Footer Section -->
    <footer>
      <p>Page created with simple HTML and CSS. &copy; 2024</p>
    </footer>

  </div>

</body>
</html>