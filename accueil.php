<!DOCTYPE html>
<html lang ="en">
    <head>
          <title>WELCOM HERE</title>
</head>
<body>
    <form id ="format">
        <tabel>
        <label>ligne</label>
        <input type ="number" name ="ligne" id ="ligne" placeholder = "enter the number of product"></br>
        <label>code</label>
        <input type ="text" name ="code" id ="code" placeholder = "enter the code to continue "></br>
        <label>dates</label>
        <input type ="date" name="dates" id="dates" placeholder ="enter the dates of today"></br>
        <button>submit</button>
<script>
    const form = document.getElementByid("format");
    const row = document.querySelectorAll("tr");
    form.addEventListener("submit",function(event)){
event.preventDefault();
const  numRows = document.getElementByid("rows").value;
if(rows.lenght!==numRows){
    alert(" le nombre de lignes dans la table doit etre egal au nombre de formulaires envoyes");
    return false;

}
return true;
    }
    </script>
        
       
</table>
</form>
</body>
</html>