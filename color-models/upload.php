<?php

// --------------------------------------------------
// CONFIGURATION
// --------------------------------------------------

$python = "C:\\Users\\Daksh\\AppData\\Local\\Programs\\Python\\Python310\\python.exe";

$uploadReceived = isset($_FILES["image"]);
$moveSuccess = false;
$pythonOutput = "";

$original = null;
$channels = [];

if ($uploadReceived) {

    // -----------------------------
    // Upload Image
    // -----------------------------

    $filename = basename($_FILES["image"]["name"]);

    $input = realpath(__DIR__ . "/../uploads") . "\\" . $filename;

    $moveSuccess = move_uploaded_file(
        $_FILES["image"]["tmp_name"],
        $input
    );

    if ($moveSuccess) {

        $colorModel = $_POST["color_model"];

        // Delete all previous processed images
foreach (glob("output/*") as $file) {
    if (is_file($file)) {
        unlink($file);
    }
}

        // -----------------------------
        // Run Python
        // -----------------------------

        $outputFolder = realpath(__DIR__ . "/../output");

        $command =
        "\"$python\" ../color-models/color_models.py ".
        "\"$input\" ".
        "\"$outputFolder\" ".
        "\"$colorModel\"";

        $pythonOutput = shell_exec($command);
        

        // -----------------------------
        // Original Image Information
        // -----------------------------

        $imageInfo = getimagesize($input);

        $original = [

            "path"=>"../uploads/".$filename,

            "filename"=>$filename,

            "width"=>$imageInfo[0],

            "height"=>$imageInfo[1]

        ];

        // -----------------------------
        // Detect Generated Images
        // -----------------------------

        $name = pathinfo($filename, PATHINFO_FILENAME);

        if($colorModel=="hsv"){

            $channels = [

                [
                    "title"=>"Hue",
                    "path"=>"../output/".$name."_h.png"
                ],

                [
                    "title"=>"Saturation",
                    "path"=>"../output/".$name."_s.png"
                ],

                [
                    "title"=>"Value",
                    "path"=>"../output/".$name."_v.png"
                ]

            ];

        }

        elseif($colorModel=="rgb"){

            $channels = [

                [
                    "title"=>"Red",
                    "path"=>"../output/".$name."_r.png"
                ],

                [
                    "title"=>"Green",
                    "path"=>"../output/".$name."_g.png"
                ],

                [
                    "title"=>"Blue",
                    "path"=>"../output/".$name."_b.png"
                ]

            ];

        }

        elseif($colorModel == "bgr"){

            $channels = [

                [
                    "title" => "Blue",
                    "path"  => "../output/".$name."_b.png"
                ],

                [
                    "title" => "Green",
                    "path"  => "../output/".$name."_g.png"
                ],

                [
                    "title" => "Red",
                    "path"  => "../output/".$name."_r.png"
                ]

            ];

        }

        elseif($colorModel == "lab"){

            $channels = [

                [
                    "title" => "L (Lightness)",
                    "path"  => "../output/".$name."_l.png"
                ],

                [
                    "title" => "A (Green ↔ Red)",
                    "path"  => "../output/".$name."_a.png"
                ],

                [
                    "title" => "B (Blue ↔ Yellow)",
                    "path"  => "../output/".$name."_b.png"
                ]

            ];

        }

        elseif($colorModel == "ycbcr"){

            $channels = [

                [
                    "title" => "Y (Luminance)",
                    "path"  => "../output/".$name."_y.png"
                ],

                [
                    "title" => "Cr (Red Chroma)",
                    "path"  => "../output/".$name."_cr.png"
                ],

                [
                    "title" => "Cb (Blue Chroma)",
                    "path"  => "../output/".$name."_cb.png"
                ]

            ];

        }

        elseif($colorModel == "cmy"){

            $channels = [

                [
                    "title" => "Cyan",
                    "path"  => "../output/".$name."_c.png"
                ],

                [
                    "title" => "Magenta",
                    "path"  => "../output/".$name."_m.png"
                ],

                [
                    "title" => "Yellow",
                    "path"  => "../output/".$name."_y.png"
                ]

            ];

        }

        elseif($colorModel == "gray"){

            $channels = [

                [
                    "title" => "Grayscale",
                    "path"  => "../output/".$name."_gray.png"
                ]

            ];

        }

        elseif($colorModel == "hsi"){

            $channels = [

                [
                    "title" => "Hue",
                    "path"  => "../output/".$name."_h.png"
                ],

                [
                    "title" => "Saturation",
                    "path"  => "../output/".$name."_s.png"
                ],

                [
                    "title" => "Intensity",
                    "path"  => "../output/".$name."_i.png"
                ]

            ];

        }

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Color Models Result</title>

    <link rel="stylesheet" href="style.css">

</head>

<body class="result-page">

<div class="page">

<header class="page__header">

    <p class="eyebrow">
        COLOR MODELS
    </p>

    <h1>HSV Conversion Result</h1>

</header>


<?php if($moveSuccess): ?>

<section class="cards channel-cards">
    
    <!-- Original Image -->

    <article class="card">

        <div class="card__media">

            <img src="<?= $original["path"] ?>">

        </div>

        <div class="card__body">

            <h2 class="card__title">
                Original Image
            </h2>

        </div>

    </article>

    <!-- Dynamic Channels -->

    <?php foreach($channels as $channel): ?>

    <article class="card">

        <div class="card__media">

            <img src="<?= $channel["path"] ?>">

        </div>

        <div class="card__body">

            <h2 class="card__title">

                <?= $channel["title"] ?>

            </h2>

        </div>

    </article>

    <?php endforeach; ?>

</section>

<?php else: ?>

<h2>Upload Failed</h2>

<?php endif; ?>

</div>

</body>

</html>