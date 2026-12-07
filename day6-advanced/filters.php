    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>
    <body>
        <table>
            <tr>
                <th>Filter Name</th>
                <th>Filter ID</th>
            </tr>
            <?php
                // filter_list() returns all built-in filter names; filter_id() returns each filter's numeric ID
                foreach(filter_list() as $id=>$filter) {
                    echo '<tr><td>' . $filter . '</td><td>' . filter_id($filter) . '</td></tr>';
                }
            ?>
        </table>
    </body>
    </html>