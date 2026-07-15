<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Capture Return Image</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        :root {
            --bg: #131a2d;
            --panel: rgba(255, 255, 255, 0.12);
            --text: #ffffff;
            --muted: rgba(255, 255, 255, 0.72);
            --accent: #e25396;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            height: 100%;
            overflow: hidden;
            background:
                radial-gradient(circle at top left, rgba(226, 83, 150, 0.25), transparent 28%),
                linear-gradient(180deg, #101726 0%, #171f35 100%);
            font-family: "DM Sans", sans-serif;
        }

        video {
            width: 100vw;
            height: 100vh;
            object-fit: cover;
        }

        .capture-topbar {
            position: absolute;
            top: 24px;
            left: 24px;
            right: 24px;
            z-index: 100;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .capture-brand,
        .capture-note {
            background: var(--panel);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.14);
            color: var(--text);
            border-radius: 24px;
            padding: 14px 18px;
        }

        .capture-brand strong {
            display: block;
            font-size: 22px;
            letter-spacing: -0.04em;
        }

        .capture-note {
            color: var(--muted);
            max-width: 420px;
            text-align: right;
            font-size: 14px;
        }

        .controls {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 100;
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px 18px;
            border-radius: 30px;
            background: rgba(19, 26, 45, 0.58);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.12);
        }

        button,
        .back-link {
            min-height: 54px;
            padding: 12px 22px;
            border: 0;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            cursor: pointer;
            text-decoration: none;
        }

        button {
            background: var(--accent);
            color: #fff;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.12);
            color: #fff;
        }

        .loader {
            color: #ffffff;
            font-size: 45px;
            text-indent: -9999em;
            overflow: hidden;
            width: 1em;
            height: 1em;
            border-radius: 50%;
            position: relative;
            transform: translateZ(0);
            animation: mltShdSpin 1.7s infinite ease, round 1.7s infinite ease;
            top: 45%;
        }

        @keyframes mltShdSpin {
            0% {
                box-shadow: 0 -0.83em 0 -0.4em,
                    0 -0.83em 0 -0.42em, 0 -0.83em 0 -0.44em,
                    0 -0.83em 0 -0.46em, 0 -0.83em 0 -0.477em;
            }

            5%,
            95% {
                box-shadow: 0 -0.83em 0 -0.4em,
                    0 -0.83em 0 -0.42em, 0 -0.83em 0 -0.44em,
                    0 -0.83em 0 -0.46em, 0 -0.83em 0 -0.477em;
            }

            10%,
            59% {
                box-shadow: 0 -0.83em 0 -0.4em,
                    -0.087em -0.825em 0 -0.42em, -0.173em -0.812em 0 -0.44em,
                    -0.256em -0.789em 0 -0.46em, -0.297em -0.775em 0 -0.477em;
            }

            20% {
                box-shadow: 0 -0.83em 0 -0.4em, -0.338em -0.758em 0 -0.42em,
                    -0.555em -0.617em 0 -0.44em, -0.671em -0.488em 0 -0.46em,
                    -0.749em -0.34em 0 -0.477em;
            }

            38% {
                box-shadow: 0 -0.83em 0 -0.4em, -0.377em -0.74em 0 -0.42em,
                    -0.645em -0.522em 0 -0.44em, -0.775em -0.297em 0 -0.46em,
                    -0.82em -0.09em 0 -0.477em;
            }

            100% {
                box-shadow: 0 -0.83em 0 -0.4em, 0 -0.83em 0 -0.42em,
                    0 -0.83em 0 -0.44em, 0 -0.83em 0 -0.46em, 0 -0.83em 0 -0.477em;
            }
        }

        @keyframes round {
            0% {
                transform: rotate(0deg)
            }

            100% {
                transform: rotate(360deg)
            }
        }

        .preloader {
            position: fixed;
            inset: 0;
            background-color: #000000c9;
            z-index: 9999999999;
        }

        #Loader {
            display: none;
        }
    </style>
</head>
<script>
    var base_url = "{{ config('app.url') }}";
</script>

<body>
    <div class="preloader" id="Loader">
        <span class="loader"></span>
    </div>

    <input type="hidden" id="order_id" name="order_id" value="{{ $order_id }}">

    <div class="capture-topbar">
        <div class="capture-brand">
            <strong>Belzzo Capture</strong>
            <span>Return proof image</span>
        </div>
        <div class="capture-note">Center the product clearly in the frame, then capture to continue your return request.
        </div>
    </div>

    <video id="camera" autoplay playsinline></video>

    <div class="controls">
        <a class="back-link" href="javascript:history.back()">Back</a>
        <button onclick="capturePhoto()">Capture</button>
    </div>

    <canvas id="canvas" style="display:none;"></canvas>
    <img style="visibility: hidden" id="capturedPreview" alt="" />

    <script src="{{ config('app.url') }}resources/assets/js/jquery.min.js"></script>
    <script>
        const video = document.getElementById('camera');
        const canvas = document.getElementById('canvas');

        async function startCamera() {
            try {
                const stream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        facingMode: 'environment'
                    },
                    audio: false
                });

                video.srcObject = stream;
            } catch (err) {
                Swal.fire({
                    icon: 'error',
                    title: 'Camera Error',
                    text: 'Camera access denied or not available.',
                    confirmButtonColor: '#ff5c9f'
                });
                console.error('Camera Error:', err);
            }
        }

        function capturePhoto() {
            const context = canvas.getContext('2d');
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            context.drawImage(video, 0, 0, canvas.width, canvas.height);

            const base64Image = canvas.toDataURL('image/png');
            document.getElementById("capturedPreview").src = base64Image;

            setTimeout(function() {
                UploadReturnImage();
            }, 2500);
        }

        function UploadReturnImage() {
            var order_id = document.getElementById("order_id").value;
            var image_src = document.getElementById("capturedPreview");
            var image = compress_org(image_src, 100, 'image/webp').src;
            image = image.split(",")[1];

            LoaderShow();

            var data = {
                'image': image,
                'order_id': order_id,
                'flag': 'Return-Replace-Images-Upload'
            };

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: "POST",
                url: base_url + "return-replace-action",
                data: data,
                dataType: "json",
                success: function(response) {
                    LoaderHide();
                    if (response.status == '1') {
                        var order_typ = btoa(1);
                        var f_order_id = btoa(order_id);
                        window.location.href = base_url + 'dashboard/return-request-detail/' + order_typ + "/" +
                            f_order_id;
                    } else if (response.status == '0') {
                    


                        showToast(response.message, 'error');
                    }
                }
            });
        }

        startCamera();

        function compress_org(src, cmp_value, img_type) {
            img_type = 'image/webp';
            var r = document.createElement("canvas");
            r.width = src.naturalWidth;
            r.height = src.naturalHeight;
            var o = (r.getContext("2d").drawImage(src, 0, 0), r.toDataURL(img_type, cmp_value / 100)),
                s = new Image();
            return (s.src = o), s;
        }

        function LoaderShow() {
            document.getElementById("Loader").style.display = "block";
        }

        function LoaderHide() {
            document.getElementById("Loader").style.display = "none";
        }
    </script>

</body>

</html>
