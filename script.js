function createtable(){
    var col = document.getElementById("col").value;
    var row = document.getElementById("row").value;
    if(col<=0 || row <=0){
        alert("veillez entrer des valeurs valids");
        return ;
    }
    let mytab=document.querySelector('#mytab')||document.createElement('TABLE');
    while (mytab.rows.length>0) {
        mytab.deleteRow(0);
        
    }
    for(var i=1;<parseInt(col);j++){
    newCell=newRow.insertCell(j).innerHTML='Col${j}Row${i}';
    }
    if(!document.querySelector('#mytable')){
    document.body.appendChild(mytab);
    }
    
}