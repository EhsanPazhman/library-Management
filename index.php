<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<button id="test">test</button>
<script src="/../public/assets/js/jquery.min.js"></script>
<script src="public/assets/js/scripts.js"></script>
<script>
    $(document).ready(function() {
        var btn = $('#test');
        btn.click(function() {
            alert(btn.html());
        })
    });
</script>
</body>
</html>