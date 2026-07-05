const form =
document.getElementById("loginForm");

if(form)
{
form.addEventListener(
"submit",
function(e){

let email =
document.getElementById("email");

let password =
document.getElementById("password");

if(
email.value.trim()===""
||
password.value.trim()===""
)
{
e.preventDefault();

alert(
"Veuillez remplir tous les champs"
);

}

});
}