
function ValidateSignin() {
    let InEmail = document.forms["signin"]["InEmail"].value;
    let pass = document.forms["signin"]["Password"].value;
    if (InEmail == "" || pass == ""){
      if(InEmail == "" && pass == ""){
        swal("Vous devez renseigner l'email et le mod de passe","", "warning");
      //  document.getElementById('MsgSignin').innerHTML="<i class='fa-solid fa-circle-exclamation'></i> Vous devez renseigner l'email et le mod de passe";
      }
      else if(InEmail == ""){
        swal("Vous devez renseigner l'email","", "info");
        //document.getElementById('MsgSignin').innerHTML="<i class='fa-solid fa-circle-exclamation'></i> Vous devez renseigner l'email";
      }
      else{
        swal("Vous devez renseigner le mot de passe","", "info");
        //document.getElementById('MsgSignin').innerHTML="<i class='fa-solid fa-circle-exclamation'></i> Vous devez renseigner le mot de passe";
      }
      return false;
    }
    else if (pass.length<8){
        swal(" Le mot de passe doit contenir au moins 8 caractères","", "warning");
        //document.getElementById('MsgSignin').innerHTML="<i class='fa-solid fa-circle-exclamation'></i> Le mot de passe doit contenir au moins 8 caractères.";
      return false;
    }
    else if (pass.length>15){
        swal("La longueur du mot de passe ne doit pas dépasser 15 caractères","", "warning");
        //document.getElementById('MsgSignin').innerHTML="<i class='fa-solid fa-circle-exclamation'></i> La longueur du mot de passe ne doit pas dépasser 15 caractères.";
      return false;
    }
  }
  function ValidateSignup(){
    let NomPrenom = document.forms["signup"]["NomPrenom"].value;
    let UpEmail = document.forms["signup"]["UpEmail"].value;
    let pass1 = document.forms["signup"]["Pass1"].value;
    let pass2 = document.forms["signup"]["Pass2"].value;
    if (NomPrenom == "" || UpEmail == "" || pass1=="" || pass2=="") {
        swal("Vous devez renseigner tous les information","", "info");
        //document.getElementById('MsgSignup').innerHTML="<i class='fa-solid fa-circle-exclamation'></i> Vous devez renseigner tous les information";
      return false;
    }
    else if (pass1.length <8 || pass2.length <8 ){
        swal("Le mot de passe doit comporter au moins 8 caractères","", "warning");
      //document.getElementById('MsgSignup').innerHTML="<i class='fa-solid fa-circle-exclamation'></i> Le mot de passe doit comporter au moins 8 caractères.";
      return false;
    }
    else if (pass1.length >15 || pass2.length >15 ){
      swal("La longueur du mot de passe ne doit pas dépasser 15 caractères","", "warning");
      //document.getElementById('MsgSignup').innerHTML="<i class='fa-solid fa-circle-exclamation'></i> La longueur du mot de passe ne doit pas dépasser 15 caractères.";
      return false;
    }
    else if (pass1!=pass2){
      swal("le mot de passe ne correspond pas","", "warning");
      //document.getElementById('MsgSignup').innerHTML="<i class='fa-solid fa-circle-exclamation'></i> le mot de passe ne correspond pas";
      return false;
    }
    var response = grecaptcha.getResponse();
    if(response.length == 0){
      swal("reCaptcha non vérifié","", "error");
      return false;
    }
  }
  
function ValidateContact() {
  let NomPrenom = document.forms["Contact"]["NomPrenom"].value;
  let Email = document.forms["Contact"]["Email"].value;
  let Phone = document.forms["Contact"]["Phone"].value;
  let Message = document.forms["Contact"]["Message"].value;
  if (NomPrenom == "" || Email == "" || Phone == "" || Message == ""){
    if(NomPrenom == "" && Email == "" && Phone == "" && Message == ""){
      swal("Vous devez renseigner tous les information","", "info");
    }
    else if(NomPrenom == ""){
      swal("Vous devez renseigner le Nom et le Prenom","", "warning");
    }
    else if(Email == ""){
      swal("Vous devez renseigner l'email","", "info");
    }
    else if (Phone == ""){
      swal("Vous devez renseigner le Numéro de téléphone","", "info");
    }
    else if (Message== ""){
      swal("Vous devez renseigner le Message","", "info");
    }
    return false;
  }
  else if (Phone.length>12){
      swal("le Numéro de téléphone doit contenir au maximum 12 Numéro","", "warning");
      return false;
  }
  else if(isNaN(Phone)){
      swal("Il ne doit contenir que des chiffres","", "warning");
      return false;
  }
  else if (Message.length>300){
      swal(" Le message doit contenir au maximum 300 caractères","", "warning");
    return false;
  }

}
