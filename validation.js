document.getElementById("formInscription").addEventListener("submit", function(e) {
  let nom = document.getElementById("nom").value.trim();
  let prenom = document.getElementById("prenom").value.trim();
  let email = document.getElementById("email").value.trim();
  let tel = document.getElementById("tel").value.trim();
  let formation = document.getElementById("id_formation").value;

  let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

  if(nom === "" || prenom === "" || email === "" || tel === "" || formation === "") {
    alert("Tous les champs obligatoires doivent être remplis !");
    e.preventDefault();
    return;
  }

  if(!emailRegex.test(email)) {
    alert("Email invalide !");
    e.preventDefault();
    return;
  }
});
