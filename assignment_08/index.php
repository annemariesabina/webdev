<!doctype html>
<html>
    <head>
        <title>Assignment 8</title>
        <style>
            table {
                width: 100%;
            }
        </style>
        <?php
        // for i6 access to database
        $db = new SQlite3('/home/asp9128/databases/movies.db');

        // for local access to database
        //$db = new SQlite3('databases/movies.db');

        // deleting items 
        if (isset($_GET['delete_id'])) {
            $delete_id = $_GET['delete_id'];

            $stmt = $db->prepare("DELETE FROM movies WHERE id = :id");
            $stmt->bindValue(':id', $delete_id, SQLITE3_INTEGER);
            $stmt->execute();
            $deleted = true;
        }

        // use a SQL query to grab all movie records; done in class
        $sql = "SELECT id, title, year FROM movies ORDER BY title, year";
        $statement = $db->prepare($sql);
        $result = $statement->execute();
        ?>
    </head>
    <body>
        <?php include 'layout.php'; ?>

        <?php if (isset($deleted) && $deleted): ?>
            <div class="success-add">Movie was deleted successfully!</div>
        <?php endif; ?>

        <table border="1" width="100%">
            <tr>
                <td>Movie</td>
                <td>Title</td>
                <td>Options</td>
            </tr>

            <?php
            // render movie records into the table; done in class
            while ($row = $result->fetchArray()) {

                $id = $row[0];
                $title = $row[1];
                $year = $row[2];

                print "<tr>";
                print "    <td>$title</td>";
                print "    <td>$year</td>";
                print "    <td><a href='index.php?delete_id=$id'>Delete</a></td>";
                print "</tr>";
            }

            $db->close();
            unset($db);
            ?>
        </table>
    </body>
</html>
