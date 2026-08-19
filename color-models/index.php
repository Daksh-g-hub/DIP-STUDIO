<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Color Models | DIPStudio</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>
    DIP<span>Studio</span>
</h1>

<p class="subtitle">
Explore Different Color Models in Digital Image Processing
</p>

<form action="upload.php" method="POST" enctype="multipart/form-data">

    <label class="upload-box" for="image">

        <div class="upload-icon">
            📁
        </div>

        <div class="upload-text">
            Drop your image here
            <span>or click to browse</span>
        </div>

        <input
            type="file"
            id="image"
            name="image"
            accept="image/*"
            required
        >

        <p id="file-name">
            Supported formats: JPG, PNG, JPEG
        </p>

    </label>


    <select name="color_model" required>

        <option value="">Choose Color Model</option>

        <option value="rgb">RGB</option>

        <option value="bgr">BGR</option>

        <option value="hsv">HSV</option>

        <option value="hsi">HSI</option>

        <option value="lab">LAB</option>

        <option value="cmy">CMY</option>

        <option value="ycbcr">YCbCr</option>

        <option value="gray">Grayscale</option>

    </select>

    <button type="submit">
        Convert Color Model
    </button>

</form>

<a href="../index.php" class="back-btn">
    ← Back to Home
</a>
</body>
</html>