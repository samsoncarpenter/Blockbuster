<!DOCTYPE html>

<html>
    <head>
        <meta charset = "utf-8">
        <title>Recommendations!</title>
    </head>

    <body>
        <?php
        //make sure name or genre weren't left empty 
        if (empty($_POST["name"]) || empty($_POST["genre"])) {
            //print error
            print("<p>Please fill all fields! Go back and try again</p>");
        }
        else {
            $string = ""; //create an empty string
            $genres = $_POST["genre"]; //add genre array to genres variable for easier call

            //loop through each genre chosen
            foreach ($genres as $genre) {

                //add each genre to empty string for easier call
                $string .= $genre . ", ";

            }

            //print greeting and recap of choices
            print("<p> Hello " . $_POST["name"] . ", using the following information: " . $string . " I recommend these movies: ");
        }

        //check if database has been connected successfully
        if (!($database = mysqli_connect("localhost", "u109", "haha123", "db109"))) {
            die("Could not connect to database, apologies </body></html>");
        }
        
        //iterate through choices again
        foreach ($genres as $genre) {

            //generate random number
            $randnum = rand(0,2);

            //call the database. Only displaying 1 random movie per genre, randomly
            $sql = "SELECT * FROM movies WHERE genre = '$genre' LIMIT $randnum, 1";

            //save database address and movie in result with query
            $result = mysqli_query($database, $sql);

            //find row of table
            $row = mysqli_fetch_row($result);
            
            //print rows from database
            print("<h2>" . $row[1] . "</h2>"); //print name

            print("<img src='" . $row[5] . "' width='200'>"); //print image

            print("<br>Genre: " . $row[2] . "<br>"); //print genre

            print("Release Year: " . $row[3] . "<br>"); //print release year

            print($row[4] . "<br><br>"); //print description

        }

        ?>



    </body>
</html>