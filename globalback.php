<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="aglobalback.css">
</head>
<body>
    <div class="containerback">
            <div class="boxbackk">
                <div class="circle red"></div>
                <div class="circle blue"></div>
                <div class="circle green"></div>
                <div class="circle black"></div>
        </div>
    </div>
    <script>
        const circles = document.querySelectorAll(".circle");
        circles.forEach(circles => {
            circles.addEventListener("click", (style) => {
                const computedStyle = window.getComputedStyle(style.target)
                document.body.style.backgroundColor = computedStyle.backgroundColor
            })
        })
    </script>
</body>
</html>