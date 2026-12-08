let table = document.createElement("table");
table.border = "1px solid black";
table.width = "900px";
table.scrollHeight = "500px";
for(i=0;i<1;i++){
    let row =document.createElement("tr");
    for(j=0;j<1;j++){
        let cell0 = document.createElement("td");
        //let text = document.createTextNode();
        //cell.appendChild(text);
        //cell.innerHTML = "yo jenny" + (j + 1) + "ligne" + (i + 1); 
        cell0.innerHTML = "nom-prenom";
        row.appendChild(cell0);
        let cell1 = document.createElement("td");
        cell1.innerHTML = "QUANITé";
        row.appendChild(cell1);
        let cell2 = document.createElement("td");
        cell2.innerHTML = "PU";
        row.appendChild(cell2);
        let cell3= document.createElement("td");
        cell3.innerHTML = "MONTANT";
        row.appendChild(cell3);
    }
    table.appendChild(row);
}
document.body.appendChild(table);
