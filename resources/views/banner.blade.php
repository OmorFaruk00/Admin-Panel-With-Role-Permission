<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alumni Banner</title>

    <!-- Montserrat Font -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            background: #eee;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 30px;
        }

        /* ----------------------------- */
        /* SMALL PREVIEW (VISIBLE)      */
        /* ----------------------------- */

        .preview-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }

        .preview-wrapper {
            width: 450px;
            height: 450px;
            position: relative;
            background: url("/asset/img/banner.png") no-repeat center center;
            background-size: cover;
            border-radius: 12px;
            margin-bottom: 25px;
            border: 2px solid #ddd;
            overflow: hidden;
            cursor: pointer;
            display: block;
            gap: 20px;
        }

        .preview-wrapper .preview-content {
            position: absolute;
            top: 35%;
            padding-left: 20px;
            width: 200px
        }

        .preview-wrapper .preview-content h2 {
            font-size: 18px;
            font-weight: 700;
            color: #202123;
        }

        .preview-wrapper .preview-content p {
            font-size: 12px;
            color: #202123;
            margin: 2px 0;
            font-weight: 500;
        }

        .preview-wrapper img {
            position: absolute;
            width: 180px;
            height: 180px;
            top: 140px;
            right: 25px;
            z-index: -22 !important;
        }


        /* ----------------------------- */
        /* HIDDEN REAL 1080×1080 banner */
        /* ----------------------------- */
        #realBanner {
            position: absolute;
            left: -9999px;
            top: -9999px;
            width: 1080px;
            height: 1080px;
        }

        .banner {
            position: relative;
            width: 1080px;
            height: 1080px;
            background: url("/asset/img/banner.png") no-repeat center center;
            /* background-size: cover; */
        }

        .banner-content {
            position: absolute;
            top: 52%;
            left: 28%;
            transform: translate(-50%, -50%);
            width: 470px;
        }

        .banner-content h2 {
            font-size: 45px;
            font-weight: bold;
            color: #202123;
            margin-bottom: 15px;
            font-family: 'Montserrat', sans-serif;
        }

        .banner-content p {
            font-size: 22px;
            font-weight: 500;
            margin: 8px 0;
            color: #202123;
            line-height: 35px;
            font-family: 'Montserrat', sans-serif;
        }

        .banner-image img {
            position: absolute;
            top: 330px;
            right: 80px;
            width: 380px;
            height: 380px;
            border: 8px solid #fff;
            z-index: -555;
            cursor: pointer;
        }

        button {
            padding: 12px 24px;
            background: #28a745;
            border: none;
            color: #fff;
            border-radius: 6px;
            font-size: 18px;
            cursor: pointer;
        }
    </style>
</head>

<body>


    <div class="preview-grid ">
        @foreach ($alumnis as $alumni)
            <div class="preview-wrapper" onclick="downloadBanner('banner-{{ $loop->index }}')">
                <div class="preview-content">
                    <h2>{{ $alumni->name }}</h2>
                    <p>Department: {{ $alumni->department }}</p>
                    <p>Batch: {{ $alumni->batch }} </p>
                    @if (!empty($alumni->jobs) && count($alumni->jobs) > 0)
                        <p> {{ $alumni->jobs[0]->job_position }}</p>
                    @endif
                </div>
                <img src="{{ $alumni->image_url }}" alt="Preview Photo">
            </div>
        @endforeach
    </div>

    <!-- Hidden real banners -->
    @foreach ($alumnis as $alumni)
        <div id="realBanner">
            <div id="banner-{{ $loop->index }}" class="real-banner">
                <div class="banner">
                    <div class="banner-content">
                        <h2>{{ $alumni->name }}</h2>
                        <p>Department: {{ $alumni->department }}</p>
                        <p>Batch: {{ $alumni->batch }}</p>
                        @if (!empty($alumni->jobs) && count($alumni->jobs) > 0)
                            <p> {{ $alumni->jobs[0]->job_position }}</p>
                        @endif

                    </div>
                    <div class="banner-image">
                        @php
                            $imgPath = $alumni->image_url;
                            $base64 = base64_encode(file_get_contents($imgPath));
                        @endphp
                        <img src="data:image/jpeg;base64,{{ $base64 }}" alt="{{ $alumni->name }}">
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
    <script>
        function downloadBanner(bannerId) {
            const node = document.getElementById(bannerId);

            html2canvas(node, {
                useCORS: true,
                allowTaint: false,
                scale: 2,
                width: 1080,
                height: 1080
            }).then(canvas => {
                const link = document.createElement('a');
                link.download = bannerId + ".png";
                link.href = canvas.toDataURL("image/png");
                link.click();
            });
        }
    </script>
</body>
</html>
