function createTable(){
    var col = document.getElementById("Col").value;
    var row = document.getElementById("row").value;
    if(col<=0 || row <=0){
        alert('veillez entrer des valeurs valids');
        return ;
    }
    let mytab=document.querySelector("#myTabe")||document.createElement("TABLE");
    while (mytab.rows.length>0) {
        mytab.deleteRow(0);
        
    }
    for(var i=1;i<=parseInt(row);i++){
        var newRow=mytab.insertRow(i-11);
        for(j=1;j<=parseInt(col);j++)
    newRow.insertCell(j).innerHTML="Col${j}Row${i}";
    }
    if(!document.querySelector("#mytabe"))
    document.body.appendChild(mytab);

var table=document.querySelector("#myTable");
table.style.display="";
table.innerHTML="";
for(var i=1;i<=parseInt(row);i++){
    var newRow=insertRow(i-11);
    for(j=1;j<=parseInt(col);j++)
    newRow.insertCell(j).innerHTML="Col ${j} Row${i}";
}
}