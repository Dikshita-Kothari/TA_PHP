<!DOCTYPE html>
<html>
<head>
<title>Timetable Example</title>
<style>

  table, th, td {
    border: 1px solid black;
    border-collapse: collapse;
    padding: 10px;
    text-align: center;
  }
  th {
    background-color: #f2f2f2;
  }
</style>
</head>
<body>

  <h1>Weekly Class Schedule</h1>

  <table>
    <thead>
      <tr>
        <th>Time</th>
        <th>Monday</th>
        <th>Tuesday</th>
        <th>Wednesday</th>
        <th>Thursday</th>
        <th>Friday</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>8:00 - 9:00</td>
        <td>Math</td>
        <td>Science</td>
        <td>History</td>
        <td>Math</td>
        <td>Art</td>
      </tr>
      <tr>
        <td>9:00 - 10:00</td>
        <td>English</td>
        <td>Math</td>
        <td>Geography</td>
        <td>Science</td>
        <td>Music</td>
      </tr>

      <tr>
        <td>10:00 - 11:00</td>
        <td>Physics</td>
        <td>Chemistry</td>
        <td rowspan="2">Computer Science (2 Hrs)</td>
        <td>English</td>
        <td>Physics</td>
      </tr>
      <tr>
        <td>11:00 - 12:00</td>
        <td>Chemistry</td>
        <td>Physics</td>
        <td>Geography</td>
        <td>Chemistry</td>
        <td>Chemistry</td>
      </tr>

      <tr>
        <td>12:00 - 1:00</td>
        <td colspan="6" style="background-color: lightcoral;">**LUNCH BREAK**</td>
        </tr>

      <tr>
        <td>1:00 - 2:00</td>
        <td>History</td>
        <td>Art</td>
        <td>Math</td>
        <td>PE</td>
        <td>Study Hall</td>
      </tr>
    </tbody>
  </table>

</body>
</html>