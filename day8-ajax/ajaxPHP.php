<html>
    <head>
        <script>
            // Called on every keyup; sends the input value to getHint.php via AJAX without page reload
            function showHint(str) {
                if(str.length == 0) {
                    document.getElementById("txtHint").innerHTML = "";
                    return;
                } else {
                    var xmlhttp = new XMLHttpRequest();
                    // Wait until request is finished (readyState 4) and HTTP status is OK (200)
                    xmlhttp.onreadystatechange = function() {
                        if(this.readyState == 4 && this.status == 200) {
                            document.getElementById("txtHint").innerHTML = this.responseText;
                        }
                    };
                    xmlhttp.open("GET", "getHint.php?q="+str, true);
                    xmlhttp.send();
                }
            }
        </script>
    </head>
    <body>
        <p><b>Start typing a name in the input dield below:</b></p>
        <form action="">
            <label for="fname">First name:</label>
            <input type="text" id="fname" name="fname" onkeyup="showHint(this.value)">
        </form>
        <p>Suggestions: <span id="txtHint"></span></p>
    </body>
</html>