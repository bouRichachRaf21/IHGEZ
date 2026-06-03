function CheckEmail(){
    var Email = document.forms["checkemail"]["email"].value;
    if(Email == ""){
        swal("Vous devez renseigner l'email","", "warning");
        return false;
    }
}