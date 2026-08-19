<?php
$python = "C:\\Users\\Daksh\\AppData\\Local\\Programs\\Python\\Python310\\python.exe";

// REQUEST HANDLING / PROCESSING LOGIC (unchanged behaviour)

$uploadReceived = isset($_FILES["image"]);
$moveSuccess    = false;
$outputExists   = false;
$pythonOutput   = "";
$original       = null;
$processed      = null;

if ($uploadReceived) {

    // File name
    $filename = basename($_FILES["image"]["name"]);

    // Input path
    $input = "uploads/" . $filename;

    // Selected operation
    $operation = $_POST["operation"];

    // Create unique output filename
    $fileInfo = pathinfo($filename);

    $output = "output/" .
              $operation . "_" .
              time() . "_" .
              $fileInfo['filename'] . ".jpg";

    // Upload image
    $moveSuccess = move_uploaded_file($_FILES["image"]["tmp_name"], $input);

    if ($moveSuccess) {

        $imageInfo = getimagesize($input);
        $widthInfo = $imageInfo[0];
        $heightInfo = $imageInfo[1];
        $channels = isset($imageInfo['channels'])
            ? $imageInfo['channels']
            : "Unknown";
        $fileSize = round(filesize($input) / 1024, 2);
        $fileExtension = strtoupper(pathinfo($filename, PATHINFO_EXTENSION));

        $original = [
            "filename" => $filename,
            "path"     => $input,
            "format"   => $fileExtension,
            "width"    => $widthInfo,
            "height"   => $heightInfo,
            "channels" => $channels,
            "size_kb"  => $fileSize,
        ];

        // Run Python script
        //rotate
        $angle = $_POST["angle"] ?? 90;

        //resize
        $width = $_POST["width"] ?? 300;
        $height = $_POST["height"] ?? 300;

        //gaussian blur
        $kernel = $_POST["kernel"] ?? 15;

        //brightness
        $brightness = $_POST["brightness"] ?? 0;

        //binary
        $threshold = $_POST["threshold"] ?? 127;

        $command = "\"$python\" python/process.py \"$input\" \"$output\" \"$operation\" \"$angle\" \"$width\" \"$height\" \"$kernel\" \"$brightness\" \"$threshold\"";
        $pythonOutput = shell_exec($command);
        $processingTime = null;

        if (preg_match('/TIME:(\d+\.\d+)/', $pythonOutput, $matches)) {
            $processingTime = $matches[1];
        }

        $outputExists = file_exists($output);

        if ($outputExists) {

            // Processed image information
            $processedInfo = getimagesize($output);

            $processedWidth = $processedInfo[0];
            $processedHeight = $processedInfo[1];
            $processedChannels = isset($processedInfo['channels']) ? $processedInfo['channels'] : "Unknown";
            $processedFileSize = round(filesize($output) / 1024, 2);

            $baseName = pathinfo(basename($output), PATHINFO_FILENAME);

            $originalHistogram = "output/{$baseName}_original_hist.png";
            $processedHistogram = "output/{$baseName}_processed_hist.png";

        $processed = [
            "operation" => $operation,
            "path" => $output,
            "width" => $processedWidth,
            "height" => $processedHeight,
            "channels" => $processedChannels,
            "size_kb" => $processedFileSize,

            "original_histogram" => $originalHistogram,
            "processed_histogram" => $processedHistogram,
        ];
        }
    }
}

// ---------------------------------------------------------------------------
// 3. VIEW HELPERS
// ---------------------------------------------------------------------------

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DIP Lab &middot; Result Report</title>

    <link rel="stylesheet" href="style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&family=IBM+Plex+Mono:wght@400;500;600&display=swap" rel="stylesheet">

</head>
<body class="result-page">

<div class="page">

    <header class="page__header">
        <p class="eyebrow">DIP LAB &middot; RESULT REPORT</p>
        <h1>Image Processing Report</h1>
    </header>

    <?php if (!$uploadReceived): ?>

        <section class="panel--empty">
            <p class="mono">NO_FILE_RECEIVED</p>
            <p>No image was submitted. Upload an image from the processing form to see a report here.</p>
        </section>

    <?php elseif (!$moveSuccess): ?>

        <section class="banner banner--danger">
            <span class="banner__code">STATUS: FAILED</span>
            <h2>Upload Failed</h2>
            <p>The image could not be saved to the server.</p>
        </section>

    <?php else: ?>

        <section class="banner banner--success">
            <span class="banner__code">STATUS: OK</span>
            <h2>Image Uploaded Successfully</h2>
        </section>


        <?php if ($outputExists): ?>

            <section class="cards">

                <article class="card">
                    <div class="card__media">
                        <img src="<?= e($original["path"]) ?>" alt="Original uploaded image">
                    </div>
                    <div class="card__body">
                        <h2 class="card__title">Original Image</h2>
                        <dl class="specs">
                            <div class="specs__row"><dt>Filename</dt><dd><?= e($original["filename"]) ?></dd></div>
                            <div class="specs__row"><dt>Format</dt><dd><?= e($original["format"]) ?></dd></div>
                            <div class="specs__row"><dt>Dimensions</dt><dd><?= e($original["width"]) ?> &times; <?= e($original["height"]) ?></dd></div>
                            <p><strong>Processing Time:</strong>
                            <?= $processingTime !== null ? number_format($processingTime * 1000, 2) . " ms" : "N/A" ?></p>
                            <div class="specs__row"><dt>Channels</dt><dd><?= e($original["channels"]) ?></dd></div>
                            <div class="specs__row"><dt>File Size</dt><dd><?= e($original["size_kb"]) ?> KB</dd></div>
                        </dl>
                    </div>
                </article>

                <article class="card card--processed">
                    <div class="card__media">
                        <img src="<?= e($processed["path"]) ?>" alt="Processed image">
                    </div>
                    <div class="card__body">
                        <h2 class="card__title">Processed Image</h2>
                        <dl class="specs">
                            <div class="specs__row"><dt>Operation</dt><dd><?= e($processed["operation"]) ?></dd></div>
                            <div class="specs__row"><dt>Dimensions</dt><dd><?= e($processed["width"]) ?> &times; <?= e($processed["height"]) ?></dd></div>
                            <div class="specs__row"><dt>Channels</dt><dd><?= e($processed["channels"]) ?></dd></div>
                            <div class="specs__row"><dt>File Size</dt><dd><?= e($processed["size_kb"]) ?> KB</dd></div>
                        </dl>
                        <a class="btn" href="<?= e($processed["path"]) ?>" download>&#8659; Download Processed Image</a>
                    </div>
                </article>

            </section>

                    <section class="cards">

            <article class="card">
                <div class="card__media card__media--histogram">
                        <img src="<?= e($processed["original_histogram"]) ?>" alt="Original Histogram">
                </div>

                <div class="card__body">
                    <h2 class="card__title">Original Histogram</h2>
                </div>
            </article>

            <article class="card">
                <div class="card__media card__media--histogram">
                    <img src="<?= e($processed["processed_histogram"]) ?>" alt="Processed Histogram">
                </div>

                <div class="card__body">
                    <h2 class="card__title">Processed Histogram</h2>
                </div>
            </article>

        </section>

        <?php else: ?>

            <section class="banner banner--danger">
                <span class="banner__code">STATUS: FAILED</span>
                <h2>Processed Image Was Not Generated</h2>
            </section>

        <?php endif; ?>

    <?php endif; ?>

</div>

</body>
</html>