<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Image Processing Editor</title>

    <link rel="stylesheet" href="home.css">

    <style>
        .content-layout {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-start;
            gap: 2rem;
        }

        .content-layout form {
            flex: 1 1 480px;
        }

        .content-layout .module-card {
            flex: 1 1 320px;
        }

        @media (max-width: 860px) {
            .content-layout {
                flex-direction: column;
            }
        }
    </style>
</head>
<body class="home-page">
<h1>
    DIP<span>Studio</span>
</h1>

<p class="subtitle">
Advanced Computer Vision & Image Processing powered by OpenCV and Python
</p>    
    <div class="content-layout">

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

    <select name="operation" required>
    <option value="gray">Grayscale</option>
    <option value="bgr">RGB → BGR</option>
    <option value="resize">Resize (300x300)</option>
    <option value="rotate">Rotate</option>
    <option value="gaussian">Gaussian Blur</option>
    <option value="flip_h">Flip Horizontal</option>
    <option value="flip_v">Flip Vertical</option>
    <option value="binary">Black & White (Binary)</option>
    <option value="negative">Image Negative</option>
    <option value="median">Median Blur</option>
    <option value="sharpen">Sharpen Image</option>
    <option value="brightness">Brightness</option>
    
</select>

<div id="parameter-area">
    
    <div id="rotate-box" class="param-box" style="display:none;">
        <label>Rotation Angle</label><br>
        <input type="number" name="angle" value="90">
</div>

    <div id="resize-box" class="param-box" style="display:none;">
    <label>Width</label><br>
    <input type="number" name="width" value="300"><br><br>

    <label>Height</label><br>
    <input type="number" name="height" value="300">
</div>

    <div id="gaussian-box" class="param-box" style="display:none;">
    <label>Kernel Size</label><br>
    <input type="number"
           name="kernel"
           value="15"
           min="3"
           step="2">
</div>

    <div id="brightness-box" class="param-box" style="display:none;">
    <label>Brightness</label><br>
    <input
        type="range"
        name="brightness"
        min="-100"
        max="100"
        value="0"
        id="brightnessSlider">

    <span id="brightnessValue">0</span>
</div>

<div id="binary-box" class="param-box" style="display:none;">
    <label>Threshold</label><br>
    <input
        type="range"
        id="thresholdSlider"
        name="threshold"
        min="0"
        max="255"
        value="127">

    <span id="thresholdValue">127</span>
</div>
    
</div>

<br><br>

<br><br>

<button type="submit">
    Process Image
</button>

</form>

<section class="module-card">

    <div class="module-icon">
        🎨
    </div>

    <h2>Color Models</h2>

    <p>
        Explore different color spaces like RGB, BGR, HSV, HSI,
        LAB, CMY, YCbCr and Grayscale.
    </p>

    <a href="color-models/index.php" class="module-btn">
        Open Color Models →
    </a>

</section>

    </div>
<script src="script.js"></script>
</body>
</html>