<html>
    <head>
        <script>
            // Called when the select dropdown changes; fetches employee details from family.php
            function showUser(str) {
                if(str == "") {
                    document.getElementById("txtHint").innerHTML = "";
                    return;
                } else {
                    var xmlhttp = new XMLHttpRequest();
                    xmlhttp.onreadystatechange = function() {
                        if(this.readyState == 4 && this.status == 200) {
                            document.getElementById("txtHint").innerHTML = this.responseText;
                        }
                    };
                    xmlhttp.open("GET", "family.php?q="+str, true);
                    xmlhttp.send();
                }
            }
        </script>
    </head>
    <body>
        <form>
            <select name="users" onchange="showUser(this.value)">
            <option value="">Select a ID:</option>
            <option value="1">Id 1</option>
            <option value="2">Id 2</option>
            <option value="3">Id 3</option>
            <option value="4">Id 4</option>
            <option value="5">Id 5</option>
        </select>
        </form>
        <br>
        <div id="txtHint"><b>Person info will be listed here....</b></div>
    </body>
</html>