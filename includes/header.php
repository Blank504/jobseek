<!DOCTYPE html>
<html lang="en">
    <style>
.alert {
    background: #0077ff;
    padding: 12px 18px;
    margin: 10px auto;
    color: white;
    border-radius: 8px;
    text-align: center;
    width: 90%;
    max-width: 400px;
    display: none;
}

.alert.error {
    background: #ff3333;
}

.alert.show {
    display: block;
}
</style>

<script>
function showAlert(msg, type="success") {
    const box = document.createElement("div");
    box.className = "alert show " + (type === "error" ? "error" : "");
    box.innerText = msg;

    document.body.prepend(box);

    setTimeout(() => {
        box.remove();
    }, 3000);
}
</script>

<head>
    <meta charset="UTF-8">
    <title>JobSeek</title>

    <link rel="stylesheet" href="/jobseek/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<body>
