index.html: 
- <form action="form.php" method="post"> sends the form information to form.php
- name="genre[]" sends input into array

form.php:
line 12 checks to see if either variables (name, genres) are empty, if so prints error
If not empty, create an empty string to be used in greeting and add genres array to $genres with help from $_POST 
Loop through genres to concatenate them into empty $string
Print greeting using $string and name
Check database connection success
Iterate through $genres array again to select movies from database
Start by generating random number 1-3 to print only 1 of 3 movies at a time per genre
Save database result in $result then fetch the rows that matche the result
Print results to be displayed to user

style.css:
styled recommendation button with mostly recycled code from assignment 2

I did not find any use for javascript in my site

**Disclaimer: I do not own the the movie posters, 
I just used the first google images result. 
Release dates were from google searches with no fact checking.
Descriptions were made by google searches and my roomates and I's memories.**