<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us - Internship Nepal</title>
<style>
body {
  font-family: 'Arial', sans-serif;
  margin: 0;
  padding: 0;
  background-color: #f0f0f0;
  color: #333;
}

.container {
  width: 90%;
  max-width: 1200px;
  margin: 50px auto;
  padding: 20px;
  background: white;
  border-radius: 10px;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

h2 {
  text-align: center;
  margin-bottom: 30px;
  color: #007BFF;
}

.row {
  display: flex;
  flex-wrap: wrap;
  justify-content: space-between;
}

.column {
  flex: 1;
  min-width: 280px;
  padding: 20px;
  box-sizing: border-box;
}

.column h3 {
  margin-top: 0;
  color: #007BFF;
}

.column p {
  line-height: 1.6;
}

.qr-code {
  text-align: center;
  padding: 20px;
}

.qr-code img {
  max-width: 150px;
  height: auto;
  border-radius: 8px;
}

a {
  color: #007BFF;
  text-decoration: none;
}

a:hover {
  text-decoration: underline;
}

@media (max-width: 600px) {
  .row {
    flex-direction: column;
    align-items: center;
  }
}
</style>
</head>
<body>

<div class="container">
  <h2>Contact Us</h2>
  <div class="row">
    <div class="column">
      <h3>Address and General Enquiries</h3>
      <p>Internship Nepal Pvt. Ltd.<br>
      Kathmandu, Nepal<br>
      PO Box 12345</p>
      <p>Tel: +977 (01) 1234567<br>
      +977 (01) 7654321</p>
      <p>Please use the above address for general enquiries.</p>
    </div>
    <div class="column qr-code">
      <h3>Contacting Customer Service</h3>
      <p>For queries, suggestions, or complaints, please use our <a href="#">online form</a>. This will provide you with the fastest response.</p>
      <p>Scan the QR code below to raise your concern:</p>
      <img src="qr_code_image.png" alt="QR Code">
    </div>
    <div class="column">
      <h3>Internship and Job Opportunities</h3>
      <p>For information on internship and job opportunities, please contact our HR department.</p>
      <p>Find available positions through the job portal below.</p>
      <p><a href="#">Job Portal</a></p>
    </div>
  </div>
</div>

</body>
</html>
