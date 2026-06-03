function selectCity(){
    var val=document.getElementById('Country').value;
    if (val=="Maroc"){
        document.getElementById("Maroc").removeAttribute("hidden");
    }
    else{
        document.getElementById("Maroc").setAttribute("hidden", "hidden");
    }
    if (val=="Turquie"){
        document.getElementById("Turquie").removeAttribute("hidden");
    }
    else{
        document.getElementById("Turquie").setAttribute("hidden", "hidden");
    }
    if (val=="Italie"){
        document.getElementById("Italie").removeAttribute("hidden");
    }
    else{
        document.getElementById("Italie").setAttribute("hidden", "hidden");
    }
    if (val=="Japon"){
        document.getElementById("Japon").removeAttribute("hidden");
    }
    else{
        document.getElementById("Japon").setAttribute("hidden", "hidden");
    }
    if (val=="Suisse"){
        document.getElementById("Suisse").removeAttribute("hidden");
    }
    else{
        document.getElementById("Suisse").setAttribute("hidden", "hidden");
    }
}