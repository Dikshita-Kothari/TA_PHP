<!DOCTYPE html>
<html>
<head>
<title>Student Registration</title>
</head>
<body>

  <h2>Student Registration Form</h2>

  <form action="/register" method="post">

    <p>
      <label for="name">Full Name:</label>
      <input type="text" id="name" name="name" required>
    </p>

    <p>
      <label for="email">Email:</label>
      <input type="email" id="email" name="email" required>
    </p>

    <p>
      <label for="phone">Phone Number:</label>
      <input type="tel" id="phone" name="phone" pattern="[0-9]{10}" title="Ten digits number" required>
    </p>

    <p>
      <label>Gender:</label><br>
      <input type="radio" id="male" name="gender" value="male" required>
      <label for="male">Male</label>

      <input type="radio" id="female" name="gender" value="female">
      <label for="female">Female</label>

      <input type="radio" id="other" name="gender" value="other">
      <label for="other">Other</label>
    </p>

    <p>
      <label for="semester">Current Semester:</label>
      <select id="semester" name="semester" required>
        <option value="">-- Select Semester --</option>
        <option value="sem1">Semester 1</option>
        <option value="sem2">Semester 2</option>
        <option value="sem3">Semester 3</option>
        <option value="sem4">Semester 4</option>
      </select>
    </p>

    <p>
      <label for="branch">Branch/Major:</label>
      <select id="branch" name="branch" required>
        <option value="">-- Select Branch --</option>
        <option value="cs">Computer Science</option>
        <option value="ee">Electrical Engineering</option>
        <option value="me">Mechanical Engineering</option>
        <option value="ce">Civil Engineering</option>
      </select>
    </p>

    <p>
      <label for="address">Full Address:</label><br>
      <textarea id="address" name="address" rows="4" cols="50" required></textarea>
    </p>

    <p>
      <label>Hobbies:</label><br>
      <input type="checkbox" id="reading" name="hobbies" value="reading">
      <label for="reading">Reading</label>

      <input type="checkbox" id="sports" name="hobbies" value="sports">
      <label for="sports">Sports</label>

      <input type="checkbox" id="coding" name="hobbies" value="coding">
      <label for="coding">Coding</label>

      <input type="checkbox" id="music" name="hobbies" value="music">
      <label for="music">Music</label>
    </p>

    <p>
      <button type="submit">Register</button>
    </p>

  </form>

</body>
</html>