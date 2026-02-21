<!DOCTYPE html>
<html>
<head>
<title>Simple Login Page</title>
<style>
  /* Minimal CSS to center the form and make it look clean */
  body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4; /* Light gray background */
    display: flex; /* Enable flexbox for centering */
    justify-content: center; /* Center horizontally */
    align-items: center; /* Center vertically */
    height: 100vh; /* Full viewport height */
    margin: 0;
  }

  .login-container {
    background-color: #fff; /* White background for the box */
    padding: 30px;
    border-radius: 8px; /* Slightly rounded corners */
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); /* Subtle shadow */
    width: 300px; /* Fixed width for the form */
  }

  h2 {
    text-align: center;
    color: #333;
    margin-bottom: 20px;
  }

  .form-group {
    margin-bottom: 15px;
  }

  label {
    display: block; /* Make label take up full width */
    margin-bottom: 5px;
    font-weight: bold;
    color: #555;
  }

  input[type="text"],
  input[type="password"] {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box; /* Include padding/border in element's total width/height */
  }

  button {
    width: 100%;
    padding: 10px;
    background-color: #007bff; /* Blue button color */
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
  }

  button:hover {
    background-color: #0056b3; /* Darker blue on hover */
  }
</style>
</head>
<body>

  <div class="login-container">
    <h2>Login</h2>
    <form action="/login" method="post">
      <div class="form-group">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required>
      </div>

      <div class="form-group">
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>
      </div>

      <button type="submit">Log In</button>
    </form>
  </div>

</body>
</html>