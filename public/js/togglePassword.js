var state = false;
function toggleSignin(){
    if (state) {
            document.getElementById("passw").setAttribute("type","password");
            document.getElementById("togglePassword").style.color='#acacac';
            state = false;
    }
    else {
        document.getElementById("passw").setAttribute("type","text");
        document.getElementById("togglePassword").style.color='#242F9B';
            state = true;
    }
}
var state1 = false;
function toggleSignup(){
    if (state1) {
            document.getElementById("Password1").setAttribute("type","password");
            document.getElementById("togglePassword1").style.color='#acacac';
            state1 = false;
    }
    else {
        document.getElementById("Password1").setAttribute("type","text");
        document.getElementById("togglePassword1").style.color='#242F9B';
            state1 = true;
    }
}
var state2 = false;
function toggleSignUp(){
    if (state2) {
            document.getElementById("Password2").setAttribute("type","password");
            document.getElementById("togglePassword2").style.color='#acacac';
            state2 = false;
    }
    else {
        document.getElementById("Password2").setAttribute("type","text");
        document.getElementById("togglePassword2").style.color='#242F9B';
            state2 = true;
    }
}
var state3 = false;
function show1(){
    if (state3) {
            document.getElementById("MotDePasseActul").setAttribute("type","password");
            document.getElementById("actuel").style.color='#acacac';
            state3 = false;
    }
    else {
        document.getElementById("MotDePasseActul").setAttribute("type","text");
        document.getElementById("actuel").style.color='#242F9B';
            state3 = true;
    }
}
var state4 = false;
function show2(){
    if (state4) {
            document.getElementById("NouveauMotDePasse").setAttribute("type","password");
            document.getElementById("nouveau").style.color='#acacac';
            state4 = false;
    }
    else {
        document.getElementById("NouveauMotDePasse").setAttribute("type","text");
        document.getElementById("nouveau").style.color='#242F9B';
            state4 = true;
    }
}
var state5 = false;
function show3(){
    if (state5) {
            document.getElementById("ConfirmeMotDePass").setAttribute("type","password");
            document.getElementById("confirme").style.color='#acacac';
            state5 = false;
    }
    else {
        document.getElementById("ConfirmeMotDePass").setAttribute("type","text");
        document.getElementById("confirme").style.color='#242F9B';
            state5 = true;
    }
}