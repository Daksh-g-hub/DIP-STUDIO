# 🎨 DIPStudio — Digital Image Processing Studio

[![Python](https://img.shields.io/badge/Python-3.8+-3776AB?style=for-the-badge&logo=python&logoColor=white)](https://www.python.org/)
[![PHP](https://img.shields.io/badge/PHP-7.4+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![OpenCV](https://img.shields.io/badge/OpenCV-4.x-5C3EE8?style=for-the-badge&logo=opencv&logoColor=white)](https://opencv.org/)
[![JavaScript](https://img.shields.io/badge/JavaScript-ES6+-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)](https://developer.mozilla.org/)
[![License](https://img.shields.io/badge/License-MIT-green?style=for-the-badge)](LICENSE)

**DIPStudio** is a full-featured web-based Digital Image Processing and Computer Vision suite. It bridges a modern PHP/JavaScript web interface with a high-performance Python OpenCV backend to perform real-time image filtering, spatial transformations, color space conversions, histogram analysis, and channel decompositions.

---

## 🌟 Key Features

### 1. ⚙️ Image Transformations & Filters
- **Grayscale Conversion**: Converts standard multi-channel images to single-channel 8-bit grayscale.
- **RGB ↔ BGR Channel Swap**: Inverts color channel ordering.
- **Spatial Resizing**: Custom dimension scaling ($W \times H$).
- **Affine Rotation**: Arbitrary angular rotation around the image center matrix.
- **Gaussian Blur**: Smoothing filter with custom odd kernel sizes.
- **Median Blur**: Non-linear filtering for salt-and-pepper noise reduction.
- **Flipping**: Horizontal and vertical mirror reflections.
- **Binary Thresholding**: Interactive thresholding slider ($0 - 255$) with binary segmentation.
- **Image Negative**: Bitwise inversion of pixel intensities (`255 - pixel`).
- **Image Sharpening**: High-pass spatial convolution using a custom $3 \times 3$ kernel matrix.
- **Brightness Adjustment**: Linear scale transformation ($\beta \in [-100, 100]$).

### 2. 🌈 Color Models & Channel Decompositions
Dedicated color space exploration module supporting individual channel extraction and visual representation:
- **RGB / BGR**: Red, Green, Blue channel extraction.
- **HSV**: Hue, Saturation, and Value decomposition.
- **HSI (Custom Math)**: Full algorithmic implementation of Hue-Saturation-Intensity color space conversion.
- **CIE L\*a\*b\***: Lightness ($L$), Green–Red ($a$), and Blue–Yellow ($b$) chromaticity channels.
- **CMY**: Subtractive Cyan, Magenta, Yellow channels.
- **YCbCr**: Luminance ($Y$), Blue Chroma ($Cb$), and Red Chroma ($Cr$) components.
- **Grayscale**: Single-channel intensity mapping.

### 3. 📊 Analytics, Metrics & Histograms
- **Benchmarking**: Execution time measurement calculated in milliseconds ($ms$).
- **Metadata Inspection**: File dimension, format, channel count, and file size comparison.
- **Histogram Visualization**: Automatic generation and side-by-side rendering of pixel intensity frequency histograms using Matplotlib.
- **One-Click Download**: Direct export for processed outputs.

---

## 📂 Project Architecture

```plaintext
Image-editor/
├── color-models/               # Color space decomposition sub-application
│   ├── color_models.py         # Python OpenCV & NumPy color conversion engine
│   ├── index.php               # Color models UI portal
│   ├── style.css               # Color models styling
│   └── upload.php              # Color models request handler & viewer
├── output/                     # Generated results & Matplotlib histograms
│   └── .gitkeep
├── python/                     # Core image processing backend
│   └── process.py              # Main OpenCV processing script & histogram generator
├── uploads/                    # Stored user upload cache
│   └── .gitkeep
├── .gitignore                  # Git ignore rules
├── home.css                    # Landing page modern styling
├── index.php                   # Main dashboard & operation configuration UI
├── process.php                 # CLI / Test execution script
├── requirements.txt            # Python dependencies
├── script.js                   # Dynamic parameter UI controller
├── style.css                   # Result report & spec sheet styling
└── upload.php                  # Primary upload dispatcher & report generator
```

---

## 🛠️ Tech Stack & Dependencies

- **Frontend**: HTML5, CSS3 (Modern Glassmorphic Dark UI), Vanilla JavaScript (ES6+)
- **Web Server & Backend Dispatcher**: PHP (7.4+ or 8.x), Apache (XAMPP / WAMP / Native)
- **Image Processing Engine**: Python 3.8+
  - `opencv-python`
  - `numpy`
  - `matplotlib`

---

## 🚀 Getting Started

### 1. Prerequisites
- **XAMPP** (or any local web server with Apache & PHP): [Download XAMPP](https://www.apachefriends.org/)
- **Python 3.8+**: [Download Python](https://www.python.org/)

### 2. Installation

1. **Clone the repository** inside your web server root directory (e.g. `htdocs` for XAMPP):
   ```bash
   cd C:/xampp/htdocs
   git clone https://github.com/YOUR_USERNAME/YOUR_REPOSITORY_NAME.git Image-editor
   cd Image-editor
   ```

2. **Install Python dependencies**:
   ```bash
   pip install -r requirements.txt
   ```

3. **Configure Python Path**:
   Open [`upload.php`](upload.php) and [`color-models/upload.php`](color-models/upload.php) and ensure the `$python` variable points to your Python executable:
   ```php
   // For Windows:
   $python = "C:\\Users\\YOUR_USER\\AppData\\Local\\Programs\\Python\\Python310\\python.exe";
   // OR simply "python" / "python3" if Python is in your system PATH:
   $python = "python";
   ```

4. **Start Apache**:
   - Open the **XAMPP Control Panel** and click **Start** next to **Apache**.

5. **Run the Application**:
   - Open your browser and navigate to:
     ```
     http://localhost/Image-editor/
     ```

---

## 💻 Usage

1. **Upload an Image**: Drag & drop or browse a `.jpg`, `.jpeg`, or `.png` file.
2. **Select Operation**: Choose from filters, rotations, blurs, or thresholding. Dynamic sliders and inputs will appear according to the selected operation.
3. **Process**: Click **Process Image** to view the resulting processed image, specifications, histograms, and benchmark timings.
4. **Color Models**: Click on **Color Models** to inspect individual channel maps (RGB, BGR, HSV, HSI, LAB, CMY, YCbCr).

---

## 🤝 Contributing

Contributions, issues, and feature requests are welcome! Feel free to check the [issues page](../../issues).

---

## 📄 License

This project is open source and available under the [MIT License](LICENSE).
